<?php

namespace App\Livewire\Dashboard;

use App\Services\AnomalyDetectionService;
use Livewire\Attributes\Locked;
use Livewire\Component;

class RingkasanAnomali extends Component
{
    #[Locked]
    public int|string $tahun;

    public function placeholder()
    {
        return <<<'HTML'
        <div class="p-4 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs animate-pulse">
            <div class="h-4 w-40 bg-slate-100 dark:bg-slate-800 rounded mb-3"></div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="h-16 bg-slate-100 dark:bg-slate-800 rounded-xl"></div>
                <div class="h-16 bg-slate-100 dark:bg-slate-800 rounded-xl"></div>
                <div class="h-16 bg-slate-100 dark:bg-slate-800 rounded-xl"></div>
            </div>
        </div>
        HTML;
    }

    public function render(AnomalyDetectionService $service)
    {
        $currentYear = (int) date('Y');
        $isCurrent = ((int) $this->tahun === $currentYear);
        $data = $isCurrent ? $service->getAnomalies() : [
            'total_anomalies' => 0,
            'counts' => [
                AnomalyDetectionService::RULE_STOP_PAYING => 0,
                AnomalyDetectionService::RULE_CHRONIC => 0,
                AnomalyDetectionService::RULE_DROP_50 => 0,
            ],
            'items' => [],
            'ref_date' => now()->toDateString(),
        ];

        return view('livewire.dashboard.ringkasan-anomali', [
            'data' => $data,
            'isCurrent' => $isCurrent,
        ]);
    }
}
