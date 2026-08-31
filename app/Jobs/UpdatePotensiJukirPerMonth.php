<?php

namespace App\Jobs;

use App\Models\Jukir;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdatePotensiJukirPerMonth implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $tries = 25;

    public $timeout = 300;

    protected $vendor;

    protected $tahun;

    protected $bulan;

    protected $jukir_id;

    public function __construct($vendor, $bulan, $tahun)
    {
        $this->vendor = $vendor;
        $this->tahun = $tahun;
        $this->bulan = $bulan;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $jukirs = Jukir::selectRaw('id')
            ->withWhereHas('merchant', function ($query) {
                $query->where('vendor', $this->vendor);
            })
            ->cursor();

        foreach ($jukirs as $jukir) {
            UpdateSummaryJukir::dispatch($jukir->id, $this->bulan, $this->tahun);
        }

        info('Update Summary Jukir Per month Success');
    }
}
