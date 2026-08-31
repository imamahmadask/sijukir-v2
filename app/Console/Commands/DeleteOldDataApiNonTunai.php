<?php

namespace App\Console\Commands;

use App\Models\ReceiveNotifApi;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeleteOldDataApiNonTunai extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data:delete-notif';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete Old data 10 Days ago from Notif table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenDaysAgo = Carbon::now()->subDays(10)->format('Y-m-d');
        $deteledDataAPI = ReceiveNotifApi::whereDate('tgl_transaksi', '<', $tenDaysAgo)->delete();

        info("Deleted {$deteledDataAPI} records API older than 10 days");
    }
}
