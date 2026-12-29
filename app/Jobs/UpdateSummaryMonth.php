<?php

namespace App\Jobs;

use App\Models\ParkirBerlangganan;
use App\Models\SummaryMonth;
use App\Models\TransaksiTunai;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class UpdateSummaryMonth implements ShouldBeUniqueUntilProcessing, ShouldQueue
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

    public static function computeMonthlyTotal(
        int $tunai,
        int $berlangganan,
        int $nonTunai,
        int $insidentil
    ): int {
        return $tunai + $berlangganan + $nonTunai + $insidentil;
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

        $tunai = (int) TransaksiTunai::whereYear('tgl_transaksi', $this->tahun)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->sum('jumlah_transaksi');

        $berlangganan = (int) ParkirBerlangganan::whereMonth('tgl_dikeluarkan', $this->bulan)
            ->whereYear('tgl_dikeluarkan', $this->tahun)
            ->sum('jumlah');

        $nonTunaiVal = $nontunai ? (int) $nontunai->nontunai : 0;
        $jmlTrx = $nontunai ? (int) $nontunai->jml_trx : 0;
        $maxCreatedAt = ($nontunai && $nontunai->createdAt)
            ? Carbon::parse($nontunai->createdAt)->format('Y-m-d')
            : null;

        $bulanPadded = str_pad((string) $this->bulan, 2, '0', STR_PAD_LEFT);
        $summary = SummaryMonth::where('tahun', $this->tahun)
            ->whereIn('bulan', [$bulanPadded, (string) $this->bulan])
            ->first();

        $insidentil = $summary ? (int) ($summary->insidentil ?? 0) : 0;

        $payload = [
            'tunai' => $tunai,
            'jml_trx' => $jmlTrx,
            'non_tunai' => $nonTunaiVal,
            'berlangganan' => $berlangganan,
            'total' => self::computeMonthlyTotal($tunai, $berlangganan, $nonTunaiVal, $insidentil),
            'max_createdAt' => $maxCreatedAt,
        ];

        if ($summary) {
            $summary->update($payload);
        } else {
            SummaryMonth::create(array_merge([
                'bulan' => $bulanPadded,
                'tahun' => (string) $this->tahun,
            ], $payload));
        }

        info('Update Summary Month Success');

    }
}
