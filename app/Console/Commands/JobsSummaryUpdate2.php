<?php

namespace App\Console\Commands;

use App\Jobs\UpdateSummaryKategori as JobsUpdateSummaryKategori;
use App\Jobs\UpdateSummaryKorlap as JobsUpdateSummaryKorlap;
use App\Jobs\UpdateSummaryKorlap2 as JobsUpdateSummaryKorlap2;
use App\Jobs\UpdateSummaryKorlapWeekly as JobsUpdateSummaryKorlapWeekly;
use Carbon\Carbon;
use Illuminate\Console\Command;

class JobsSummaryUpdate2 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data:jobs-summary-2 {bulan?} {tahun?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run Jobs for summary data 2';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $bulan = $this->argument('bulan') ?: Carbon::yesterday()->format('m');
        $tahun = $this->argument('tahun') ?: Carbon::yesterday()->format('Y');

        JobsUpdateSummaryKorlap::dispatch($bulan, $tahun);
        JobsUpdateSummaryKategori::dispatch($bulan, $tahun);
        JobsUpdateSummaryKorlap2::dispatch($bulan, $tahun);
        JobsUpdateSummaryKorlapWeekly::dispatch($bulan, $tahun);
    }
}
