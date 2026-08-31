<?php

namespace App\Console\Commands;

use App\Models\SummaryKorlap;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AutoLockSummary extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'summary:auto-lock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Otomatis mengunci laporan rekapitulasi bulan lalu agar tidak terupdate otomatis.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $lastMonth = Carbon::now()->subMonth();
        $bulan = $lastMonth->format('n');
        $tahun = $lastMonth->format('Y');

        $updatedCount = SummaryKorlap::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('is_locked', false)
            ->update(['is_locked' => true]);

        $this->info("Berhasil mengunci {$updatedCount} laporan Korlap untuk periode {$bulan}/{$tahun}.");
    }
}
