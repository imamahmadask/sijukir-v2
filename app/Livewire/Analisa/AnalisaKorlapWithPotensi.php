<?php

namespace App\Livewire\Analisa;

use App\Models\Area;
use App\Models\Korlap;
use App\Models\SummaryKorlap2;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Analisa Korlap & Potensi')]
class AnalisaKorlapWithPotensi extends Component
{
    public $search = '';

    public $filterKecamatan;

    public $kecamatans;

    public $tahun;

    public $bulan;

    public $currentMonth;

    public function updated($propertyName)
    {
        // triggers live re-render
    }

    public function mount()
    {
        $this->tahun = (int) date('Y');
        $this->bulan = date('m');

        $this->kecamatans = Area::all();
    }

    public function render()
    {
        $selectedYear = ! empty($this->tahun) ? (int) $this->tahun : (int) date('Y');
        $this->currentMonth = $this->bulan ?: 'all';

        $query = SummaryKorlap2::with('korlap')
            ->where('tahun', $selectedYear)
            ->when($this->currentMonth !== 'all', function ($q) {
                return $q->where('bulan', (int) $this->currentMonth);
            })
            ->when($this->filterKecamatan, function ($q) {
                return $q->whereHas('korlap.lokasi.area', function ($q) {
                    return $q->where('kode', 'like', '%'.$this->filterKecamatan.'%');
                });
            })
            ->when($this->search, function ($q) {
                return $q->whereHas('korlap', function ($q) {
                    $query = '%'.$this->search.'%';

                    return $q->where('nama', 'like', $query);
                });
            });

        if ($this->currentMonth === 'all') {
            $korlaps = $query->selectRaw(
                'korlap_id,
                    SUM(jml_jukir) as jml_jukir,
                    SUM(potensi_harian) as potensi_harian,
                    SUM(potensi_bulanan) as potensi_bulanan,
                    SUM(kompensasi) as kompensasi,
                    SUM(pencapaian) as pencapaian,
                    IF(SUM(potensi_bulanan) > 0, (SUM(pencapaian + kompensasi) / SUM(potensi_bulanan)) * 100, 0) as ach'
            )
                ->groupBy('korlap_id')
                ->orderBy('ach', 'desc')
                ->get();
        } else {
            $korlaps = $query->orderBy('ach', 'desc')->get();
        }

        return view('livewire.analisa.analisa-korlap-with-potensi', [
            'korlaps' => $korlaps,
            'tahun' => $selectedYear,
        ]);
    }

    public function inputdatakorlap($limitBulan = null, $limitTahun = null)
    {
        $startMonth = $limitBulan ? (int) $limitBulan : 1;
        $endMonth = $limitBulan ? (int) $limitBulan : (int) $this->bulan;
        $year = $limitTahun ? $limitTahun : $this->tahun;

        for ($i = $startMonth; $i <= $endMonth; $i++) {
            $korlaps = Korlap::select(
                'korlaps.id as id',
                'korlaps.nama as Korlap',
                'areas.Kecamatan as Kecamatan',
                DB::raw("COUNT(DISTINCT CASE WHEN summary_jukir_month.ket_jukir = 'Active' THEN jukirs.id END) as jumlah_jukir"),
                DB::raw("SUM(CASE WHEN summary_jukir_month.ket_jukir = 'Active' THEN (CASE WHEN uji_petik > 0 THEN uji_petik ELSE potensi_harian END) ELSE 0 END) as total_potensi_harian"),
                DB::raw("SUM(CASE WHEN summary_jukir_month.ket_jukir = 'Active' THEN (CASE WHEN potensi_bulanan_upl > 0 THEN potensi_bulanan_upl ELSE potensi_bulanan END) ELSE 0 END) as total_potensi_bulanan"),
                DB::raw('SUM(COALESCE(summary_jukir_month.kompensasi, 0)) as total_kompensasi'),
                DB::raw('SUM(COALESCE(summary_jukir_month.non_tunai, 0)) as total_pendapatan')
            )
                ->join('lokasis', 'korlaps.id', '=', 'lokasis.korlap_id')
                ->join('areas', 'lokasis.area_id', '=', 'areas.id')
                ->join('jukirs', 'lokasis.id', '=', 'jukirs.lokasi_id')
                ->leftJoin('summary_jukir_month', function ($join) use ($i, $year) {
                    $join->on('summary_jukir_month.jukir_id', '=', 'jukirs.id')
                        ->where('summary_jukir_month.bulan', $i)
                        ->where('summary_jukir_month.tahun', $year);
                })
                ->groupBy('korlaps.id', 'korlaps.nama', 'areas.Kecamatan')
                ->get();

            foreach ($korlaps as $korlap) {
                $potensi = $korlap->total_potensi_bulanan;
                $ach = $potensi > 0 ? (($korlap->total_pendapatan + $korlap->total_kompensasi) / $potensi) * 100 : 0;
                SummaryKorlap2::updateOrCreate(
                    [
                        'korlap_id' => $korlap->id,
                        'tahun' => $year,
                        'bulan' => $i,
                    ],
                    [
                        'jml_jukir' => $korlap->jumlah_jukir,
                        'potensi_harian' => $korlap->total_potensi_harian,
                        'potensi_bulanan' => $korlap->total_potensi_bulanan,
                        'kompensasi' => $korlap->total_kompensasi,
                        'pencapaian' => $korlap->total_pendapatan,
                        'ach' => $ach,
                    ]
                );
            }
        }
    }
}
