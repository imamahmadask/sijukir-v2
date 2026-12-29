<?php

namespace App\Jobs;

use App\Models\SummaryDay;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class UpdateSummaryDay implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 300;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $tahun;

    protected $bulan;

    public function __construct($tahun, $bulan)
    {
        $this->tahun = (int) $tahun;
        $this->bulan = (int) $bulan;
    }

    public function uniqueId(): string
    {
        return "{$this->tahun}-{$this->bulan}";
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $transactions = DB::table('trans_non_tunai')
            ->selectRaw('DATE(tgl_transaksi) as Tanggal, count(total_nilai) as Jumlah_Transaksi, sum(total_nilai) as Total_Nilai, COUNT(DISTINCT(merchant_name)) as Jumlah_Jukir')
            ->where('tahun', $this->tahun)
            ->where('bulan', $this->bulan)
            ->where('status', 'SUCCEED')
            ->groupBy('Tanggal')
            ->get();

        foreach ($transactions as $transaction) {
            $summary = SummaryDay::firstOrCreate([
                'tanggal' => $transaction->Tanggal,
            ]);

            $summary->jml_transaksi = $transaction->Jumlah_Transaksi;
            $summary->jml_jukir = $transaction->Jumlah_Jukir;
            $summary->total = $transaction->Total_Nilai;
            $summary->average_trx = $summary->jml_transaksi > 0 ? ($summary->total / $summary->jml_transaksi) : 0;

            $summary->save();
        }

        info('Update Summary Day Success');
    }
}
