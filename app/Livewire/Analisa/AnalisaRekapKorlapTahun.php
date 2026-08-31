<?php

namespace App\Livewire\Analisa;

use App\Models\Area;
use App\Models\SummaryKorlap;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Analisa Rekap Tahun')]
class AnalisaRekapKorlapTahun extends Component
{
    public $search = '';

    public $filterKecamatan;

    public $filterStatus;

    public $kecamatans;

    public $tahun;

    public $currentMonth;

    public function render()
    {

        $summaries = SummaryKorlap::query()
            ->with(['korlap:id,nama,status', 'area:id,Kecamatan,kode'])
            ->where('tahun', $this->tahun)
            ->when($this->search, function ($query) {
                $query->whereHas('korlap', function ($query) {
                    $query->where('nama', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterStatus, function ($query) {
                $query->whereHas('korlap', function ($query) {
                    $query->where('status', $this->filterStatus);
                });
            })
            ->when($this->filterKecamatan, function ($query) {
                $query->whereHas('area', function ($query) {
                    $query->where('kode', 'like', '%'.$this->filterKecamatan.'%');
                });
            })
            ->get()
            ->groupBy('korlap_id');

        $processedSummaries = $summaries->map(function ($korlapData, $korlapId) {
            $korlap = $korlapData->first()->korlap;
            $korlapNama = $korlap->nama ?? 'Unknown';
            $status = $korlap->status ?? '-';

            $totalHijau = $korlapData->sum('hijau');
            $totalKuning = $korlapData->sum('kuning');
            $totalMerah = $korlapData->sum('merah');
            $totalJukir = $korlapData->sum('jml_jukir');

            $persenHijau = $totalJukir > 0 ? ($totalHijau / $totalJukir) * 100 : 0;
            $persenKuning = $totalJukir > 0 ? ($totalKuning / $totalJukir) * 100 : 0;
            $persenMerah = $totalJukir > 0 ? ($totalMerah / $totalJukir) * 100 : 0;

            // Menghitung skor tertimbang (Max: 100)
            // $skorTertimbang = (($persenHijau * 9) + ($persenKuning * 3) + ($persenMerah * 0));
            $skorAkhir = ((($persenHijau * 9) + ($persenKuning * 3)) / 9);

            // Normalisasi ke skala 0-100
            // $skorNormalisasi = $skorTertimbang / 9;

            return [
                'korlap_nama' => $korlapNama,
                'korlap_status' => $status,
                'total_jukir' => $totalJukir,
                'persen_hijau' => $persenHijau,
                'persen_kuning' => $persenKuning,
                'persen_merah' => $persenMerah,
                // 'skor_tertimbang' => $skorTertimbang,
                // 'skor_normalisasi' => $skorNormalisasi,
                'skor_akhir' => $skorAkhir,
                'data' => $korlapData,
            ];
        });
        // dd($processedSummaries);
        // $sortedSummaries = $processedSummaries->sortByDesc('skor_tertimbang');
        $sortedSummaries = $processedSummaries->sortByDesc('skor_akhir');

        return view('livewire.analisa.analisa-rekap-korlap-tahun', [
            'summaries' => $summaries,
            'processedSummaries' => $sortedSummaries,
        ]);
    }

    public function mount()
    {
        $this->tahun = date('Y');
        $this->currentMonth = date('m');

        $this->kecamatans = Area::orderBy('Kecamatan')->get();
    }
}
