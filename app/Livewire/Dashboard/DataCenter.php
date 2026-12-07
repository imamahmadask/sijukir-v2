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
