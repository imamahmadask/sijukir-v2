<?php

namespace App\Livewire\Dashboard;

use App\Services\DashboardMetricsService;
use Livewire\Attributes\Locked;
use Livewire\Component;

class StripOperasional extends Component
{
    #[Locked]
    public int|string $tahun;

    public function placeholder()
    {
        return <<<'HTML'
        <div class="p-4 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs animate-pulse">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="h-12 bg-slate-100 dark:bg-slate-800 rounded-xl"></div>
                <div class="h-12 bg-slate-100 dark:bg-slate-800 rounded-xl"></div>
                <div class="h-12 bg-slate-100 dark:bg-slate-800 rounded-xl"></div>
                <div class="h-12 bg-slate-100 dark:bg-slate-800 rounded-xl"></div>
            </div>
        </div>
        HTML;
    }

    public function render(DashboardMetricsService $metrics)
    {
        $dashboard = $metrics->getDashboard((int) $this->tahun);

        return view('livewire.dashboard.strip-operasional', [
            'dashboard' => $dashboard,
        ]);
    }
}
