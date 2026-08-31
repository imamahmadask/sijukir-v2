<?php

namespace App\Livewire\Lomba;

use App\Exports\LombaExport;
use App\Exports\LombaKorlapExport;
use App\Models\Korlap;
use App\Models\SummaryLombaKorlap;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Lomba Jukir')]
class Dashboard extends Component
{
    public $tahun;

    public $bulan;

    public $bulanName;

    public $bulanAwal;

    public $bulanAkhir;

    public $nilaiAwal;

    public $nilaiAkhir;

    public $month = [
        2, 3, 4, 5, 6, 7, 8, 9, 10,
    ];

    public function render()
    {
        if ($this->bulan >= 2 && $this->bulan <= 10) {
            $this->bulanName = $this->bulan;
            $this->bulanAwal = $this->bulan;
            $this->bulanAkhir = $this->bulan;
        } elseif ($this->bulan == 'all') {
            $this->bulanName = 'Februari - Oktober';
            $this->bulanAwal = 2;
            $this->bulanAkhir = 10;
        }

        return view('livewire.lomba.dashboard');
    }

    public function mount()
    {
        $this->bulan = 10;
        $this->tahun = 2023;
    }

    public function export()
    {
        return Excel::download(new LombaExport($this->bulan, $this->tahun), 'lomba_jukir.xlsx');
    }

    public function exportKorlap()
    {
        return Excel::download(new LombaKorlapExport($this->bulan, $this->tahun), 'lomba_korlap.xlsx');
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
                         IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) as PotensiHarian,
                         merchant.merchant_name, korlaps.nama, lokasis.titik_parkir, lokasis.lokasi_parkir,
                         SUM(summary_jukir_month.jml_trx) as Trx, SUM(summary_jukir_month.non_tunai) as Non_Tunai,
                         summary_jukir_month.tahun'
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

    public function korlap()
    {
        // $results = DB::table('korlaps')
        //     ->select(
        //         'korlaps.nama', 'korlaps.id',
        //         DB::raw('COUNT(DISTINCT CASE WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) > 100000 THEN jukirs.id END) as kategori_1'),
        //         DB::raw('COUNT(DISTINCT CASE WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) > 35000 AND IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) <= 100000 THEN jukirs.id END) as kategori_2'),
        //         DB::raw('COUNT(DISTINCT CASE WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) <= 35000 THEN jukirs.id END) as kategori_3'),
        //         DB::raw('COUNT(DISTINCT jukirs.id) as total_jukir'),
        //         DB::raw('SUM(CASE
        //                     WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) > 100000 THEN jukirs.hari_kerja_bulan * 50
        //                     WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) > 35000 AND IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) <= 100000 THEN jukirs.hari_kerja_bulan * 35
        //                     ELSE jukirs.hari_kerja_bulan * 25
        //                 END) as potensi_tap'),
        //         DB::raw('SUM(CASE
        //                 WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) > 100000 THEN jukirs.hari_kerja_bulan * 50
        //                 WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) > 35000 AND IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) <= 100000 THEN jukirs.hari_kerja_bulan * 35
        //                 ELSE jukirs.hari_kerja_bulan * 25
        //             END) * 0.7 as target_tap'),
        //         DB::raw('SUM(summary_jukir_month.jml_trx) as perolehan_tap'),
        //         DB::raw('SUM(summary_jukir_month.non_tunai) as perolehan_nominal'),
        //         DB::raw('IFNULL(SUM(summary_jukir_month.jml_trx) / NULLIF(SUM(CASE
        //                                                                 WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) > 100000 THEN jukirs.hari_kerja_bulan * 50
        //                                                                 WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) > 35000 AND IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) <= 100000 THEN jukirs.hari_kerja_bulan * 35
        //                                                                 ELSE jukirs.hari_kerja_bulan * 25
        //                                                             END) * 0.7, 0), 0) * 100 as persentase')
        //     )
        //     ->leftJoin('lokasis', 'korlaps.id', '=', 'lokasis.korlap_id')
        //     ->leftJoin('jukirs', 'lokasis.id', '=', 'jukirs.lokasi_id')
        //     ->leftJoin('summary_jukir_month', 'jukirs.id', '=', 'summary_jukir_month.jukir_id')
        //     // ->where('korlap_id', 16)
        //     ->whereBetween('summary_jukir_month.bulan', [$this->bulanAwal, $this->bulanAkhir])
        //     ->where('summary_jukir_month.tahun', $this->tahun)
        //     ->where('jukirs.status', '=', 'Non-Tunai')
        //     ->groupBy('korlaps.id', 'korlaps.nama')
        //     ->orderBy('persentase', 'desc')
        //     ->get();

        // foreach($results as $item){
        //     $cek = SummaryLombaKorlap::where('tahun', $this->tahun)
        //             ->where('bulan', $this->bulanAwal)
        //             ->where('korlap_id', $item->id)
        //             ->first();

        //     $summaryData = [
        //         'korlap_id' => $item->id,
        //         'bulan' =>$this->bulanAwal,
        //         'tahun' =>$this->tahun,
        //         'kategori_1' => $item->kategori_1,
        //         'kategori_2' => $item->kategori_2,
        //         'kategori_3' => $item->kategori_3,
        //         'total_jukir' => $item->total_jukir,
        //         'potensi_tap' => $item->potensi_tap,
        //         'target_tap' => $item->potensi_tap * 0.7,
        //         'perolehan_tap' => $item->perolehan_tap,
        //         'perolehan_nominal' => $item->perolehan_nominal,
        //         'persentase' => $item->perolehan_tap/($item->potensi_tap * 0.7)*100,
        //     ];

        //     if($cek){
        //         $cek->update($summaryData);
        //     }else{
        //         SummaryLombaKorlap::create($summaryData);
        //     }
        // }

        // $korlap = Korlap::all();
        // foreach($korlap as $item){
        //     $data = SummaryLombaKorlap::selectRaw('SUM(perolehan_tap) AS total_tap, SUM(perolehan_nominal) AS total_nominal, SUM(potensi_tap) AS potensi, SUM(target_tap) AS target')
        //         ->where('korlap_id', $item->id)
        //         ->where('tahun', $this->tahun)
        //         ->where('bulan', '!=', 13)
        //         ->first();

        //     $cek = SummaryLombaKorlap::where('tahun', $this->tahun)
        //         ->where('bulan', 13)
        //         ->where('korlap_id', $item->id)
        //         ->first();

        //     if($cek){
        //         $cek->update([
        //             'potensi_tap' => $data->potensi,
        //             'target_tap' => $data->target,
        //             'perolehan_tap' => $data->total_tap,
        //             'perolehan_nominal' => $data->total_nominal,
        //             'persentase' => ($data->total_tap / $data->target) * 100
        //         ]);
        //     }
        // }

        if ($this->bulan == 'all') {
            $this->bulanAwal = 13;
            $this->bulanAkhir = 13;
        }

        $results = SummaryLombaKorlap::with('korlap')
            ->selectRaw('korlap_id, sum(kategori_1) as kategori_1, sum(kategori_2) as kategori_2, sum(kategori_3) as kategori_3,
                    sum(total_jukir) as total_jukir, sum(potensi_tap) as potensi_tap, sum(target_tap) as target_tap,
                    sum(perolehan_tap) as perolehan_tap, sum(perolehan_nominal) as perolehan_nominal, sum(persentase) as persentase')
            ->where('tahun', $this->tahun)
            ->whereBetween('bulan', [$this->bulanAwal, $this->bulanAkhir])
            ->groupBy('korlap_id')
            ->orderBy('persentase', 'Desc')
            ->get();

        return $results;
    }
}
