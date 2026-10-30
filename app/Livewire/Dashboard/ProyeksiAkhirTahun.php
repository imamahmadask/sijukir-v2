<?php

namespace App\Livewire\Dashboard;

use App\Services\RevenueProjectionService;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ProyeksiAkhirTahun extends Component
{
    #[Locked]
    public int|string $tahun;

    public function placeholder()
    {
        return <<<'HTML'
        <div class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-400 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-xl shadow-xs animate-pulse">
            <div class="w-4 h-4 bg-slate-200 dark:bg-slate-800 rounded-md"></div>
            <div class="w-24 h-3 bg-slate-200 dark:bg-slate-800 rounded"></div>
        </div>
        HTML;
    }

    public function render(RevenueProjectionService $projectionService)
    {
        $projection = $projectionService->getProjection((int) $this->tahun);

        return view('livewire.dashboard.proyeksi-akhir-tahun', [
            'p' => $projection,
        ]);
    }
}
