<?php

namespace App\Livewire\Analisa;

use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Analisa Harian')]
class AnalisaHarian extends Component
{
    public $periode = '30_hari'; // '7_hari', '14_hari', '30_hari', 'bulan_ini', 'kustom'

    public $referenceDate;

    public $maxAvailableDate;

    public $startDate;

    public $endDate;

    public $bulan; // YYYY-MM

    public $availableYears = [];

    public $availableMonths = [];

    public $chartType = 'line'; // 'line', 'bar'

    public $chartMetric = 'both'; // 'rp', 'trx', 'both'

    public $search = '';

    public $sortField = 'tanggal';

    public $sortDirection = 'desc';

    public $hideEmptyDays = false; // Toggle sembunyikan hari tanpa transaksi (nihil)

    public $statusFilter = 'all';  // 'all', 'active', 'diatas', 'dibawah', 'nihil'

    protected $cachedCalculatedData = null;

    protected $listeners = [
        'refreshAnalisaHarian' => '$refresh',
    ];

    public function toggleHideEmptyDays(): void
    {
        $this->hideEmptyDays = ! $this->hideEmptyDays;
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function setStatusFilter($filter): void
    {
        $this->statusFilter = $filter;
    }

    public function mount(): void
    {
        $latestRecord = TransNonTunai::where('status', 'SUCCEED')->max('tgl_transaksi');
        $this->maxAvailableDate = $latestRecord ? Carbon::parse($latestRecord)->format('Y-m-d') : Carbon::today()->format('Y-m-d');

        // Cek apakah ada data dalam 7 hari terakhir dari hari ini
        $hasRecentData = TransNonTunai::where('status', 'SUCCEED')
            ->where('tgl_transaksi', '>=', Carbon::today()->subDays(7)->startOfDay())
            ->exists();

        if ($hasRecentData) {
            $this->referenceDate = Carbon::today()->format('Y-m-d');
        } else {
            $this->referenceDate = $this->maxAvailableDate;
        }

        $refCarbon = Carbon::parse($this->referenceDate);
        $this->bulan = $refCarbon->format('Y-m');

        // Rentang tanggal default (30 hari terakhir dari referenceDate)
        $this->endDate = $this->referenceDate;
        $this->startDate = Carbon::parse($this->endDate)->subDays(29)->format('Y-m-d');

        // Ambil daftar tahun unik
        $years = TransNonTunai::where('status', 'SUCCEED')
            ->selectRaw('DISTINCT YEAR(tgl_transaksi) as yr')
            ->orderBy('yr', 'desc')
            ->pluck('yr')
            ->toArray();
        $this->availableYears = ! empty($years) ? $years : [Carbon::today()->year];

        // Ambil daftar bulan unik (YYYY-MM)
        $months = TransNonTunai::where('status', 'SUCCEED')
            ->selectRaw("DISTINCT DATE_FORMAT(tgl_transaksi, '%Y-%m') as ym")
            ->orderBy('ym', 'desc')
            ->pluck('ym')
            ->toArray();
        $this->availableMonths = ! empty($months) ? $months : [$this->bulan];
    }

    public function setPeriode($periode): void
    {
        $this->periode = $periode;
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function setChartType($type): void
    {
        $this->chartType = $type;
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function setChartMetric($metric): void
    {
        $this->chartMetric = $metric;
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function updatedReferenceDate(): void
    {
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function updatedBulan(): void
    {
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function updatedStartDate(): void
    {
        if ($this->startDate && $this->endDate && $this->startDate > $this->endDate) {
            $this->endDate = $this->startDate;
        }
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function updatedEndDate(): void
    {
        if ($this->startDate && $this->endDate && $this->endDate < $this->startDate) {
            $this->startDate = $this->endDate;
        }
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function sortBy($field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'desc';
        }
    }

    public function emitChartUpdate(): void
    {
        $data = $this->calculateData();
        $this->dispatch('updateAnalisaHarianChart',
            chartData: $data['chartData'],
            chartType: $this->chartType,
            chartMetric: $this->chartMetric,
            avgDailyRp: $data['summary']['avgDailyRp'],
        );
    }

    public function calculateData(): array
    {
        if ($this->cachedCalculatedData !== null) {
            return $this->cachedCalculatedData;
        }

        // Tentukan rentang $start dan $end berdasarkan periode
        if ($this->periode === '7_hari') {
            $end = Carbon::parse($this->referenceDate)->endOfDay();
            $start = Carbon::parse($this->referenceDate)->subDays(6)->startOfDay();
            $periodeLabel = $start->isoFormat('D MMM YYYY').' - '.$end->isoFormat('D MMM YYYY').' (7 Hari)';
        } elseif ($this->periode === '14_hari') {
            $end = Carbon::parse($this->referenceDate)->endOfDay();
            $start = Carbon::parse($this->referenceDate)->subDays(13)->startOfDay();
            $periodeLabel = $start->isoFormat('D MMM YYYY').' - '.$end->isoFormat('D MMM YYYY').' (14 Hari)';
        } elseif ($this->periode === '30_hari') {
            $end = Carbon::parse($this->referenceDate)->endOfDay();
            $start = Carbon::parse($this->referenceDate)->subDays(29)->startOfDay();
            $periodeLabel = $start->isoFormat('D MMM YYYY').' - '.$end->isoFormat('D MMM YYYY').' (30 Hari)';
        } elseif ($this->periode === 'bulan_ini') {
            $monthCarbon = Carbon::parse($this->bulan.'-01');
            $start = $monthCarbon->copy()->startOfMonth()->startOfDay();
            $end = $monthCarbon->copy()->endOfMonth()->endOfDay();
            $periodeLabel = 'Bulan '.$monthCarbon->isoFormat('MMMM YYYY');
        } else { // 'kustom'
            $start = Carbon::parse($this->startDate ?: $this->referenceDate)->startOfDay();
            $end = Carbon::parse($this->endDate ?: $this->referenceDate)->endOfDay();
            if ($start > $end) {
                $temp = $start->copy();
                $start = $end->copy()->startOfDay();
                $end = $temp->copy()->endOfDay();
            }
            $diffDays = $start->diffInDays($end) + 1;
            $periodeLabel = $start->isoFormat('D MMM YYYY').' - '.$end->isoFormat('D MMM YYYY')." ({$diffDays} Hari)";
        }

        // Query transaksi harian dari tabel trans_non_tunai
        $query = DB::table('trans_non_tunai')
            ->selectRaw('
                DATE(tgl_transaksi) as d_key,
                COUNT(*) as total_trx,
                SUM(total_nilai) as total_rp,
                COUNT(DISTINCT merchant_name) as total_jukir,
                SUM(CASE WHEN total_nilai = 1000 THEN 1 ELSE 0 END) as motor_trx,
                SUM(CASE WHEN total_nilai = 1000 THEN total_nilai ELSE 0 END) as motor_rp,
                SUM(CASE WHEN total_nilai = 2000 THEN 1 ELSE 0 END) as mobil_trx,
                SUM(CASE WHEN total_nilai = 2000 THEN total_nilai ELSE 0 END) as mobil_rp,
                SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN 1 ELSE 0 END) as dinamis_trx,
                SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN total_nilai ELSE 0 END) as dinamis_rp
            ')
            ->where('status', 'SUCCEED')
            ->whereBetween('tgl_transaksi', [$start, $end])
            ->groupBy('d_key');

        $rows = $query->get()->keyBy('d_key');

        // Bentuk deret tanggal harian tanpa jeda (sequence)
        $curr = $start->copy();
        $dailyRecords = [];
        $chartLabels = [];
        $chartRp = [];
        $chartTrx = [];

        $grandTotalRp = 0;
        $grandTotalTrx = 0;
        $sumJukir = 0;
        $activeDaysCount = 0;
        $totalCalendarDays = 0;

        while ($curr <= $end) {
            $totalCalendarDays++;
            $key = $curr->format('Y-m-d');
            $r = $rows[$key] ?? null;

            $rp = $r ? (int) $r->total_rp : 0;
            $trx = $r ? (int) $r->total_trx : 0;
            $jukir = $r ? (int) $r->total_jukir : 0;
            $motorTrx = $r ? (int) $r->motor_trx : 0;
            $mobilTrx = $r ? (int) $r->mobil_trx : 0;
            $dinamisTrx = $r ? (int) $r->dinamis_trx : 0;
            $avgPerTrx = $trx > 0 ? round($rp / $trx) : 0;

            if ($trx > 0) {
                $activeDaysCount++;
                $grandTotalRp += $rp;
                $grandTotalTrx += $trx;
                $sumJukir += $jukir;
            }

            $chartLabels[] = $curr->isoFormat('D MMM');
            $chartRp[] = $rp;
            $chartTrx[] = $trx;

            $dailyRecords[$key] = [
                'tanggal' => $key,
                'hari' => $curr->isoFormat('dddd'),
                'label' => $curr->isoFormat('dddd, D MMMM YYYY'),
                'short_label' => $curr->isoFormat('D MMM'),
                'total_rp' => $rp,
                'total_trx' => $trx,
                'total_jukir' => $jukir,
                'motor_trx' => $motorTrx,
                'mobil_trx' => $mobilTrx,
                'dinamis_trx' => $dinamisTrx,
                'avg_per_trx' => $avgPerTrx,
                'is_active' => $trx > 0,
            ];

            $curr->addDay();
        }

        // Hitung statistik dan rata-rata
        $avgDailyRp = $activeDaysCount > 0 ? round($grandTotalRp / $activeDaysCount) : 0;
        $avgCalendarDailyRp = $totalCalendarDays > 0 ? round($grandTotalRp / $totalCalendarDays) : 0;
        $avgDailyTrx = $activeDaysCount > 0 ? round($grandTotalTrx / $activeDaysCount) : 0;
        $avgPerTrxAll = $grandTotalTrx > 0 ? round($grandTotalRp / $grandTotalTrx) : 0;
        $avgDailyJukir = $activeDaysCount > 0 ? round($sumJukir / $activeDaysCount) : 0;

        // Cari hari tertinggi dan terendah (dari hari aktif)
        $peakDay = null;
        $lowestDay = null;

        foreach ($dailyRecords as $key => &$rec) {
            $diffFromAvg = $rec['total_rp'] - $avgDailyRp;
            $pctFromAvg = $avgDailyRp > 0 ? round(($diffFromAvg / $avgDailyRp) * 100, 1) : 0;

            $rec['diff_from_avg'] = $diffFromAvg;
            $rec['pct_from_avg'] = $pctFromAvg;

            if (! $rec['is_active']) {
                $rec['status'] = 'tidak_ada';
                $rec['status_label'] = 'Tidak Ada Transaksi';
            } elseif ($rec['total_rp'] >= $avgDailyRp) {
                $rec['status'] = 'diatas';
                $rec['status_label'] = 'Di Atas Rata-rata';
            } else {
                $rec['status'] = 'dibawah';
                $rec['status_label'] = 'Di Bawah Rata-rata';
            }

            if ($rec['is_active']) {
                if ($peakDay === null || $rec['total_rp'] > $peakDay['total_rp']) {
                    $peakDay = $rec;
                }
                if ($lowestDay === null || $rec['total_rp'] < $lowestDay['total_rp']) {
                    $lowestDay = $rec;
                }
            }
        }
        unset($rec);

        if ($this->hideEmptyDays && $activeDaysCount > 0) {
            $chartLabels = [];
            $chartRp = [];
            $chartTrx = [];
            foreach ($dailyRecords as $rec) {
                if ($rec['is_active']) {
                    $chartLabels[] = $rec['short_label'];
                    $chartRp[] = $rec['total_rp'];
                    $chartTrx[] = $rec['total_trx'];
                }
            }
        }

        $chartAvgBenchmark = array_fill(0, count($chartLabels), $avgDailyRp);

        $summary = [
            'grandTotalRp' => $grandTotalRp,
            'grandTotalTrx' => $grandTotalTrx,
            'activeDaysCount' => $activeDaysCount,
            'totalCalendarDays' => $totalCalendarDays,
            'inactiveDaysCount' => max(0, $totalCalendarDays - $activeDaysCount),
            'avgDailyRp' => $avgDailyRp,
            'avgCalendarDailyRp' => $avgCalendarDailyRp,
            'avgDailyTrx' => $avgDailyTrx,
            'avgPerTrxAll' => $avgPerTrxAll,
            'avgDailyJukir' => $avgDailyJukir,
            'periodeLabel' => $periodeLabel,
            'peakDay' => $peakDay,
            'lowestDay' => $lowestDay,
            'hideEmptyDays' => $this->hideEmptyDays,
        ];

        $datasets = [];

        if ($this->chartMetric === 'rp' || $this->chartMetric === 'both') {
            $datasets[] = [
                'label' => 'Setoran Harian (Rp)',
                'data' => $chartRp,
                'borderColor' => '#2563eb',
                'backgroundColor' => $this->chartType === 'line' ? 'rgba(37, 99, 235, 0.12)' : '#2563eb',
                'borderWidth' => 2.5,
                'tension' => 0.35,
                'fill' => $this->chartType === 'line',
                'pointRadius' => 3,
                'pointHoverRadius' => 6,
                'pointBackgroundColor' => '#2563eb',
                'yAxisID' => 'y',
            ];

            $datasets[] = [
                'label' => 'Rata-rata Harian (Rp '.number_format($avgDailyRp).')',
                'data' => $chartAvgBenchmark,
                'borderColor' => '#f59e0b',
                'backgroundColor' => 'transparent',
                'borderWidth' => 2,
                'borderDash' => [6, 4],
                'tension' => 0,
                'fill' => false,
                'pointRadius' => 0,
                'pointHoverRadius' => 0,
                'yAxisID' => 'y',
            ];
        }

        if ($this->chartMetric === 'trx' || $this->chartMetric === 'both') {
            $datasets[] = [
                'label' => 'Jumlah Transaksi (Trx)',
                'data' => $chartTrx,
                'borderColor' => '#06b6d4',
                'backgroundColor' => $this->chartType === 'line' ? 'rgba(6, 182, 212, 0.12)' : '#06b6d4',
                'borderWidth' => 2,
                'tension' => 0.35,
                'fill' => $this->chartType === 'line' && $this->chartMetric === 'trx',
                'pointRadius' => 3,
                'pointHoverRadius' => 6,
                'pointBackgroundColor' => '#06b6d4',
                'yAxisID' => ($this->chartMetric === 'both') ? 'y1' : 'y',
            ];
        }

        $chartData = [
            'labels' => $chartLabels,
            'datasets' => $datasets,
        ];

        $this->cachedCalculatedData = [
            'summary' => $summary,
            'dailyRecords' => $dailyRecords,
            'chartData' => $chartData,
        ];

        return $this->cachedCalculatedData;
    }

    public function exportCsv()
    {
        $calculated = $this->calculateData();
        $records = $calculated['dailyRecords'];
        $summary = $calculated['summary'];

        $filename = 'analisa_harian_'.date('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($records, $summary) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, ['ANALISA HARIAN RETRIBUSI PARKIR NON-TUNAI SIJUKIR']);
            fputcsv($handle, ['Periode', $summary['periodeLabel']]);
            fputcsv($handle, ['Total Setoran (Rp)', $summary['grandTotalRp']]);
            fputcsv($handle, ['Total Transaksi', $summary['grandTotalTrx']]);
            fputcsv($handle, ['Jumlah Hari Aktif', $summary['activeDaysCount']]);
            fputcsv($handle, ['Rata-rata Setoran Harian (Rp)', $summary['avgDailyRp']]);
            fputcsv($handle, ['Rata-rata Transaksi Harian', $summary['avgDailyTrx']]);
            fputcsv($handle, []);

            fputcsv($handle, [
                'No',
                'Tanggal',
                'Hari',
                'Total Setoran (Rp)',
                'Jumlah Transaksi',
                'Juru Parkir Aktif',
                'Rata-rata per Trx (Rp)',
                'Selisih vs Rata-rata Harian (Rp)',
                'Deviasi vs Rata-rata (%)',
                'Status',
            ]);

            $no = 1;
            foreach ($records as $item) {
                fputcsv($handle, [
                    $no++,
                    $item['tanggal'],
                    $item['hari'],
                    $item['total_rp'],
                    $item['total_trx'],
                    $item['total_jukir'],
                    $item['avg_per_trx'],
                    $item['diff_from_avg'],
                    $item['pct_from_avg'].'%',
                    $item['status_label'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function render()
    {
        $calculated = $this->calculateData();
        $allRecords = collect($calculated['dailyRecords']);
        $records = $allRecords;

        if (! empty($this->search)) {
            $search = strtolower($this->search);
            $records = $records->filter(function ($item) use ($search) {
                return str_contains(strtolower($item['tanggal']), $search) ||
                    str_contains(strtolower($item['hari']), $search) ||
                    str_contains(strtolower($item['label']), $search) ||
                    str_contains(strtolower($item['status_label']), $search);
            });
        }

        if ($this->hideEmptyDays || $this->statusFilter === 'active') {
            $records = $records->filter(function ($item) {
                return $item['is_active'];
            });
        } elseif ($this->statusFilter === 'diatas') {
            $records = $records->filter(function ($item) {
                return $item['status'] === 'diatas';
            });
        } elseif ($this->statusFilter === 'dibawah') {
            $records = $records->filter(function ($item) {
                return $item['status'] === 'dibawah';
            });
        } elseif ($this->statusFilter === 'nihil') {
            $records = $records->filter(function ($item) {
                return ! $item['is_active'];
            });
        }

        if ($this->sortDirection === 'asc') {
            $records = $records->sortBy($this->sortField);
        } else {
            $records = $records->sortByDesc($this->sortField);
        }

        return view('livewire.analisa.analisa-harian', [
            'summary' => $calculated['summary'],
            'dailyRecords' => $records,
            'allRecordsCount' => $allRecords->count(),
            'chartData' => $calculated['chartData'],
            'periode' => $this->periode,
            'chartMetric' => $this->chartMetric,
            'chartType' => $this->chartType,
            'hideEmptyDays' => $this->hideEmptyDays,
            'statusFilter' => $this->statusFilter,
            'referenceDate' => $this->referenceDate,
            'maxAvailableDate' => $this->maxAvailableDate,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'bulan' => $this->bulan,
            'availableYears' => $this->availableYears,
            'availableMonths' => $this->availableMonths,
            'sortField' => $this->sortField,
            'sortDirection' => $this->sortDirection,
        ]);
    }
}
