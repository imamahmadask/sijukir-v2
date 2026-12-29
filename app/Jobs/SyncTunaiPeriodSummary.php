<?php

namespace App\Jobs;

use App\Models\Jukir;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use App\Models\TransaksiTunai;
use App\Services\PotensiService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncTunaiPeriodSummary implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 300;

    protected int $tahun;

    protected int $bulan;

    /** @var int[] */
    protected array $jukirIds = [];

    /**
     * Create a new job instance.
     *
     * @param  array<int, int|string>  $jukirIds
     */
    public function __construct(int|string $tahun, int|string $bulan, array $jukirIds = [])
    {
        $this->tahun = (int) $tahun;
        $this->bulan = (int) $bulan;

        $normalized = array_values(array_unique(array_filter(
            array_map('intval', $jukirIds),
            fn (int $id): bool => $id > 0
        )));
        sort($normalized);
        $this->jukirIds = $normalized;
    }

    public function uniqueId(): string
    {
        $jukirKey = ! empty($this->jukirIds) ? implode('-', $this->jukirIds) : 'all';

        return "tunai-{$this->tahun}-{$this->bulan}-{$jukirKey}";
    }

    /**
     * Resolve unique affected (tahun, bulan) periods and their jukir IDs.
     *
     * @return array<int, array{tahun: int, bulan: int, jukir_ids: int[]}>
     */
    public static function resolveAffectedPeriodsAndJukirs(
        ?string $oldDate,
        ?int $oldJukirId,
        string $newDate,
        int $newJukirId
    ): array {
        $periods = [];

        $addPeriod = function (int $tahun, int $bulan, ?int $jukirId) use (&$periods): void {
            $key = "{$tahun}-{$bulan}";
            if (! isset($periods[$key])) {
                $periods[$key] = [
                    'tahun' => $tahun,
                    'bulan' => $bulan,
                    'jukir_ids' => [],
                ];
            }

            if ($jukirId !== null && $jukirId > 0) {
                $periods[$key]['jukir_ids'][$jukirId] = $jukirId;
            }
        };

        if (! empty($oldDate)) {
            $oldCarbon = Carbon::parse($oldDate);
            $addPeriod((int) $oldCarbon->format('Y'), (int) $oldCarbon->format('n'), $oldJukirId);
        }

        $newCarbon = Carbon::parse($newDate);
        $addPeriod((int) $newCarbon->format('Y'), (int) $newCarbon->format('n'), $newJukirId);

        ksort($periods);

        return array_values(array_map(function (array $period): array {
            $ids = array_values($period['jukir_ids']);
            sort($ids);
            $period['jukir_ids'] = $ids;

            return $period;
        }, $periods));
    }

    public function isHistoricalPeriod(?Carbon $referenceNow = null): bool
    {
        $now = $referenceNow ?? Carbon::now();

        return Carbon::createFromDate($this->tahun, $this->bulan, 1)->format('Y-m') < $now->format('Y-m');
    }

    /**
     * Build diff-only update payload for an existing summary_jukir_month row.
     * Never modifies potensi, ket_jukir, non_tunai, jml_trx, kompensasi, or kurang_setor.
     *
     * @return array{tunai: int, total: int}|null
     */
    public static function buildExistingJukirMonthTunaiUpdate(object $existing, int $newTunai): ?array
    {
        $nonTunai = (int) ($existing->non_tunai ?? 0);
        $newTotal = $newTunai + $nonTunai;

        if ((int) ($existing->tunai ?? 0) === $newTunai && (int) ($existing->total ?? 0) === $newTotal) {
            return null;
        }

        return [
            'tunai' => $newTunai,
            'total' => $newTotal,
        ];
    }

    /**
     * Build diff-only update payload for an existing summary_jukir annual row.
     * Never modifies potensi or non_tunai fields.
     *
     * @return array{tunai: int, total: int}|null
     */
    public static function buildExistingSummaryJukirTunaiUpdate(
        object $existing,
        int $tunaiYear,
        int $nonTunaiYear
    ): ?array {
        $totalYear = $tunaiYear + $nonTunaiYear;

        if ((int) ($existing->tunai ?? 0) === $tunaiYear && (int) ($existing->total ?? 0) === $totalYear) {
            return null;
        }

        return [
            'tunai' => $tunaiYear,
            'total' => $totalYear,
        ];
    }

    /**
     * Execute dependent Tunai summary updates sequentially in-process.
     */
    public function handle(): void
    {
        foreach ($this->jukirIds as $jukirId) {
            $tunai = (int) TransaksiTunai::where('jukir_id', $jukirId)
                ->whereYear('tgl_transaksi', $this->tahun)
                ->whereMonth('tgl_transaksi', $this->bulan)
                ->sum('jumlah_transaksi');

            $existingMonth = SummaryJukirMonth::where('jukir_id', $jukirId)
                ->where('tahun', $this->tahun)
                ->where('bulan', $this->bulan)
                ->first();

            if ($existingMonth) {
                $diffPayload = self::buildExistingJukirMonthTunaiUpdate($existingMonth, $tunai);
                if ($diffPayload !== null) {
                    $existingMonth->update($diffPayload);
                }
            } elseif ($tunai > 0) {
                $jukir = Jukir::find($jukirId);
                if ($this->isHistoricalPeriod() || ! $jukir || $jukir->ket_jukir === 'Non Active') {
                    $potensi = 0;
                } else {
                    $potensi = PotensiService::resolveMonthlyPotensi($jukir, $this->tahun, $this->bulan);
                }

                SummaryJukirMonth::create([
                    'jukir_id' => $jukirId,
                    'tahun' => $this->tahun,
                    'bulan' => $this->bulan,
                    'potensi' => $potensi,
                    'jml_trx' => 0,
                    'tunai' => $tunai,
                    'non_tunai' => 0,
                    'total' => $tunai,
                    'kompensasi' => 0,
                    'kurang_setor' => 0,
                    'ket_jukir' => $jukir ? ($jukir->ket_jukir ?? 'Active') : 'Active',
                ]);
            }

            $agg = SummaryJukirMonth::selectRaw(
                'COALESCE(SUM(tunai), 0) as tunai, COALESCE(SUM(non_tunai), 0) as non_tunai, COALESCE(SUM(jml_trx), 0) as jml_trx, COALESCE(SUM(potensi), 0) as potensi'
            )
                ->where('jukir_id', $jukirId)
                ->where('tahun', $this->tahun)
                ->first();

            $tunaiYear = (int) ($agg->tunai ?? 0);
            $nonTunaiAgg = (int) ($agg->non_tunai ?? 0);
            $jmlTrxAgg = (int) ($agg->jml_trx ?? 0);
            $potensiAgg = (int) ($agg->potensi ?? 0);

            $existingAnnual = SummaryJukir::where('jukir_id', $jukirId)
                ->where('tahun', $this->tahun)
                ->first();

            if ($existingAnnual) {
                $annualDiff = self::buildExistingSummaryJukirTunaiUpdate(
                    $existingAnnual,
                    $tunaiYear,
                    (int) $existingAnnual->non_tunai
                );
                if ($annualDiff !== null) {
                    $existingAnnual->update($annualDiff);
                }
            } elseif ($tunaiYear > 0) {
                SummaryJukir::create([
                    'jukir_id' => $jukirId,
                    'tahun' => $this->tahun,
                    'potensi' => $potensiAgg,
                    'tunai' => $tunaiYear,
                    'non_tunai' => $nonTunaiAgg,
                    'jml_transaksi' => $jmlTrxAgg,
                    'total' => $tunaiYear + $nonTunaiAgg,
                    'setoran_harian' => 0,
                    'bayar_kurang_setor' => 0,
                    'kompensasi' => 0,
                    'kurang_setor' => 0,
                    'persentase' => 0,
                ]);
            }
        }

        (new UpdateSummaryArea($this->tahun, $this->bulan))->handle();
        (new UpdateSummaryMonth($this->tahun, $this->bulan))->handle();
        (new UpdateSummaryKategori($this->bulan, $this->tahun))->handle();
        (new UpdateTarget($this->tahun))->handle();

        Log::info("SyncTunaiPeriodSummary selesai untuk periode {$this->bulan}/{$this->tahun}.");
    }
}
