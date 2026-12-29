<?php

namespace App\Jobs;

use App\Models\SummaryMonth;
use App\Models\Target;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateTarget implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 300;

    /**
     * Create a new job instance.
     */
    protected $tahun;

    public function __construct($tahun)
    {
        $this->tahun = (int) $tahun;
    }

    public function uniqueId(): string
    {
        return (string) $this->tahun;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $pencapaian = SummaryMonth::where('tahun', $this->tahun)->sum('total');

        $target = Target::where('tahun', $this->tahun)->first();

        if ($target) {
            $sebelum = $target->penangguhan_year_before ?? 0;
            $setelah = $target->penangguhan_year_after ?? 0;
            $targetVal = $target->target ?: 1;

            $pencapaianAdjusted = ($pencapaian + $sebelum) - $setelah;
            $selisih = $pencapaianAdjusted - $target->target;
            $persentase = ($pencapaianAdjusted / $targetVal) * 100;

            $target->update([
                'target_awal' => $target->target_awal ?: $target->target,
                'pencapaian' => $pencapaian,
                'selisih' => $selisih,
                'persentase' => round($persentase, 2),
            ]);
        }
    }
}
