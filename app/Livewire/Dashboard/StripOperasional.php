<?php

namespace App\Livewire\Dashboard;

use App\Models\Pengaduan;
use App\Services\DashboardMetricsService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Component;

class StripOperasional extends Component
{
    #[Locked]
    public int|string $tahun;

    public function placeholder()
    {
        return <<<'HTML'
        <div class="space-y-3 animate-pulse mb-6">
            <div class="h-5 w-24 bg-gray-200 dark:bg-gray-700 rounded"></div>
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
        $unreadPengaduan = (Auth::check() && Auth::user()->role === 'admin')
            ? Pengaduan::unread()->count()
            : 0;

        return view('livewire.dashboard.strip-operasional', [
            'dashboard' => $dashboard,
            'unreadPengaduan' => $unreadPengaduan,
        ]);
    }
}
