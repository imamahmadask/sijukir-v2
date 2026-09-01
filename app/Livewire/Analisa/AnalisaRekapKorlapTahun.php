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

    public string $selectedPeriod = 'all';

    public array $selectedMonths = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];

    public function setPeriod(string $period): void
    {
        $this->selectedPeriod = $period;

        $this->selectedMonths = match ($period) {
            'q1' => [1, 2, 3],
            'q2' => [4, 5, 6],
            'q3' => [7, 8, 9],
            'q4' => [10, 11, 12],
            's1' => [1, 2, 3, 4, 5, 6],
            's2' => [7, 8, 9, 10, 11, 12],
            default => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
        };
    }

    public function selectSingleMonth(int $month): void
    {
        $this->selectedPeriod = 'single';
        $this->selectedMonths = [$month];
    }

    public function toggleMonth(int $month): void
    {
        $this->selectedPeriod = 'custom';

        if (in_array($month, $this->selectedMonths)) {
            $this->selectedMonths = array_values(array_diff($this->selectedMonths, [$month]));
        } else {
            $this->selectedMonths[] = $month;
            sort($this->selectedMonths);
        }

        if (count($this->selectedMonths) === 12) {
            $this->selectedPeriod = 'all';
        } elseif (count($this->selectedMonths) === 0) {
            $this->selectedPeriod = 'none';
        } elseif (count($this->selectedMonths) === 2 && in_array(1, $this->selectedMonths) && in_array(12, $this->selectedMonths)) {
            $this->selectedPeriod = 'jan_des';
        }
    }

    public function clearMonths(): void
    {
        $this->selectedPeriod = 'none';
        $this->selectedMonths = [];
    }

    public function updated($propertyName)
    {
        // triggers live re-render
    }

    public function resetToAll(): void
    {
        $this->setPeriod('all');
    }

    public function render()
    {
        $selectedYear = ! empty($this->tahun) ? (int) $this->tahun : (int) date('Y');

        $summaries = SummaryKorlap::query()
            ->with(['korlap:id,nama,status', 'area:id,Kecamatan,kode'])
            ->where('tahun', $selectedYear)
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

            // Filter data according to active selected months
            $activeData = ! empty($this->selectedMonths)
                ? $korlapData->whereIn('bulan', $this->selectedMonths)
                : $korlapData;

            $totalHijau = $activeData->sum('hijau');
            $totalKuning = $activeData->sum('kuning');
            $totalMerah = $activeData->sum('merah');
            $totalJukir = $activeData->sum('jml_jukir');

            $persenHijau = $totalJukir > 0 ? ($totalHijau / $totalJukir) * 100 : 0;
            $persenKuning = $totalJukir > 0 ? ($totalKuning / $totalJukir) * 100 : 0;
            $persenMerah = $totalJukir > 0 ? ($totalMerah / $totalJukir) * 100 : 0;

            $skorAkhir = ((($persenHijau * 9) + ($persenKuning * 3)) / 9);

            return [
                'korlap_nama' => $korlapNama,
                'korlap_status' => $status,
                'total_jukir' => $totalJukir,
                'persen_hijau' => $persenHijau,
                'persen_kuning' => $persenKuning,
                'persen_merah' => $persenMerah,
                'skor_akhir' => $skorAkhir,
                'data' => $korlapData,
            ];
        });

        $sortedSummaries = $processedSummaries->sortByDesc('skor_akhir');

        return view('livewire.analisa.analisa-rekap-korlap-tahun', [
            'summaries' => $summaries,
            'processedSummaries' => $sortedSummaries,
            'tahun' => $selectedYear,
        ]);
    }

    public function mount()
    {
        $this->tahun = date('Y');
        $this->currentMonth = date('m');

        $this->kecamatans = Area::orderBy('Kecamatan')->get();
    }
}
