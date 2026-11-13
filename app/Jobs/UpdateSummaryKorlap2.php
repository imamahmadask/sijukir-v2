<?php

namespace App\Jobs;

use App\Models\Korlap;
use App\Models\SummaryKorlap2;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class UpdateSummaryKorlap2 implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 1800;

    /**
     * Create a new job instance.
     */
    protected $tahun;

    protected $bulan;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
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
        $i = $this->bulan;
        $korlaps = Korlap::select(
            'korlaps.id as id',
            'korlaps.nama as Korlap',
            'areas.Kecamatan as Kecamatan',
            DB::raw("COUNT(DISTINCT CASE WHEN summary_jukir_month.ket_jukir = 'Active' THEN jukirs.id END) as jumlah_jukir"),
            DB::raw("SUM(CASE WHEN summary_jukir_month.ket_jukir = 'Active' THEN (CASE WHEN uji_petik > 0 THEN uji_petik ELSE potensi_harian END) ELSE 0 END) as total_potensi_harian"),
            DB::raw("SUM(CASE WHEN summary_jukir_month.ket_jukir = 'Active' THEN (CASE WHEN potensi_bulanan_upl > 0 THEN potensi_bulanan_upl ELSE potensi_bulanan END) ELSE 0 END) as total_potensi_bulanan"),
            DB::raw('SUM(COALESCE(summary_jukir_month.non_tunai, 0)) as total_pencapaian'),
            DB::raw('SUM(COALESCE(summary_jukir_month.kompensasi, 0)) as total_kompensasi')
        )
            ->join('lokasis', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->join('areas', 'lokasis.area_id', '=', 'areas.id')
            ->join('jukirs', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->leftJoin('summary_jukir_month', function ($join) use ($i) {
                $join->on('summary_jukir_month.jukir_id', '=', 'jukirs.id')
                    ->where('summary_jukir_month.bulan', $i)
                    ->where('summary_jukir_month.tahun', $this->tahun);
            })
            ->where('jukirs.status', 'Non-Tunai')
            ->groupBy('korlaps.id', 'korlaps.nama', 'areas.Kecamatan')
            ->get();

        foreach ($korlaps as $korlap) {
            $potensi = $korlap->total_potensi_bulanan;
            $pencapaian = $korlap->total_pencapaian;
            $kompensasi = $korlap->total_kompensasi;
            $ach = $potensi > 0 ? (($pencapaian + $kompensasi) / $potensi) * 100 : 0;

            SummaryKorlap2::updateOrCreate(
                [
                    'korlap_id' => $korlap->id,
                    'tahun' => $this->tahun,
                    'bulan' => $i,
                ],
                [
                    'jml_jukir' => $korlap->jumlah_jukir,
                    'potensi_harian' => $korlap->total_potensi_harian,
                    'potensi_bulanan' => $korlap->total_potensi_bulanan,
                    'kompensasi' => $kompensasi,
                    'pencapaian' => $pencapaian,
                    'ach' => $ach,
                ]
            );
        }
    }
}
