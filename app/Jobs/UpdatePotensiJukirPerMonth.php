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
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdatePotensiJukirPerMonth implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 300;

    protected $vendor;

    protected int $tahun;

    protected int $bulan;

    protected ?array $affectedJukirIds;

    public function __construct($vendor, $bulan, $tahun, ?array $affectedJukirIds = null)
    {
        $this->vendor = $vendor;
        $this->tahun = (int) $tahun;
        $this->bulan = (int) $bulan;
        $this->affectedJukirIds = $affectedJukirIds;
    }

    public function uniqueId(): string
    {
        $vendor = ! empty($this->vendor) ? $this->vendor : 'BNTBS';

        return "{$vendor}-{$this->tahun}-{$this->bulan}";
    }

    /**
     * Execute the job using Bulk SQL Aggregation.
     */
    public function handle(): void
    {
        $targetVendor = ! empty($this->vendor) ? $this->vendor : 'BNTBS';

        $query = Jukir::withWhereHas('merchant', function ($q) use ($targetVendor) {
            $q->where('vendor', $targetVendor);
        });

        if (! empty($this->affectedJukirIds)) {
            $query->whereIn('id', $this->affectedJukirIds);
        }

        $jukirs = $query->get();

        if ($jukirs->isEmpty()) {
            Log::info("UpdatePotensiJukirPerMonth: Tidak ada jukir untuk diproses (Bulan: {$this->bulan}, Tahun: {$this->tahun}).");

            return;
        }

        $monthNow = Carbon::createFromDate($this->tahun, $this->bulan, 1)->format('Y-m');

        $allJukirIds = $jukirs->pluck('id')->toArray();
        $existingSummaryBulan = SummaryJukirMonth::whereIn('jukir_id', $allJukirIds)
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->get()
            ->keyBy('jukir_id');

        $validJukirs = $jukirs->filter(function ($jukir) use ($monthNow, $existingSummaryBulan) {
            if (! empty($jukir->tgl_terbit_qr)) {
                $monthAwalTap = Carbon::parse($jukir->tgl_terbit_qr)->format('Y-m');
                if ($monthAwalTap > $monthNow) {
                    return false;
                }
            }

            if ($jukir->ket_jukir === 'Non Active') {
                $isNonActiveInMonth = true;
                if (! empty($jukir->tgl_nonactive)) {
                    $nonactiveYm = Carbon::parse($jukir->tgl_nonactive)->format('Y-m');
                    $isNonActiveInMonth = ($monthNow >= $nonactiveYm);
                }
                if ($isNonActiveInMonth && ! isset($existingSummaryBulan[$jukir->id])) {
                    return false;
                }
            }

            return true;
        });

        if ($validJukirs->isEmpty()) {
            return;
        }

        $jukirIds = $validJukirs->pluck('id')->toArray();

        $merchantIds = [];
        foreach ($validJukirs as $j) {
            if ($j->merchant_id) {
                $merchantIds[] = $j->merchant_id;
            }
            if ($j->old_merchant_id) {
                $merchantIds[] = $j->old_merchant_id;
            }
        }
        $merchantIds = array_unique(array_filter($merchantIds));

        $nonTunaiData = collect();
        if (! empty($merchantIds)) {
            $nonTunaiData = TransNonTunai::select(
                'merchant_id',
                DB::raw('SUM(total_nilai) as total'),
                DB::raw('COUNT(total_nilai) as jumlah')
            )
                ->whereIn('merchant_id', $merchantIds)
                ->where('bulan', $this->bulan)
                ->where('tahun', $this->tahun)
                ->where('status', 'SUCCEED')
                ->groupBy('merchant_id')
                ->get()
                ->keyBy('merchant_id');
        }

        $tunaiData = TransaksiTunai::select('jukir_id', DB::raw('SUM(jumlah_transaksi) as total_tunai'))
            ->whereIn('jukir_id', $jukirIds)
            ->whereYear('tgl_transaksi', $this->tahun)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->groupBy('jukir_id')
            ->pluck('total_tunai', 'jukir_id');

        $kompensasiBulanData = HistoriJukir::select('jukir_id', DB::raw('SUM(kompensasi) as total_kompensasi'))
            ->whereIn('jukir_id', $jukirIds)
            ->where('bulan_libur', $this->bulan)
            ->where('tahun_libur', $this->tahun)
            ->groupBy('jukir_id')
            ->pluck('total_kompensasi', 'jukir_id');

        $kompensasiTotalData = HistoriJukir::select('jukir_id', DB::raw('SUM(kompensasi) as total_kompensasi'))
            ->whereIn('jukir_id', $jukirIds)
            ->where('tahun_libur', $this->tahun)
            ->groupBy('jukir_id')
            ->pluck('total_kompensasi', 'jukir_id');

        $bayarKurangSetorData = KurangSetor::select('jukir_id', DB::raw('SUM(jumlah) as total_bayar'))
            ->whereIn('jukir_id', $jukirIds)
            ->where('tahun', $this->tahun)
            ->groupBy('jukir_id')
            ->pluck('total_bayar', 'jukir_id');

        $isHistoricalMonth = $this->isHistoricalPeriod();
        foreach ($validJukirs as $jukir) {
            $totalNonTunai = 0;
            $jumlahNonTunai = 0;

            if ($jukir->merchant_id && isset($nonTunaiData[$jukir->merchant_id])) {
                $totalNonTunai += $nonTunaiData[$jukir->merchant_id]->total;
                $jumlahNonTunai += $nonTunaiData[$jukir->merchant_id]->jumlah;
            }
            if ($jukir->old_merchant_id && isset($nonTunaiData[$jukir->old_merchant_id])) {
                $totalNonTunai += $nonTunaiData[$jukir->old_merchant_id]->total;
                $jumlahNonTunai += $nonTunaiData[$jukir->old_merchant_id]->jumlah;
            }

            $tunai = (int) $tunaiData->get($jukir->id, 0);
            $kompensasiBulan = (int) $kompensasiBulanData->get($jukir->id, 0);

            if ($isHistoricalMonth) {
                if (isset($existingSummaryBulan[$jukir->id])) {
                    $diffPayload = $this->buildHistoricalSummaryUpdate(
                        $existingSummaryBulan[$jukir->id],
                        (int) $jumlahNonTunai,
                        $tunai,
                        (int) $totalNonTunai,
                        $kompensasiBulan
                    );
                    if ($diffPayload !== null) {
                        $existingSummaryBulan[$jukir->id]->update($diffPayload);
                    }
                } else {
                    $missingData = $this->buildHistoricalMissingRowData(
                        (int) $jukir->id,
                        (int) $jumlahNonTunai,
                        $tunai,
                        (int) $totalNonTunai,
                        $kompensasiBulan,
                        (string) ($jukir->ket_jukir ?? 'Active')
                    );
                    if ($missingData !== null) {
                        SummaryJukirMonth::create($missingData);
                    }
                }

                continue;
            }

            $isNonActiveInMonth = false;
            if ($jukir->ket_jukir === 'Non Active') {
                if (! empty($jukir->tgl_nonactive)) {
                    $nonactiveYm = Carbon::parse($jukir->tgl_nonactive)->format('Y-m');
                    $isNonActiveInMonth = ($monthNow >= $nonactiveYm);
                } else {
                    $isNonActiveInMonth = true;
                }
            }

            $existingPotensi = isset($existingSummaryBulan[$jukir->id]) ? (int) $existingSummaryBulan[$jukir->id]->potensi : null;
            $potensiBulanan = PotensiService::resolveMonthlyPotensi($jukir, $this->tahun, $this->bulan, $existingPotensi);
            $potensi = $isNonActiveInMonth ? 0 : $potensiBulanan;
            $ketJukirInMonth = $isNonActiveInMonth
                ? 'Non Active'
                : ($jukir->ket_jukir === 'Non Active' ? 'Active' : $jukir->ket_jukir);

            $total = $tunai + $totalNonTunai;
            $kurangSetor = $isNonActiveInMonth ? 0 : ($totalNonTunai + $kompensasiBulan - $potensi);

            $summaryData = [
                'jukir_id' => $jukir->id,
                'bulan' => $this->bulan,
                'tahun' => $this->tahun,
                'potensi' => $potensi,
                'jml_trx' => $jumlahNonTunai,
                'tunai' => $tunai,
                'non_tunai' => $totalNonTunai,
                'total' => $total,
                'kompensasi' => $kompensasiBulan,
                'kurang_setor' => $kurangSetor,
                'ket_jukir' => $ketJukirInMonth,
            ];

            if (isset($existingSummaryBulan[$jukir->id])) {
                $existingSummaryBulan[$jukir->id]->update($summaryData);
            } elseif (! $isNonActiveInMonth) {
                SummaryJukirMonth::create($summaryData);
            }
        }

        $summaryYearAgg = SummaryJukirMonth::select(
            'jukir_id',
            DB::raw('SUM(tunai) as total_tunai'),
            DB::raw('SUM(non_tunai) as total_non_tunai'),
            DB::raw('SUM(jml_trx) as total_jml_trx'),
            DB::raw('SUM(potensi) as total_potensi'),
            DB::raw('SUM(kurang_setor) as total_kurang_setor')
        )
            ->whereIn('jukir_id', $jukirIds)
            ->where('tahun', $this->tahun)
            ->groupBy('jukir_id')
            ->get()
            ->keyBy('jukir_id');

        $existingSummaryJukir = SummaryJukir::whereIn('jukir_id', $jukirIds)
            ->where('tahun', $this->tahun)
            ->get()
            ->keyBy('jukir_id');

        foreach ($validJukirs as $jukir) {
            $yearAgg = $summaryYearAgg->get($jukir->id);
            $potensiYear = $yearAgg ? (int) $yearAgg->total_potensi : 0;
            $nonTunaiYear = $yearAgg ? (int) $yearAgg->total_non_tunai : 0;
            $tunaiYear = $yearAgg ? (int) $yearAgg->total_tunai : 0;
            $jmlTrxYear = $yearAgg ? (int) $yearAgg->total_jml_trx : 0;

            $bayarKurangSetor = (int) $bayarKurangSetorData->get($jukir->id, 0);
            $setoranHarian = $nonTunaiYear - $bayarKurangSetor;
            $kompensasiTotal = (int) $kompensasiTotalData->get($jukir->id, 0);

            $kurangSetorYear = $yearAgg ? (int) $yearAgg->total_kurang_setor : 0;
            if ($kurangSetorYear > 0) {
                $kurangSetorYear = 0;
            }

            $totalYear = $tunaiYear + $nonTunaiYear;

            if ($isHistoricalMonth) {
                if (isset($existingSummaryJukir[$jukir->id])) {
                    $existingSj = $existingSummaryJukir[$jukir->id];
                    $lockedPotensiYear = (int) $existingSj->potensi;
                    $persentase = ($lockedPotensiYear > 0) ? round(($nonTunaiYear / $lockedPotensiYear) * 100, 2) : 0;

                    if (
                        (int) $existingSj->tunai !== $tunaiYear ||
                        (int) $existingSj->non_tunai !== $nonTunaiYear ||
                        (int) $existingSj->setoran_harian !== $setoranHarian ||
                        (int) $existingSj->bayar_kurang_setor !== $bayarKurangSetor ||
                        (int) $existingSj->kompensasi !== $kompensasiTotal ||
                        (int) $existingSj->jml_transaksi !== $jmlTrxYear ||
                        (int) $existingSj->total !== $totalYear ||
                        (int) $existingSj->kurang_setor !== $kurangSetorYear ||
                        round((float) $existingSj->persentase, 2) !== $persentase
                    ) {
                        $existingSj->update([
                            'tunai' => $tunaiYear,
                            'non_tunai' => $nonTunaiYear,
                            'setoran_harian' => $setoranHarian,
                            'bayar_kurang_setor' => $bayarKurangSetor,
                            'kompensasi' => $kompensasiTotal,
                            'jml_transaksi' => $jmlTrxYear,
                            'total' => $totalYear,
                            'kurang_setor' => $kurangSetorYear,
                            'persentase' => $persentase,
                        ]);
                    }
                } elseif ($totalYear > 0 || $kompensasiTotal > 0 || $bayarKurangSetor > 0) {
                    SummaryJukir::create([
                        'jukir_id' => $jukir->id,
                        'tahun' => $this->tahun,
                        'potensi' => $potensiYear,
                        'tunai' => $tunaiYear,
                        'non_tunai' => $nonTunaiYear,
                        'setoran_harian' => $setoranHarian,
                        'bayar_kurang_setor' => $bayarKurangSetor,
                        'kompensasi' => $kompensasiTotal,
                        'jml_transaksi' => $jmlTrxYear,
                        'total' => $totalYear,
                        'kurang_setor' => $kurangSetorYear,
                        'persentase' => 0,
                    ]);
                }

                continue;
            }

            $persentase = ($potensiYear > 0) ? ($nonTunaiYear / $potensiYear) * 100 : 0;

            SummaryJukir::updateOrCreate(
                [
                    'jukir_id' => $jukir->id,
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
                    'persentase' => round($persentase, 2),
                ]
            );
        }

        Log::info('UpdatePotensiJukirPerMonth: Sukses memproses '.count($validJukirs)." jukir untuk periode {$this->bulan}/{$this->tahun}.");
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

    /**
     * Build payload for a missing summary_jukir_month row during historical rerun.
     * Returns null when there are no transactions/kompensasi so phantom potensi rows are never created.
     *
     * @return array<string, int|string>|null
     */
    public function buildHistoricalMissingRowData(
        int $jukirId,
        int $jumlahNonTunai,
        int $tunai,
        int $totalNonTunai,
        int $kompensasiBulan,
        string $ketJukir = 'Active'
    ): ?array {
        if ($jumlahNonTunai === 0 && $tunai === 0 && $totalNonTunai === 0 && $kompensasiBulan === 0) {
            return null;
        }

        return [
            'jukir_id' => $jukirId,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'potensi' => 0,
            'jml_trx' => $jumlahNonTunai,
            'tunai' => $tunai,
            'non_tunai' => $totalNonTunai,
            'total' => $tunai + $totalNonTunai,
            'kompensasi' => $kompensasiBulan,
            'kurang_setor' => 0,
            'ket_jukir' => $ketJukir !== '' ? $ketJukir : 'Active',
        ];
    }
}
