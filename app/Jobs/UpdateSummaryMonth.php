<?php

namespace App\Jobs;

use App\Models\ParkirBerlangganan;
use App\Models\SummaryMonth;
use App\Models\TransaksiTunai;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class UpdateSummaryMonth implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 1800;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $tahun;

    protected $bulan;

    public function __construct($tahun, $bulan)
    {
        $this->tahun = $tahun;
        $this->bulan = $bulan;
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
        $nontunai = DB::table('trans_non_tunai')->selectRaw('bulan, tahun,
                    sum(total_nilai) as nontunai, count(total_nilai) as jml_trx, max(tgl_transaksi) as createdAt')
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('status', 'SUCCEED')
            ->groupBy('bulan', 'tahun')
            ->orderBy('createdAt', 'ASC')->first();

        $tunai = TransaksiTunai::whereYear('tgl_transaksi', $this->tahun)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->sum('jumlah_transaksi');

        $berlangganan = ParkirBerlangganan::whereMonth('tgl_dikeluarkan', $this->bulan)
            ->whereYear('tgl_dikeluarkan', $this->tahun)
            ->sum('jumlah');

        SummaryMonth::updateOrCreate(
            ['bulan' => $this->bulan, 'tahun' => $this->tahun],
            [
                'tunai' => $tunai,
                'jml_trx' => $nontunai->jml_trx,
                'non_tunai' => $nontunai->nontunai,
                'berlangganan' => $berlangganan,
                'total' => $tunai + $berlangganan + $nontunai->nontunai,
                'max_createdAt' => $nontunai->createdAt,
            ]
        );

        info('Update Summary Month Success');

    }
}
