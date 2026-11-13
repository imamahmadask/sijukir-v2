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
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateSummaryJukir implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 1800;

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

    public function uniqueId(): string
    {
        return "{$this->jukirId}-{$this->tahun}-{$this->bulan}";
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $jukir = Jukir::with('merchant')->find($this->jukirId);
        if (! $jukir) {
            return;
        }

        // QREN sudah tidak digunakan lagi, hanya jukir dengan merchant BNTBS yang diupdate bulanan
        if (! $jukir->merchant || $jukir->merchant->vendor !== 'BNTBS') {
            return;
        }

        $month_now = Carbon::createFromDate($this->tahun, $this->bulan, 1)->format('Y-m');
        $month_nonactive = ! empty($jukir->tgl_nonactive) ? Carbon::parse($jukir->tgl_nonactive)->format('Y-m') : null;
        $isNonActiveInMonth = ($jukir->ket_jukir === 'Non Active') && (! $month_nonactive || $month_now >= $month_nonactive);

        $month_awal_tap = ! empty($jukir->tgl_terbit_qr) ? Carbon::parse($jukir->tgl_terbit_qr)->format('Y-m') : null;

        // Cek jika awal tappingnya lebih kecil dari bulan update (atau tgl_terbit_qr null)
        if (! $month_awal_tap || $month_awal_tap <= $month_now) {
            $summary_bulan = $this->getSummaryBulan();

            // Jika jukir sudah Non Active pada bulan ini dan belum ada record bulanan, lewati pembuatan record baru
            if ($isNonActiveInMonth && ! $summary_bulan) {
                return;
            }

            $non_tunai_data = $this->getNonTunaiData($jukir);
            $tunai = $this->getTunaiData();
            $potensi = $isNonActiveInMonth ? 0 : $this->calculatePotensi($jukir);

            $kompensasiBulan = HistoriJukir::where('jukir_id', $this->jukirId)
                ->where('bulan_libur', $this->bulan)
                ->where('tahun_libur', $this->tahun)
                ->sum('kompensasi');

            $summaryData = $this->prepareSummaryData($non_tunai_data, $tunai, $potensi, $kompensasiBulan, $jukir->ket_jukir, $isNonActiveInMonth);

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
            $kurang_setor = $summaryAll->kurang_setor ?? ($non_tunai - $potensi + $kompensasi);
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
                    'total' => ($summaryAll->tunai ?? 0) + $non_tunai,
                    'kurang_setor' => $kurang_setor,
                    'persentase' => $persentaseSetoran,
                ]
            );
        }
    }

    private function getKompensasi($id)
    {
        return HistoriJukir::where('jukir_id', $id)->sum('kompensasi');
    }

    private function getSummaryBulan()
    {
        return SummaryJukirMonth::where('jukir_id', $this->jukirId)
            ->where('bulan', $this->bulan)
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
        $start = Carbon::createFromDate($this->tahun, $this->bulan, 1)->startOfMonth()->toDateString();
        $end = Carbon::createFromDate($this->tahun, $this->bulan, 1)->endOfMonth()->toDateString();

        return TransaksiTunai::where('jukir_id', $this->jukirId)
            ->whereBetween('tgl_transaksi', [$start, $end])
            ->sum('jumlah_transaksi');
    }

    private function calculatePotensi($jukir)
    {
        return ($jukir->potensi_bulanan_upl > 0) ? $jukir->potensi_bulanan_upl : $jukir->potensi_bulanan;
    }

    private function prepareSummaryData($non_tunai_data, $tunai, $potensi, $kompensasiBulan, $ketJukir = 'Active', bool $isNonActiveInMonth = false)
    {
        $total_non_tunai = $non_tunai_data->total ?? 0;
        $jumlah_non_tunai = $non_tunai_data->jumlah ?? 0;

        return [
            'jukir_id' => $this->jukirId,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'potensi' => $isNonActiveInMonth ? 0 : $potensi,
            'jml_trx' => $jumlah_non_tunai,
            'tunai' => $tunai,
            'non_tunai' => $total_non_tunai,
            'total' => $tunai + $total_non_tunai,
            'kompensasi' => $kompensasiBulan,
            'kurang_setor' => $isNonActiveInMonth ? 0 : ($total_non_tunai + $kompensasiBulan - $potensi),
            'ket_jukir' => $isNonActiveInMonth ? 'Non Active' : ($ketJukir === 'Non Active' ? 'Active' : ($ketJukir ?? 'Active')),
        ];
    }

    private function getBayarKurangSetor()
    {
        return KurangSetor::where('jukir_id', $this->jukirId)
            ->where('tahun', $this->tahun)
            ->sum('jumlah');
    }
}
