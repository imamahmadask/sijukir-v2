<?php

namespace App\Livewire\Dashboard;

use App\Exports\PerolehanPerBulanExport;
use App\Models\SummaryMonth;
use App\Services\DashboardMetricsService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DataCenter extends Component
{
    #[Locked]
    public int|string $tahun;

    #[Locked]
    public int|string $bulan = '';

    public int $limitTopJukir = 5;

    public function setLimitTopJukir(int $limit): void
    {
        $this->limitTopJukir = in_array($limit, [5, 10, 20], true) ? $limit : 5;
    }

    public function placeholder()
    {
        return <<<'HTML'
        <div class="space-y-4 animate-pulse mt-4 mb-8">
            <div class="h-6 w-48 bg-gray-200 dark:bg-gray-700 rounded"></div>
            <div class="w-full rounded-lg shadow-md bg-white dark:bg-gray-800 p-4 space-y-3">
                <div class="h-10 bg-gray-100 dark:bg-gray-700 rounded"></div>
                <div class="h-10 bg-gray-100 dark:bg-gray-700 rounded"></div>
                <div class="h-10 bg-gray-100 dark:bg-gray-700 rounded"></div>
            </div>
        </div>
        HTML;
    }

    public function exportBulan(): BinaryFileResponse
    {
        return Excel::download(new PerolehanPerBulanExport($this->tahun, $this->tahun), 'Perolehan_perbulan.xlsx');
    }

    public function render(DashboardMetricsService $metrics)
    {
        $tahunInt = (int) $this->tahun;
        $bulanInt = (int) ($this->bulan ?: date('m'));

        $target = (float) ($metrics->getTargets($tahunInt)->target ?? 0);
        $byBulan = $metrics->getByBulan($tahunInt);
        $byTriwulan = $metrics->getByTriwulan($tahunInt);
        $kategoriByMonth = $metrics->getKategoriByMonth($tahunInt);
        $kategoriByMonthTKP = $metrics->getKategoriByMonthTKP($tahunInt);

        $prevYearDecTotal = SummaryMonth::where('tahun', $tahunInt - 1)
            ->where('bulan', 12)
            ->value('total');
        $totalsByMonth = $byBulan->mapWithKeys(fn ($row): array => [(int) $row->bulan => (float) $row->total]);

        $bulanGrowth = [];
        foreach ($byBulan as $row) {
            $monthNum = (int) $row->bulan;
            $prevTotal = $monthNum === 1
                ? ($prevYearDecTotal !== null ? (float) $prevYearDecTotal : null)
                : ($totalsByMonth->has($monthNum - 1) ? (float) $totalsByMonth->get($monthNum - 1) : null);

            $prevLabel = $monthNum === 1
                ? 'Des '.($tahunInt - 1)
                : date('M', mktime(0, 0, 0, $monthNum - 1, 1)).' '.$tahunInt;

            $bulanGrowth[$monthNum] = $this->calculateGrowth((float) $row->total, $prevTotal, $prevLabel);
        }

        $prevYearQ4Rows = SummaryMonth::where('tahun', $tahunInt - 1)
            ->whereIn('bulan', [10, 11, 12])
            ->get();
        $quarterLabels = [
            0 => 'TW I '.$tahunInt,
            1 => 'TW II '.$tahunInt,
            2 => 'TW III '.$tahunInt,
            3 => 'TW IV '.$tahunInt,
        ];
        $quarterMonths = [
            0 => [1, 2, 3],
            1 => [4, 5, 6],
            2 => [7, 8, 9],
            3 => [10, 11, 12],
        ];
        $triwulanGrowth = [];
        foreach ($byTriwulan as $idx => $tw) {
            $hasCurrentMonths = $byBulan->whereIn('bulan', $quarterMonths[$idx])->isNotEmpty();

            if ($idx === 0) {
                $prevTotal = $prevYearQ4Rows->isNotEmpty() ? (float) $prevYearQ4Rows->sum('total') : null;
                $prevLabel = 'TW IV '.($tahunInt - 1);
            } else {
                $hasPrevMonths = $byBulan->whereIn('bulan', $quarterMonths[$idx - 1])->isNotEmpty();
                $prevTotal = $hasPrevMonths ? (float) $byTriwulan[$idx - 1]->total : null;
                $prevLabel = $quarterLabels[$idx - 1];
            }

            $triwulanGrowth[$idx] = $this->calculateGrowth(
                (float) $tw->total,
                $hasCurrentMonths ? $prevTotal : null,
                $prevLabel,
            );
        }

        $prevYearDecKategori = DB::table('summary_kategori')
            ->select('kategori', DB::raw('SUM(total) as total'))
            ->where('tahun', $tahunInt - 1)
            ->where('bulan', 12)
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $prevYearDecTkpSub = DB::table('summary_kategori')
            ->select(
                DB::raw("CASE WHEN sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END as sub_kategori"),
                DB::raw('SUM(total) as total')
            )
            ->where('tahun', $tahunInt - 1)
            ->where('bulan', 12)
            ->where('kategori', 'TKP')
            ->groupBy(DB::raw("CASE WHEN sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END"))
            ->pluck('total', 'sub_kategori');

        $kategoriTotalsByMonth = [];
        $kategoriSubtotalsByMonth = [];
        foreach ($kategoriByMonth as $row) {
            $m = (int) $row->bulan;
            $kategoriTotalsByMonth[$m][$row->kategori] = (float) $row->total;
            $kategoriSubtotalsByMonth[$m] = ($kategoriSubtotalsByMonth[$m] ?? 0.0) + (float) $row->total;
        }

        $tkpSubTotalsByMonth = [];
        foreach ($kategoriByMonthTKP as $sub) {
            $m = (int) $sub->bulan;
            $tkpSubTotalsByMonth[$m][$sub->sub_kategori] = (float) $sub->total;
        }

        $kategoriMonthGrowth = [];
        $kategoriMonthSubtotalGrowth = [];
        $kategoriTkpSubGrowth = [];
        $prevYearDecSubtotal = $prevYearDecKategori->isNotEmpty() ? (float) $prevYearDecKategori->sum() : null;

        foreach ($kategoriTotalsByMonth as $m => $katMap) {
            $prevLabel = $m === 1
                ? 'Des '.($tahunInt - 1)
                : date('M', mktime(0, 0, 0, $m - 1, 1)).' '.$tahunInt;

            $prevSubtotal = $m === 1
                ? $prevYearDecSubtotal
                : ($kategoriSubtotalsByMonth[$m - 1] ?? null);
            $kategoriMonthSubtotalGrowth[$m] = $this->calculateGrowth($kategoriSubtotalsByMonth[$m], $prevSubtotal, $prevLabel);

            foreach ($katMap as $kat => $total) {
                $prevTotal = $m === 1
                    ? ($prevYearDecKategori->has($kat) ? (float) $prevYearDecKategori->get($kat) : null)
                    : ($kategoriTotalsByMonth[$m - 1][$kat] ?? null);
                $kategoriMonthGrowth[$m][$kat] = $this->calculateGrowth($total, $prevTotal, $prevLabel);
            }
        }

        foreach ($tkpSubTotalsByMonth as $m => $subMap) {
            $prevLabel = $m === 1
                ? 'Des '.($tahunInt - 1)
                : date('M', mktime(0, 0, 0, $m - 1, 1)).' '.$tahunInt;

            foreach ($subMap as $subKat => $total) {
                $prevTotal = $m === 1
                    ? ($prevYearDecTkpSub->has($subKat) ? (float) $prevYearDecTkpSub->get($subKat) : null)
                    : ($tkpSubTotalsByMonth[$m - 1][$subKat] ?? null);
                $kategoriTkpSubGrowth[$m][$subKat] = $this->calculateGrowth($total, $prevTotal, $prevLabel);
            }
        }

        return view('livewire.dashboard.data-center', [
            'target' => $target,
            'kategoriData' => $metrics->getKategoriData($tahunInt, $bulanInt),
            'kategoriTKPData' => $metrics->getKategoriTKPData($tahunInt, $bulanInt),
            'topJukirs' => $metrics->getTopJukirs($tahunInt, $this->limitTopJukir),
            'byArea' => $metrics->getByArea($tahunInt),
            'byBulan' => $byBulan,
            'bulanGrowth' => $bulanGrowth,
            'byTriwulan' => $byTriwulan,
            'triwulanGrowth' => $triwulanGrowth,
            'kategoriByMonth' => $kategoriByMonth,
            'kategoriByMonthTKP' => $kategoriByMonthTKP,
            'kategoriMonthGrowth' => $kategoriMonthGrowth,
            'kategoriMonthSubtotalGrowth' => $kategoriMonthSubtotalGrowth,
            'kategoriTkpSubGrowth' => $kategoriTkpSubGrowth,
        ]);
    }

    /**
     * @return array{prev_total: float|null, prev_label: string, pct: float|null}
     */
    private function calculateGrowth(float $currentTotal, ?float $prevTotal, string $prevLabel): array
    {
        return [
            'prev_total' => $prevTotal,
            'prev_label' => $prevLabel,
            'pct' => ($prevTotal !== null && $prevTotal > 0)
                ? (($currentTotal - $prevTotal) / $prevTotal) * 100
                : null,
        ];
    }
}
