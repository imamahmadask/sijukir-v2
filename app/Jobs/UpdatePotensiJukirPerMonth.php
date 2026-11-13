<?php

namespace App\Jobs;

use App\Models\HistoriJukir;
use App\Models\Jukir;
use App\Models\KurangSetor;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdatePotensiJukirPerMonth implements ShouldBeUnique, ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 1800;

    public $tries = 5;

    public $timeout = 300;

    protected $vendor;

    protected $tahun;

    protected $bulan;

    protected $affectedJukirIds;

    /**
     * Create a new job instance.
     *
     * @param  string|null  $vendor
     * @param  int|string|null  $bulan
     * @param  int|string|null  $tahun
     */
    public function __construct($vendor = null, $bulan = null, $tahun = null, ?array $affectedJukirIds = null)
    {
        $this->vendor = $vendor;
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->affectedJukirIds = $affectedJukirIds;
    }

    public function uniqueId(): string
    {
        return "{$this->vendor}-{$this->tahun}-{$this->bulan}";
    }

    /**
     * Execute the job using Bulk SQL Aggregation.
     */
    public function handle(): void
    {
        if (empty($this->bulan) || empty($this->tahun)) {
            Log::warning('UpdatePotensiJukirPerMonth: Bulan atau Tahun tidak diset.', [
                'bulan' => $this->bulan,
                'tahun' => $this->tahun,
            ]);

            return;
        }

        $targetVendor = ! empty($this->vendor) ? $this->vendor : 'BNTBS';

        // Proses jukir dengan merchant vendor terkait (default BNTBS, exclude QREN)
        $jukirQuery = Jukir::query()
            ->select([
                'id',
                'merchant_id',
                'old_merchant_id',
                'potensi_bulanan',
                'potensi_bulanan_upl',
                'ket_jukir',
                'tgl_terbit_qr',
                'tgl_nonactive',
                'status',
            ])
            ->whereHas('merchant', function ($query) use ($targetVendor) {
                $query->where('vendor', $targetVendor);
            });

        if (! empty($this->affectedJukirIds)) {
            $jukirQuery->whereIn('id', $this->affectedJukirIds);
        }

        $jukirs = $jukirQuery->get();

        if ($jukirs->isEmpty()) {
            return;
        }

        $allJukirIds = $jukirs->pluck('id')->all();

        $existingSummaryBulan = SummaryJukirMonth::where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->whereIn('jukir_id', $allJukirIds)
            ->get()
            ->keyBy('jukir_id');

        // 1. Bulk Aggregasi Non-Tunai per merchant_id
        $nonTunaiAggregates = TransNonTunai::selectRaw('merchant_id, SUM(total_nilai) as total, COUNT(total_nilai) as jumlah')
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('status', 'SUCCEED')
            ->groupBy('merchant_id')
            ->get()
            ->keyBy('merchant_id');

        // 2. Bulk Aggregasi Tunai per jukir_id
        $tunaiAggregates = TransaksiTunai::selectRaw('jukir_id, SUM(jumlah_transaksi) as total')
            ->whereYear('tgl_transaksi', $this->tahun)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->whereIn('jukir_id', $allJukirIds)
            ->groupBy('jukir_id')
            ->pluck('total', 'jukir_id');

        // 3. Bulk Aggregasi Kompensasi Libur per jukir_id untuk bulan ini
        $kompensasiMonthAggregates = HistoriJukir::selectRaw('jukir_id, SUM(kompensasi) as total')
            ->where('bulan_libur', $this->bulan)
            ->where('tahun_libur', $this->tahun)
            ->whereIn('jukir_id', $allJukirIds)
            ->groupBy('jukir_id')
            ->pluck('total', 'jukir_id');

        $monthNow = Carbon::createFromDate($this->tahun, $this->bulan, 1)->format('Y-m');

        $processedJukirIds = [];
        $monthlyData = [];

        foreach ($jukirs as $jukir) {
            // Cek jika tgl terbit QR belum aktif pada bulan ini
            if (! empty($jukir->tgl_terbit_qr)) {
                $monthAwalTap = Carbon::parse($jukir->tgl_terbit_qr)->format('Y-m');
                if ($monthAwalTap > $monthNow) {
                    continue;
                }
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

            // Ambil non-tunai dari merchant_id utama dan old_merchant_id (jika ada)
            $ntCurrent = $nonTunaiAggregates->get($jukir->merchant_id);
            $ntOld = $jukir->old_merchant_id ? $nonTunaiAggregates->get($jukir->old_merchant_id) : null;

            $totalNonTunai = (int) (($ntCurrent?->total ?? 0) + ($ntOld?->total ?? 0));
            $jmlNonTunai = (int) (($ntCurrent?->jumlah ?? 0) + ($ntOld?->jumlah ?? 0));
            $totalTunai = (int) ($tunaiAggregates->get($jukir->id) ?? 0);
            $kompensasiBulan = (int) ($kompensasiMonthAggregates->get($jukir->id) ?? 0);

            $hasTransactions = ($totalNonTunai > 0 || $totalTunai > 0);
            $hasExistingSummary = $existingSummaryBulan->has($jukir->id);

            // Jika Non Active pada bulan ini dan tidak memiliki record bulanan maupun transaksi, lewati
            if ($isNonActiveInMonth && ! $hasExistingSummary && ! $hasTransactions) {
                continue;
            }

            $potensiBulanan = ($jukir->potensi_bulanan_upl > 0) ? $jukir->potensi_bulanan_upl : ($jukir->potensi_bulanan ?? 0);
            $potensi = $isNonActiveInMonth ? 0 : $potensiBulanan;
            $ketJukirInMonth = $isNonActiveInMonth
                ? 'Non Active'
                : ($jukir->ket_jukir === 'Non Active' ? 'Active' : ($jukir->ket_jukir ?? 'Active'));

            $processedJukirIds[] = $jukir->id;

            $monthlyData[$jukir->id] = [
                'jukir_id' => $jukir->id,
                'bulan' => (int) $this->bulan,
                'tahun' => (int) $this->tahun,
                'potensi' => $potensi,
                'jml_trx' => $jmlNonTunai,
                'tunai' => $totalTunai,
                'non_tunai' => $totalNonTunai,
                'total' => $totalTunai + $totalNonTunai,
                'kompensasi' => $kompensasiBulan,
                'kurang_setor' => $isNonActiveInMonth ? 0 : ($totalNonTunai + $kompensasiBulan - $potensi),
                'ket_jukir' => $ketJukirInMonth,
            ];
        }

        if (empty($processedJukirIds)) {
            return;
        }

        // 4. Batch update ke summary_jukir_month
        $existingSummaryMonths = $existingSummaryBulan;

        $now = now();
        $toUpdateMonth = [];
        $toInsertMonth = [];

        foreach ($monthlyData as $jukirId => $data) {
            if ($existing = $existingSummaryMonths->get($jukirId)) {
                $data['id'] = $existing->id;
                $data['updated_at'] = $now;
                $toUpdateMonth[] = $data;
            } else {
                $data['created_at'] = $now;
                $data['updated_at'] = $now;
                $toInsertMonth[] = $data;
            }
        }

        if (! empty($toInsertMonth)) {
            foreach (array_chunk($toInsertMonth, 500) as $chunk) {
                SummaryJukirMonth::insert($chunk);
            }
        }

        if (! empty($toUpdateMonth)) {
            foreach (array_chunk($toUpdateMonth, 500) as $chunk) {
                SummaryJukirMonth::upsert(
                    $chunk,
                    ['id'],
                    ['potensi', 'jml_trx', 'tunai', 'non_tunai', 'total', 'kompensasi', 'kurang_setor', 'ket_jukir', 'updated_at']
                );
            }
        }

        // 5. Batch update ke summary_jukir (tahunan)
        $summaryYearAggregates = SummaryJukirMonth::selectRaw('jukir_id, SUM(tunai) as tunai, SUM(non_tunai) as non_tunai, SUM(jml_trx) as jml_trx, SUM(potensi) as potensi, SUM(kurang_setor) as kurang_setor')
            ->whereIn('jukir_id', $processedJukirIds)
            ->where('tahun', $this->tahun)
            ->groupBy('jukir_id')
            ->get()
            ->keyBy('jukir_id');

        $bayarKurangSetorAggregates = KurangSetor::selectRaw('jukir_id, SUM(jumlah) as total')
            ->whereIn('jukir_id', $processedJukirIds)
            ->where('tahun', $this->tahun)
            ->groupBy('jukir_id')
            ->pluck('total', 'jukir_id');

        $kompensasiAllAggregates = HistoriJukir::selectRaw('jukir_id, SUM(kompensasi) as total')
            ->whereIn('jukir_id', $processedJukirIds)
            ->groupBy('jukir_id')
            ->pluck('total', 'jukir_id');

        $existingSummaryYears = SummaryJukir::where('tahun', $this->tahun)
            ->whereIn('jukir_id', $processedJukirIds)
            ->get()
            ->keyBy('jukir_id');

        $toUpdateYear = [];
        $toInsertYear = [];

        foreach ($processedJukirIds as $jukirId) {
            $sy = $summaryYearAggregates->get($jukirId);
            $potensiYear = (int) ($sy?->potensi ?? 0);
            $tunaiYear = (int) ($sy?->tunai ?? 0);
            $nonTunaiYear = (int) ($sy?->non_tunai ?? 0);
            $jmlTrxYear = (int) ($sy?->jml_trx ?? 0);

            $bayarKurangSetor = (int) ($bayarKurangSetorAggregates->get($jukirId) ?? 0);
            $setoranHarian = $nonTunaiYear - $bayarKurangSetor;
            $kompensasiAll = (int) ($kompensasiAllAggregates->get($jukirId) ?? 0);

            $kurangSetorYear = (int) ($sy?->kurang_setor ?? ($nonTunaiYear - $potensiYear + $kompensasiAll));
            if ($kurangSetorYear > 0) {
                $kurangSetorYear = 0;
            }

            $persentase = ($potensiYear > 0) ? round(($nonTunaiYear / $potensiYear) * 100, 2) : 0;

            $yearData = [
                'jukir_id' => $jukirId,
                'tahun' => (int) $this->tahun,
                'potensi' => $potensiYear,
                'tunai' => $tunaiYear,
                'non_tunai' => $nonTunaiYear,
                'setoran_harian' => $setoranHarian,
                'bayar_kurang_setor' => $bayarKurangSetor,
                'kompensasi' => $kompensasiAll,
                'jml_transaksi' => $jmlTrxYear,
                'total' => $tunaiYear + $nonTunaiYear,
                'kurang_setor' => $kurangSetorYear,
                'persentase' => $persentase,
            ];

            if ($existing = $existingSummaryYears->get($jukirId)) {
                $yearData['id'] = $existing->id;
                $yearData['updated_at'] = $now;
                $toUpdateYear[] = $yearData;
            } else {
                $yearData['created_at'] = $now;
                $yearData['updated_at'] = $now;
                $toInsertYear[] = $yearData;
            }
        }

        if (! empty($toInsertYear)) {
            foreach (array_chunk($toInsertYear, 500) as $chunk) {
                SummaryJukir::insert($chunk);
            }
        }

        if (! empty($toUpdateYear)) {
            foreach (array_chunk($toUpdateYear, 500) as $chunk) {
                SummaryJukir::upsert(
                    $chunk,
                    ['id'],
                    [
                        'potensi', 'tunai', 'non_tunai', 'setoran_harian',
                        'bayar_kurang_setor', 'kompensasi', 'jml_transaksi',
                        'total', 'kurang_setor', 'persentase', 'updated_at',
                    ]
                );
            }
        }
    }
}
