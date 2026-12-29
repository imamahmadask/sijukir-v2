<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncNonTunaiPeriodSummary implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 600;

    protected int $tahun;

    protected int $bulan;

    protected string $vendor;

    /**
     * Create a new job instance.
     */
    public function __construct(int|string $tahun, int|string $bulan, ?string $vendor = 'BNTBS')
    {
        $this->tahun = (int) $tahun;
        $this->bulan = (int) $bulan;
        $this->vendor = ! empty($vendor) ? $vendor : 'BNTBS';
    }

    public function uniqueId(): string
    {
        return "{$this->vendor}-{$this->tahun}-{$this->bulan}";
    }

    /**
     * Execute the dependent summary updates sequentially in-process.
     */
    public function handle(): void
    {
        (new UpdateSummaryArea($this->tahun, $this->bulan))->handle();
        (new UpdateSummaryMonth($this->tahun, $this->bulan))->handle();
        (new UpdateSummaryDay($this->tahun, $this->bulan))->handle();
        (new UpdatePotensiJukirPerMonth($this->vendor, $this->bulan, $this->tahun, null))->handle();
        (new UpdateSummaryKorlap($this->bulan, $this->tahun))->handle();
        (new UpdateSummaryKategori($this->bulan, $this->tahun))->handle();
        (new UpdateSummaryKorlap2($this->bulan, $this->tahun))->handle();
        (new UpdateSummaryKorlapWeekly($this->bulan, $this->tahun))->handle();
        (new UpdateTarget($this->tahun))->handle();

        Log::info("SyncNonTunaiPeriodSummary selesai untuk {$this->vendor} periode {$this->bulan}/{$this->tahun}.");
    }
}
