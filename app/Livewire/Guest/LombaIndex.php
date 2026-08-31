<?php

namespace App\Livewire\Guest;

use Illuminate\Support\Facades\DB;
use Livewire\Component;

class LombaIndex extends Component
{
    public $tahun;

    public $bulan;

    public $bulanName;

    public $bulanAwal;

    public $bulanAkhir;

    public $nilaiAwal;

    public $nilaiAkhir;

    public function render()
    {
        $this->bulanAwal = $this->bulan;
        $this->bulanAkhir = $this->bulan;
        $this->bulanName = $this->bulan;

        if ($this->bulan == 'all') {
            $this->bulanName = 'Maret - Oktober';
            $this->bulanAwal = 3;
            $this->bulanAkhir = 10;
        }

        return view('livewire.guest.lomba-index');
    }

    public function mount()
    {
        $this->bulan = (int) date('m') - 1;
        $this->tahun = (int) date('Y');
    }

    public function topTrxJukirs($kategori)
    {
        if ($kategori == 1) {
            $this->nilaiAwal = 100001;
            $this->nilaiAkhir = 400000;
        } elseif ($kategori == 2) {
            $this->nilaiAwal = 35001;
            $this->nilaiAkhir = 100000;
        } elseif ($kategori == 3) {
            $this->nilaiAwal = 10000;
            $this->nilaiAkhir = 35000;
        }

        $jukirs = DB::table('jukirs')
            ->selectRaw('jukirs.id, jukirs.nama_jukir, jukirs.kode_jukir, jukirs.status,
                         IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian ) as PotensiHarian,
                         merchant.merchant_name, korlaps.nama, lokasis.titik_parkir, lokasis.lokasi_parkir,
                         SUM(summary_jukir_month.jml_trx) as Trx, SUM(summary_jukir_month.non_tunai) as Non_Tunai,
                         SUM(summary_jukir_month.total) as Total, summary_jukir_month.tahun'
            )
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->join('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->join('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
            ->join('summary_jukir_month', 'jukirs.id', '=', 'summary_jukir_month.jukir_id')
            ->where([
                ['summary_jukir_month.tahun', '=', $this->tahun],
                ['jukirs.status', '=', 'Non-Tunai'],
            ])
            ->whereBetween('summary_jukir_month.bulan', [$this->bulanAwal, $this->bulanAkhir])
            ->whereRaw('IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) BETWEEN ? AND ?', [$this->nilaiAwal, $this->nilaiAkhir])
            ->groupBy('jukirs.id', 'summary_jukir_month.tahun')
            ->orderByDesc('Trx')
            ->limit(6)
            ->get();

        return $jukirs;
    }
}
