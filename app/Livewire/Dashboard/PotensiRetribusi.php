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
        <div class="space-y-4 animate-pulse mb-6">
            <div class="h-5 w-32 bg-gray-200 dark:bg-gray-700 rounded"></div>
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                <div class="h-20 bg-white dark:bg-gray-800 rounded-lg shadow-md"></div>
                <div class="h-20 bg-white dark:bg-gray-800 rounded-lg shadow-md"></div>
                <div class="h-20 bg-white dark:bg-gray-800 rounded-lg shadow-md"></div>
                <div class="h-20 bg-white dark:bg-gray-800 rounded-lg shadow-md"></div>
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
