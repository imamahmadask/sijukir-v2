<?php

namespace App\Console\Commands;

use App\Jobs\UpdateSummaryJukir;
use App\Models\Jukir;
use Illuminate\Console\Command;

class JobsSummaryJukirMonth extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data:jobs-summary-jukir-month {jukir_id?} {bulan?} {tahun?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Running jobs summary jukir month';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $jukir_id = $this->argument('jukir_id');
        $bulan = $this->argument('bulan');
        $tahun = $this->argument('tahun');

        // Only dispatch job if all arguments are provided
        if (! empty($jukir_id) && ! empty($bulan) && ! empty($tahun)) {
            $jukir = Jukir::with('merchant')->find($jukir_id);
            if (! $jukir || ! $jukir->merchant || $jukir->merchant->vendor !== 'BNTBS') {
                $this->warn("Jukir ID {$jukir_id} dilewati karena bukan merchant BNTBS.");

                return;
            }
            UpdateSummaryJukir::dispatch($jukir_id, $bulan, $tahun);
            $this->info("Jobs summary jukir ID {$jukir_id} berhasil didispatch.");
        } else {
            $this->error('All arguments (jukir_id, bulan, tahun) must be provided');
        }
    }
}
