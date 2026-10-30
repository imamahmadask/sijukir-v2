<?php

namespace App\Livewire\Dashboard;

use App\Services\DashboardMetricsService;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PotensiRetribusi extends Component
{
    #[Locked]
    public int|string $tahun;

    public function placeholder()
    {
        return <<<'HTML'
        <div class="space-y-4 animate-pulse">
            <div class="h-4 w-32 bg-slate-100 dark:bg-slate-800 rounded"></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="h-28 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800"></div>
                <div class="h-28 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800"></div>
                <div class="h-28 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800"></div>
                <div class="h-28 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800"></div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div class="h-44 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800"></div>
                <div class="h-44 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800"></div>
            </div>
        </div>
        HTML;
    }

    public function render(DashboardMetricsService $metrics)
    {
        $dashboard = $metrics->getDashboard((int) $this->tahun);

        return view('livewire.dashboard.potensi-retribusi', [
            'dashboard' => $dashboard,
        ]);
    }
}
