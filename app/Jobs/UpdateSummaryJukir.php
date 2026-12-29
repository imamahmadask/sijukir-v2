<?php

namespace App\Jobs;

use App\Models\HistoriJukir;
use App\Models\Jukir;
use App\Models\KurangSetor;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use App\Services\PotensiService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateSummaryJukir implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 300;

    protected int $jukirId;

    protected int $tahun;

    protected int $bulan;

    public function __construct($jukirId, $bulan, $tahun)
    {
        $this->jukirId = (int) $jukirId;
        $this->tahun = (int) $tahun;
        $this->bulan = (int) $bulan;
    }

    public function uniqueId(): string
    {
        return "{$this->jukirId}-{$this->tahun}-{$this->bulan}";
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $jukir = Jukir::with('merchant')->find($this->jukirId);

        if (! $jukir) {
            return;
        }

        if (! $jukir->merchant || $jukir->merchant->vendor !== 'BNTBS') {
            return;
        }

        $monthNow = Carbon::createFromDate($this->tahun, $this->bulan, 1)->format('Y-m');
        $monthNonactive = $jukir->tgl_nonactive ? Carbon::parse($jukir->tgl_nonactive)->format('Y-m') : null;
        $isNonActiveInMonth = ($jukir->ket_jukir === 'Non Active') && (! $monthNonactive || $monthNow >= $monthNonactive);

        $monthAwalTap = $jukir->tgl_terbit_qr ? Carbon::parse($jukir->tgl_terbit_qr)->format('Y-m') : '1970-01';

        if ($monthAwalTap <= $monthNow) {
            $summaryBulan = $this->getSummaryBulan();

            if ($isNonActiveInMonth && ! $summaryBulan) {
                return;
            }

            $nonTunaiData = $this->getNonTunaiData($jukir);
            $tunai = (int) $this->getTunaiData();
            $kompensasiBulan = (int) HistoriJukir::where('jukir_id', $this->jukirId)
                ->where('bulan_libur', $this->bulan)
                ->where('tahun_libur', $this->tahun)
                ->sum('kompensasi');

            $isHistoricalMonth = $this->isHistoricalPeriod();

            if ($isHistoricalMonth) {
                $jmlNonTunai = (int) ($nonTunaiData->jumlah ?? 0);
                $totNonTunai = (int) ($nonTunaiData->total ?? 0);

                if ($summaryBulan) {
                    $diffPayload = $this->buildHistoricalSummaryUpdate(
                        $summaryBulan,
                        $jmlNonTunai,
                        $tunai,
                        $totNonTunai,
                        $kompensasiBulan
                    );
                    if ($diffPayload !== null) {
                        $summaryBulan->update($diffPayload);
                    }
                } elseif ($jmlNonTunai > 0 || $tunai > 0 || $totNonTunai > 0 || $kompensasiBulan > 0) {
                    SummaryJukirMonth::create([
                        'jukir_id' => $this->jukirId,
                        'bulan' => $this->bulan,
                        'tahun' => $this->tahun,
                        'potensi' => 0,
                        'jml_trx' => $jmlNonTunai,
                        'tunai' => $tunai,
                        'non_tunai' => $totNonTunai,
                        'total' => $tunai + $totNonTunai,
                        'kompensasi' => $kompensasiBulan,
                        'kurang_setor' => 0,
                        'ket_jukir' => $isNonActiveInMonth ? 'Non Active' : ($jukir->ket_jukir ?? 'Active'),
                    ]);
                } else {
                    return;
                }
            } else {
                $existingPotensi = $summaryBulan ? (int) $summaryBulan->potensi : null;
                $potensi = $isNonActiveInMonth ? 0 : $this->calculatePotensi($jukir, $existingPotensi);
                $summaryData = $this->prepareSummaryData($nonTunaiData, $tunai, $potensi, $kompensasiBulan, $jukir, $isNonActiveInMonth);

                if ($summaryBulan) {
                    $summaryBulan->update($summaryData);
                } else {
                    SummaryJukirMonth::create($summaryData);
                }
            }

            $summaryAll = SummaryJukirMonth::selectRaw('SUM(tunai) as tunai, SUM(non_tunai) as non_tunai, SUM(jml_trx) as jml_trx, SUM(potensi) as potensi, SUM(kurang_setor) as kurang_setor')
                ->where('jukir_id', $this->jukirId)
                ->where('tahun', $this->tahun)
                ->first();

            $potensiYear = (int) ($summaryAll->potensi ?? 0);
            $nonTunaiYear = (int) ($summaryAll->non_tunai ?? 0);
            $tunaiYear = (int) ($summaryAll->tunai ?? 0);
            $jmlTrxYear = (int) ($summaryAll->jml_trx ?? 0);
            $bayarKurangSetor = (int) ($this->getBayarKurangSetor() ?? 0);
            $setoranHarian = $nonTunaiYear - $bayarKurangSetor;
            $kompensasiTotal = (int) ($this->getKompensasi($this->jukirId) ?? 0);
            $kurangSetorYear = (int) ($summaryAll->kurang_setor ?? ($nonTunaiYear - $potensiYear + $kompensasiTotal));
            if ($kurangSetorYear > 0) {
                $kurangSetorYear = 0;
            }
            $totalYear = $tunaiYear + $nonTunaiYear;

            $existingSummaryJukir = $isHistoricalMonth
                ? SummaryJukir::where('jukir_id', $this->jukirId)->where('tahun', $this->tahun)->first()
                : null;

            if ($existingSummaryJukir) {
                $lockedPotensiYear = (int) $existingSummaryJukir->potensi;
                $persentaseSetoran = ($lockedPotensiYear > 0) ? round(($nonTunaiYear / $lockedPotensiYear) * 100, 2) : 0;

                if (
                    (int) $existingSummaryJukir->tunai !== $tunaiYear ||
                    (int) $existingSummaryJukir->non_tunai !== $nonTunaiYear ||
                    (int) $existingSummaryJukir->setoran_harian !== $setoranHarian ||
                    (int) $existingSummaryJukir->bayar_kurang_setor !== $bayarKurangSetor ||
                    (int) $existingSummaryJukir->kompensasi !== $kompensasiTotal ||
                    (int) $existingSummaryJukir->jml_transaksi !== $jmlTrxYear ||
                    (int) $existingSummaryJukir->total !== $totalYear ||
                    (int) $existingSummaryJukir->kurang_setor !== $kurangSetorYear ||
                    round((float) $existingSummaryJukir->persentase, 2) !== $persentaseSetoran
                ) {
                    $existingSummaryJukir->update([
                        'tunai' => $tunaiYear,
                        'non_tunai' => $nonTunaiYear,
                        'setoran_harian' => $setoranHarian,
                        'bayar_kurang_setor' => $bayarKurangSetor,
                        'kompensasi' => $kompensasiTotal,
                        'jml_transaksi' => $jmlTrxYear,
                        'total' => $totalYear,
                        'kurang_setor' => $kurangSetorYear,
                        'persentase' => $persentaseSetoran,
                    ]);
                }
            } else {
                $persentaseSetoran = ($potensiYear > 0) ? ($nonTunaiYear / $potensiYear) * 100 : 0;

                SummaryJukir::updateOrCreate(
                    [
                        'jukir_id' => $this->jukirId,
                        'tahun' => $this->tahun,
                    ],
                    [
                        'potensi' => $potensiYear,
                        'tunai' => $tunaiYear,
                        'non_tunai' => $nonTunaiYear,
                        'setoran_harian' => $setoranHarian,
                        'bayar_kurang_setor' => $bayarKurangSetor,
                        'kompensasi' => $kompensasiTotal,
                        'jml_transaksi' => $jmlTrxYear,
                        'total' => $totalYear,
                        'kurang_setor' => $kurangSetorYear,
                        'persentase' => round($persentaseSetoran, 2),
                    ]
                );
            }
        }
    }

    public function isHistoricalPeriod(?Carbon $referenceNow = null): bool
    {
        $now = $referenceNow ?? Carbon::now();

        return Carbon::createFromDate($this->tahun, $this->bulan, 1)->format('Y-m') < $now->format('Y-m');
    }

    /**
     * @return array<string, int>|null
     */
    public function buildHistoricalSummaryUpdate(
        object $existing,
        int $jumlahNonTunai,
        int $tunai,
        int $totalNonTunai,
        int $kompensasiBulan
    ): ?array {
        $potensi = (int) $existing->potensi;
        $ketJukir = (string) ($existing->ket_jukir ?? 'Active');
        $total = $tunai + $totalNonTunai;
        $kurangSetor = ($potensi === 0 && $ketJukir === 'Non Active')
            ? 0
            : ($totalNonTunai + $kompensasiBulan - $potensi);

        if (
            (int) $existing->jml_trx === $jumlahNonTunai &&
            (int) $existing->tunai === $tunai &&
            (int) $existing->non_tunai === $totalNonTunai &&
            (int) $existing->total === $total &&
            (int) ($existing->kompensasi ?? 0) === $kompensasiBulan &&
            (int) $existing->kurang_setor === $kurangSetor
        ) {
            return null;
        }

        return [
            'jml_trx' => $jumlahNonTunai,
            'tunai' => $tunai,
            'non_tunai' => $totalNonTunai,
            'total' => $total,
            'kompensasi' => $kompensasiBulan,
            'kurang_setor' => $kurangSetor,
        ];
    }

    private function getKompensasi(int $id): int|float|string|null
    {
        return HistoriJukir::where('jukir_id', $id)->sum('kompensasi');
    }

    private function getSummaryBulan(): ?SummaryJukirMonth
    {
        return SummaryJukirMonth::where('jukir_id', $this->jukirId)
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->first();
    }

    private function getNonTunaiData(object $jukir): ?object
    {
        return TransNonTunai::selectRaw('SUM(total_nilai) as total, COUNT(total_nilai) as jumlah')
            ->where(function ($query) use ($jukir) {
                $query->where('merchant_id', $jukir->merchant_id);
                if (! empty($jukir->old_merchant_id)) {
                    $query->orWhere('merchant_id', $jukir->old_merchant_id);
                }
            })
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('status', 'SUCCEED')
            ->first();
    }

    private function getTunaiData(): int|float|string
    {
        return TransaksiTunai::where('jukir_id', $this->jukirId)
            ->whereYear('tgl_transaksi', $this->tahun)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->sum('jumlah_transaksi');
    }

    private function calculatePotensi(object $jukir, ?int $existingPotensi = null): int
    {
        return PotensiService::resolveMonthlyPotensi($jukir, $this->tahun, $this->bulan, $existingPotensi);
    }

    /**
     * @return array<string, int|string|null>
     */
    private function prepareSummaryData(?object $nonTunaiData, int $tunai, int $potensi, int $kompensasiBulan, object $jukir, bool $isNonActiveInMonth = false): array
    {
        $totalNonTunai = $nonTunaiData->total ?? 0;
        $jumlahNonTunai = $nonTunaiData->jumlah ?? 0;

        return [
            'jukir_id' => $this->jukirId,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'potensi' => $isNonActiveInMonth ? 0 : $potensi,
            'jml_trx' => $jumlahNonTunai,
            'tunai' => $tunai,
            'non_tunai' => $totalNonTunai,
            'total' => $tunai + $totalNonTunai,
            'kompensasi' => $kompensasiBulan,
            'kurang_setor' => $isNonActiveInMonth ? 0 : ($totalNonTunai + $kompensasiBulan - $potensi),
            'ket_jukir' => $isNonActiveInMonth ? 'Non Active' : ($jukir->ket_jukir === 'Non Active' ? 'Active' : $jukir->ket_jukir),
        ];
    }

    private function getBayarKurangSetor(): int|float|string|null
    {
        return KurangSetor::where('jukir_id', $this->jukirId)
            ->where('tahun', $this->tahun)
            ->sum('jumlah');
    }
}
