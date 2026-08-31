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
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateSummaryJukir implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $tries = 25;

    public $timeout = 300;

    protected $jukirId;

    protected $tahun;

    protected $bulan;

    public function __construct($jukirId, $bulan, $tahun)
    {
        $this->jukirId = $jukirId;
        $this->tahun = $tahun;
        $this->bulan = $bulan;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $jukir = Jukir::find($this->jukirId);

        $month_now = Carbon::createFromDate($this->tahun, $this->bulan, 1)->format('Y-m');
        $month_awal_tap = Carbon::parse($jukir->tgl_terbit_qr)->format('Y-m');

        // Cek jika awal tappingnya lebih kecil dari bulan update
        if ($month_awal_tap <= $month_now) {
            $summary_bulan = $this->getSummaryBulan();
            $non_tunai_data = $this->getNonTunaiData($jukir);
            $tunai = $this->getTunaiData();
            $potensi = $this->calculatePotensi($jukir);

            $kompensasiBulan = HistoriJukir::where('jukir_id', $this->jukirId)
                ->where('bulan_libur', $this->bulan)
                ->where('tahun_libur', $this->tahun)
                ->sum('kompensasi');

            $summaryData = $this->prepareSummaryData($non_tunai_data, $tunai, $potensi, $kompensasiBulan);

            if ($summary_bulan) {
                $summary_bulan->update($summaryData);
            } else {
                SummaryJukirMonth::create($summaryData);
            }

            // Update summary jukir per year
            $summaryAll = SummaryJukirMonth::selectRaw('SUM(tunai) as tunai, SUM(non_tunai) as non_tunai, SUM(jml_trx) as jml_trx, SUM(potensi) as potensi, SUM(kurang_setor) as kurang_setor')
                ->where('jukir_id', $this->jukirId)->where('tahun', $this->tahun)
                ->first();

            $potensi = $summaryAll->potensi ?? 0;
            $non_tunai = $summaryAll->non_tunai ?? 0;
            $bayarKurangSetor = $this->getBayarKurangSetor() ?? 0;
            $setoranHarian = $non_tunai - $bayarKurangSetor;
            $kompensasi = $this->getKompensasi($this->jukirId) ?? 0;
            $kurang_setor = $non_tunai - $potensi + $kompensasi;
            if ($kurang_setor > 0) {
                $kurang_setor = 0;
            }

            $persentaseSetoran = ($potensi > 0) ? ($non_tunai / $potensi) * 100 : 0;

            SummaryJukir::updateOrCreate(
                [
                    'jukir_id' => $this->jukirId,
                    'tahun' => $this->tahun,
                ],
                [
                    'potensi' => $potensi,
                    'tunai' => $summaryAll->tunai ?? 0,
                    'non_tunai' => $non_tunai,
                    'setoran_harian' => $setoranHarian,
                    'bayar_kurang_setor' => $bayarKurangSetor,
                    'kompensasi' => $kompensasi,
                    'jml_transaksi' => $summaryAll->jml_trx ?? 0,
                    'total' => $summaryAll->tunai + $non_tunai,
                    'kurang_setor' => $kurang_setor,
                    'persentase' => $persentaseSetoran,
                ]
            );

            info("Update Summary Jukir Success for Jukir ID: $this->jukirId");
        } else {
            info("Update Summary Jukir Pending for Jukir ID: $this->jukirId");
        }

    }

    private function getKompensasi($id)
    {
        return HistoriJukir::where('jukir_id', $id)->sum('kompensasi');
    }

    private function getSummaryBulan()
    {
        return SummaryJukirMonth::whereHas('jukir', function ($q) {
            $q->where('id', $this->jukirId);
        })->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->first();
    }

    private function getNonTunaiData($jukir)
    {
        return TransNonTunai::selectRaw('SUM(total_nilai) as total, COUNT(total_nilai) as jumlah')
            ->where(function ($query) use ($jukir) {
                $query->where('merchant_id', $jukir->merchant_id)
                    ->orWhere('merchant_id', $jukir->old_merchant_id);
            })
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('status', 'SUCCEED')
            ->first();
    }

    private function getTunaiData()
    {
        return TransaksiTunai::where('jukir_id', $this->jukirId)
            ->whereYear('tgl_transaksi', $this->tahun)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->sum('jumlah_transaksi');
    }

    private function calculatePotensi($jukir)
    {
        $potensi_bulanan = ($jukir->potensi_bulanan_upl > 0) ? $jukir->potensi_bulanan_upl : $jukir->potensi_bulanan;

        return ($jukir->ket_jukir == 'Non Active') ? 0 : $potensi_bulanan;
    }

    private function prepareSummaryData($non_tunai_data, $tunai, $potensi, $kompensasiBulan)
    {
        $total_non_tunai = $non_tunai_data->total ?? 0;
        $jumlah_non_tunai = $non_tunai_data->jumlah ?? 0;

        return [
            'jukir_id' => $this->jukirId,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'potensi' => $potensi,
            'jml_trx' => $jumlah_non_tunai,
            'tunai' => $tunai,
            'non_tunai' => $total_non_tunai,
            'total' => $tunai + $total_non_tunai,
            'kompensasi' => $kompensasiBulan,
            'kurang_setor' => $total_non_tunai + $kompensasiBulan - $potensi,
            'ket_jukir' => Jukir::find($this->jukirId)->ket_jukir,
        ];
    }

    private function getBayarKurangSetor()
    {
        return KurangSetor::where('jukir_id', $this->jukirId)
            ->where('tahun', $this->tahun)
            ->sum('jumlah');
    }

    // public function handle()
    // {
    //     $potensi_bulanan = 0;

    //     $jukir = Jukir::find($this->jukirId);

    //     $summary_bulan = SummaryJukirMonth::whereHas('jukir', function($q) {
    //                         $q->where('id', $this->jukirId);
    //                     })->where('bulan', $this->bulan)
    //                     ->where('tahun', $this->tahun)
    //                     ->first();

    //     $non_tunai = TransNonTunai::selectRaw('SUM(total_nilai) as total, COUNT(total_nilai) as jumlah')
    //         ->where(function ($query) use ($jukir) {
    //             $query->where('merchant_id', $jukir->merchant_id)
    //                 ->orWhere('merchant_id', $jukir->old_merchant_id);
    //         })
    //         ->where('bulan', $this->bulan)
    //         ->where('tahun', $this->tahun)
    //         ->where('status', 'SUCCEED')
    //         ->first();

    //     $total_non_tunai = $non_tunai->total ?? 0;
    //     $jumlah_non_tunai = $non_tunai->jumlah ?? 0;

    //     $potensi_bulanan = ($jukir->potensi_bulanan_upl > 0) ? $jukir->potensi_bulanan_upl : $jukir->potensi_bulanan;

    //     $tunai = TransaksiTunai::where('jukir_id', $this->jukirId)
    //         ->whereYear('tgl_transaksi', $this->tahun)
    //         ->whereMonth('tgl_transaksi', $this->bulan)
    //         ->sum('jumlah_transaksi');

    //     $potensi = ($jukir->ket_jukir == 'Non Active') ? 0 : $potensi_bulanan;

    //     $summaryData = [
    //         'jukir_id' => $this->jukirId,
    //         'bulan' => $this->bulan,
    //         'tahun' => $this->tahun,
    //         'potensi' => $potensi,
    //         'jml_trx' => $jumlah_non_tunai,
    //         'tunai' => $tunai,
    //         'non_tunai' => $total_non_tunai,
    //         'total' => $tunai + $total_non_tunai,
    //         'kurang_setor' => $total_non_tunai - $potensi
    //     ];

    //     if ($summary_bulan) {
    //         $summary_bulan->update($summaryData);
    //     } else {
    //         SummaryJukirMonth::create($summaryData);
    //     }

    //     info("Update Summary Jukir Success for Jukir ID: $this->jukirId");

    // }
}
