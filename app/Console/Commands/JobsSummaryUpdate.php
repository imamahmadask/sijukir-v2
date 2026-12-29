<?php

namespace App\Console\Commands;

use App\Jobs\UpdatePotensiJukirPerMonth;
use App\Jobs\UpdateSummaryArea;
use App\Jobs\UpdateSummaryDay;
use App\Jobs\UpdateSummaryJukirTitikTahun;
use App\Jobs\UpdateSummaryKorlap;
use App\Jobs\UpdateSummaryLombaKorlap;
use App\Jobs\UpdateSummaryMonth;
use App\Jobs\UpdateTarget;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;

class JobsSummaryUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data:jobs-summary {bulan?} {tahun?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run Jobs for summary data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $bulan = $this->argument('bulan') ?: Carbon::yesterday()->format('m');
        $tahun = $this->argument('tahun') ?: Carbon::yesterday()->format('Y');

        UpdateSummaryArea::dispatch($tahun, $bulan);
        Bus::chain([
            new UpdateSummaryMonth($tahun, $bulan),
            new UpdateTarget($tahun),
        ])->dispatch();
        UpdateSummaryDay::dispatch($tahun, $bulan);
        UpdateSummaryJukirTitikTahun::dispatch($tahun);
        UpdatePotensiJukirPerMonth::dispatch('BNTBS', $bulan, $tahun);
        // UpdateSummaryLombaKorlap::dispatch($tahun, $bulan);
        // UpdateSummaryKorlap::dispatch($bulan, $tahun);
    }
}
