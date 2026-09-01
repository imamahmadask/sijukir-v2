<?php

namespace App\Livewire\Analisa;

use App\Models\Area;
use App\Models\Korlap;
use App\Models\SummaryKorlapWeekly;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Analisa Rekap Minggu')]
class AnalisaKorlapMingguan extends Component
{
    use WithPagination;

    public $month;

    public $year;

    public $filterMinggu = 1;

    public $filterKorlap = '';   // renamed from $search for clarity

    public $filterKecamatan = '';

    public $kecamatans;

    public $list_korlap;

    protected $queryString = [
        'month', 'year', 'filterMinggu', 'filterKorlap', 'filterKecamatan',
    ];

    public function mount()
    {
        $this->month = Carbon::now()->month;
        $this->year = Carbon::now()->year;

        // Static lists — only fetched once on component mount
        $this->kecamatans = Area::orderBy('Kecamatan')->get();
        $this->list_korlap = Korlap::orderBy('nama')->get();
    }

    public function updated($propertyName)
    {
        $this->resetPage();
    }

    public function render()
    {
        $selectedMonth = (int) ($this->month ?: date('m'));
        $selectedYear = (int) ($this->year ?: date('Y'));
        $selectedMinggu = (int) ($this->filterMinggu ?: 1);

        // ── Main table query ────────────────────────────────────────────────
        $data = SummaryKorlapWeekly::with(['korlap.lokasi.area'])
            ->where('summary_korlap_weekly.bulan', $selectedMonth)
            ->where('summary_korlap_weekly.tahun', $selectedYear)
            ->where('summary_korlap_weekly.minggu', $selectedMinggu)
            ->when($this->filterKorlap, fn ($q) => $q->where('summary_korlap_weekly.korlap_id', $this->filterKorlap))
            ->when($this->filterKecamatan, fn ($q) => $q->whereHas('korlap.lokasi.area', fn ($sq) => $sq->where('id', $this->filterKecamatan)))
            ->join('korlaps', 'summary_korlap_weekly.korlap_id', '=', 'korlaps.id')
            ->select('summary_korlap_weekly.*')
            ->orderBy('summary_korlap_weekly.ach', 'desc')
            ->paginate(50);

        // ── Chart data ──────────────────────────────────────────────────────
        [$chartData, $chartMetadata] = $this->buildChartData($data);

        $this->dispatch('updateWeeklyChart', [
            'chartData' => $chartData,
            'metadata' => $chartMetadata,
        ]);

        return view('livewire.analisa.analisa-korlap-mingguan', compact('data', 'chartData', 'chartMetadata'));
    }

    // ── Chart builder ───────────────────────────────────────────────────────
    private function buildChartData($data): array
    {
        $labels = ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'];

        $palette = [
            '#6366f1', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444',
            '#8b5cf6', '#14b8a6', '#f97316', '#ec4899', '#84cc16',
        ];

        if ($this->filterKecamatan) {
            return $this->buildStatusTrendsChart($labels, $palette);
        }

        if ($this->filterKorlap) {
            return $this->buildSingleKorlapChart($labels);
        }

        return $this->buildAggregateAchChart($data, $labels, $palette);
    }

    /**
     * MODE: filter kecamatan — 3 line charts, each shows per-Korlap trend
     * of Hijau / Kuning / Merah over 4 weeks.
     * Uses ALL korlap in that kecamatan (not just the paginated page).
     */
    private function buildStatusTrendsChart(array $labels, array $palette): array
    {
        $allTrends = SummaryKorlapWeekly::with('korlap')
            ->where('bulan', $this->month)
            ->where('tahun', $this->year)
            ->whereHas('korlap.lokasi.area', fn ($q) => $q->where('id', $this->filterKecamatan))
            ->get()
            ->groupBy('korlap_id');

        $hijauDatasets = [];
        $kuningDatasets = [];
        $merahDatasets = [];

        foreach ($allTrends as $idx => $entries) {
            $name = $entries->first()->korlap->nama ?? 'Unknown';
            $color = $palette[$idx % count($palette)];
            $h = [0, 0, 0, 0];
            $k = [0, 0, 0, 0];
            $m = [0, 0, 0, 0];

            foreach ($entries as $row) {
                $w = (int) $row->minggu;
                if ($w >= 1 && $w <= 4) {
                    $h[$w - 1] = (int) $row->hijau;
                    $k[$w - 1] = (int) $row->kuning;
                    $m[$w - 1] = (int) $row->merah;
                }
            }

            $base = ['label' => $name, 'borderColor' => $color, 'backgroundColor' => $color.'33',
                'borderWidth' => 2, 'tension' => 0.4, 'fill' => false,
                'pointRadius' => 4, 'pointHoverRadius' => 6];

            $hijauDatasets[] = array_merge($base, ['data' => $h]);
            $kuningDatasets[] = array_merge($base, ['data' => $k]);
            $merahDatasets[] = array_merge($base, ['data' => $m]);
        }

        return [
            ['hijau' => $hijauDatasets, 'kuning' => $kuningDatasets, 'merah' => $merahDatasets],
            ['type' => 'status_trends', 'labels' => $labels, 'suffix' => ' Jukir',
                'title' => 'Tren Status Jukir per Korlap — Minggu 1–4'],
        ];
    }

    /**
     * MODE: single korlap selected — stacked area chart showing H/K/M for that korlap.
     */
    private function buildSingleKorlapChart(array $labels): array
    {
        $entries = SummaryKorlapWeekly::where('bulan', $this->month)
            ->where('tahun', $this->year)
            ->where('korlap_id', $this->filterKorlap)
            ->orderBy('minggu')
            ->get();

        $h = [0, 0, 0, 0];
        $k = [0, 0, 0, 0];
        $m = [0, 0, 0, 0];
        $korlapName = 'Korlap';

        foreach ($entries as $row) {
            $w = (int) $row->minggu;
            if ($w >= 1 && $w <= 4) {
                $h[$w - 1] = (int) $row->hijau;
                $k[$w - 1] = (int) $row->kuning;
                $m[$w - 1] = (int) $row->merah;
                $korlapName = $row->korlap->nama ?? $korlapName;
            }
        }

        $datasets = [
            ['label' => 'Hijau',  'data' => $h, 'borderColor' => '#10b981', 'backgroundColor' => '#10b98133',
                'borderWidth' => 2, 'tension' => 0.4, 'fill' => true, 'pointRadius' => 4],
            ['label' => 'Kuning', 'data' => $k, 'borderColor' => '#f59e0b', 'backgroundColor' => '#f59e0b33',
                'borderWidth' => 2, 'tension' => 0.4, 'fill' => true, 'pointRadius' => 4],
            ['label' => 'Merah',  'data' => $m, 'borderColor' => '#ef4444', 'backgroundColor' => '#ef444433',
                'borderWidth' => 2, 'tension' => 0.4, 'fill' => true, 'pointRadius' => 4],
        ];

        return [
            $datasets,
            ['type' => 'single_korlap', 'labels' => $labels, 'suffix' => ' Jukir',
                'title' => "Tren Status Jukir — {$korlapName}"],
        ];
    }

    /**
     * MODE: default — line chart of achievement % for top 10 korlaps.
     */
    private function buildAggregateAchChart($data, array $labels, array $palette): array
    {
        $korlapIds = $data->pluck('korlap_id')->toArray();

        $trends = SummaryKorlapWeekly::where('bulan', $this->month)
            ->where('tahun', $this->year)
            ->whereIn('korlap_id', $korlapIds)
            ->get()
            ->groupBy('korlap_id');

        $datasets = [];
        $idx = 0;

        foreach ($data as $item) {
            if ($idx >= 10) {
                break;
            }
            $korlapTrend = $trends->get($item->korlap_id, collect());
            $weeks = [0, 0, 0, 0];
            foreach ($korlapTrend as $t) {
                $w = (int) $t->minggu;
                if ($w >= 1 && $w <= 4) {
                    $weeks[$w - 1] = round($t->ach, 1);
                }
            }
            $color = $palette[$idx % count($palette)];
            $datasets[] = [
                'label' => $item->korlap->nama,
                'data' => $weeks,
                'borderColor' => $color,
                'backgroundColor' => $color.'33',
                'borderWidth' => 2,
                'tension' => 0.4,
                'fill' => false,
                'pointRadius' => 4,
                'pointHoverRadius' => 6,
            ];
            $idx++;
        }

        return [
            $datasets,
            ['type' => 'line', 'labels' => $labels, 'suffix' => '%',
                'title' => 'Tren Capaian (%) Mingguan — Top 10 Korlap'],
        ];
    }
}
