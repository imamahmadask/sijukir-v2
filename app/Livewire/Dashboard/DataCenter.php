<?php

namespace App\Livewire\Dashboard;

use App\Exports\PerolehanPerBulanExport;
use App\Services\DashboardMetricsService;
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
        <div class="p-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs animate-pulse">
            <div class="flex items-center justify-between mb-6">
                <div class="h-5 w-48 bg-slate-100 dark:bg-slate-800 rounded"></div>
                <div class="h-8 w-64 bg-slate-100 dark:bg-slate-800 rounded-xl"></div>
            </div>
            <div class="space-y-3">
                <div class="h-10 bg-slate-50 dark:bg-slate-800/60 rounded-xl"></div>
                <div class="h-10 bg-slate-50 dark:bg-slate-800/60 rounded-xl"></div>
                <div class="h-10 bg-slate-50 dark:bg-slate-800/60 rounded-xl"></div>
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

        return view('livewire.dashboard.data-center', [
            'target' => $target,
            'kategoriData' => $metrics->getKategoriData($tahunInt, $bulanInt),
            'kategoriTKPData' => $metrics->getKategoriTKPData($tahunInt, $bulanInt),
            'topJukirs' => $metrics->getTopJukirs($tahunInt, $this->limitTopJukir),
            'byArea' => $metrics->getByArea($tahunInt),
            'byBulan' => $metrics->getByBulan($tahunInt),
            'byTriwulan' => $metrics->getByTriwulan($tahunInt),
            'kategoriByMonth' => $metrics->getKategoriByMonth($tahunInt),
            'kategoriByMonthTKP' => $metrics->getKategoriByMonthTKP($tahunInt),
        ]);
    }
}
