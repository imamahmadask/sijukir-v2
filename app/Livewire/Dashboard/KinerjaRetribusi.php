<?php

namespace App\Livewire\Dashboard;

use App\Services\DashboardMetricsService;
use Livewire\Attributes\Locked;
use Livewire\Component;

class KinerjaRetribusi extends Component
{
    #[Locked]
    public int|string $tahun;

    public function render(DashboardMetricsService $metrics)
    {
        $dashboard = $metrics->getDashboard((int) $this->tahun);
        $target = $metrics->getTargets((int) $this->tahun);
        $persentase = (float) ($target->persentase ?? 0);

        return view('livewire.dashboard.kinerja-retribusi', [
            'dashboard' => $dashboard,
            'targets' => $target,
            'persentase' => $persentase,
        ]);
    }
}
