<?php

namespace App\Console\Commands;

use App\Jobs\UpdateSummaryKorlapWeekly;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateSummaryWeeklyData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'summary:weekly {month?} {year?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Summary Korlap Weekly data for a specific month and year';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $month = $this->argument('month') ?? Carbon::now()->month;
        $year = $this->argument('year') ?? Carbon::now()->year;

        $this->info("Updating Weekly Summary for Month: $month, Year: $year...");

        UpdateSummaryKorlapWeekly::dispatch($month, $year);

        $this->info('Job dispatched successfully! Check the logs for progress.');
    }
}
