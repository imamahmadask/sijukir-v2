<?php

namespace App\Jobs;

use App\Models\SummaryKategori;
use App\Models\SummaryKategori2;
use App\Models\TargetKategori;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class UpdateSummaryKategori implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 300;

    /**
     * Create a new job instance.
     */
    protected $tahun;

    protected $bulan;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = (int) $bulan;
        $this->tahun = (int) $tahun;
    }

    public function uniqueId(): string
    {
        return "{$this->tahun}-{$this->bulan}";
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $tanggal_akhir_bulan = Carbon::createFromDate($this->tahun, $this->bulan, 1)->endOfMonth()->format('Y-m-d');

        // Delete existing monthly summaries to prevent orphan records with stale values
        DB::table('summary_kategori')
            ->where('tahun', $this->tahun)
            ->where('bulan', $this->bulan)
            ->delete();

        DB::table('summary_kategori_2')
            ->where('tahun', $this->tahun)
            ->where('bulan', $this->bulan)
            ->delete();

        $summaries = DB::table('summary_jukir_month as sjm')
            ->join('jukirs as j', 'sjm.jukir_id', '=', 'j.id')
            ->join('lokasis as l', 'j.lokasi_id', '=', 'l.id')
            ->select(
                'l.jenis_lokasi as Kategori',
                'l.kategori as Sub_Kategori',
                DB::raw('
                SUM(sjm.tunai) AS Tunai,
                SUM(sjm.jml_trx) AS Trx,
                SUM(sjm.non_tunai) AS Non_Tunai,
                SUM(sjm.total) AS Total
            ')
            )
            ->where('sjm.bulan', $this->bulan)
            ->where('sjm.tahun', $this->tahun)
            ->groupBy('l.jenis_lokasi', 'l.kategori')
            ->orderBy('l.jenis_lokasi')
            ->orderBy('l.kategori')
            ->get();

        $summaries2 = DB::table('lokasis as l')
            ->join('jukirs as j', 'j.lokasi_id', '=', 'l.id')
            ->select(
                'l.jenis_lokasi as Kategori',
                'l.kategori as Sub_Kategori',
                DB::raw('
                COUNT(DISTINCT l.id) AS jml_titik,
                COUNT(DISTINCT j.id) AS jml_jukir
            ')
            )
            ->whereNotNull('j.tgl_perjanjian')
            ->where('j.tgl_perjanjian', '<=', $tanggal_akhir_bulan)
            ->where(function ($q) use ($tanggal_akhir_bulan) {
                $q->whereNull('j.tgl_nonactive')
                    ->orWhere('j.tgl_nonactive', '>', $tanggal_akhir_bulan);
            })
            ->groupBy('l.jenis_lokasi', 'l.kategori')
            ->orderBy('l.jenis_lokasi')
            ->orderBy('l.kategori')
            ->get();

        foreach ($summaries as $summary) {
            SummaryKategori::updateOrCreate(
                [
                    'tahun' => $this->tahun,
                    'bulan' => $this->bulan,
                    'kategori' => $summary->Kategori,
                    'sub_kategori' => $summary->Sub_Kategori,
                ],
                [
                    'tunai' => $summary->Tunai,
                    'jml_trx' => $summary->Trx,
                    'non_tunai' => $summary->Non_Tunai,
                    'total' => $summary->Non_Tunai + $summary->Tunai,
                ]
            );
        }

        foreach ($summaries2 as $summary) {
            SummaryKategori2::updateOrCreate(
                [
                    'tahun' => $this->tahun,
                    'bulan' => $this->bulan,
                    'kategori' => $summary->Kategori,
                    'sub_kategori' => $summary->Sub_Kategori,
                ],
                [
                    'jml_titik' => $summary->jml_titik,
                    'jml_jukir' => $summary->jml_jukir,
                ]
            );
        }

        $summaryKategori = SummaryKategori::selectRaw('tahun, kategori, sum(total) as total')
            ->where('tahun', $this->tahun)->groupBy('tahun', 'kategori')->get();
        $target = TargetKategori::where('tahun', $this->tahun)->get();

        foreach ($summaryKategori as $summary) {
            $targetRow = $target->where('kategori', $summary->kategori)->first();
            $targetValue = $targetRow ? $targetRow->target : 0;

            $pencapaian = $summary->total;
            $selisih = $pencapaian - $targetValue;
            $persentase = ($targetValue > 0) ? (($pencapaian / $targetValue) * 100) : 0;

            if ($targetRow) {
                $targetRow->update([
                    'target_awal' => $targetRow->target_awal ?: $targetRow->target,
                    'pencapaian' => $pencapaian,
                    'selisih' => $selisih,
                    'persentase' => $persentase,
                ]);
            } else {
                TargetKategori::create([
                    'tahun' => $this->tahun,
                    'kategori' => $summary->kategori,
                    'sub_kategori' => $summary->kategori,
                    'target' => 0,
                    'target_awal' => 0,
                    'pencapaian' => $pencapaian,
                    'selisih' => $selisih,
                    'persentase' => $persentase,
                ]);
            }
        }

        info('Update Summary Kategori Success!');
    }
}
