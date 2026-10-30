<?php

namespace App\Livewire;

use App\Services\DashboardMetricsService;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Dashboard')]
class DashboardIndex extends Component
{
    #[Url]
    public int|string $tahun = '';

    public int|string $bulan = '';

    public function mount(): void
    {
        if (! $this->tahun) {
            $this->tahun = (int) date('Y');
        }

        if (! $this->bulan) {
            $this->bulan = (int) date('m');
        }
    }

    public function render(DashboardMetricsService $metrics)
    {
        return view('livewire.dashboard-index', [
            'latestUpdate' => $metrics->getLatestUpdate(),
        ]);
    }
}
