<?php

namespace App\Jobs;

use App\Models\Korlap;
use App\Models\SummaryKorlap2;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class UpdateSummaryKorlap2 implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 300;

    protected int $tahun;

    protected int $bulan;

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
        $bulan = $this->bulan;
        $periodYm = sprintf('%04d-%02d', $this->tahun, $bulan);

        $korlaps = Korlap::select(
            'korlaps.id as id',
            'korlaps.nama as Korlap',
            'areas.Kecamatan as Kecamatan',
            DB::raw("COUNT(DISTINCT CASE WHEN summary_jukir_month.ket_jukir = 'Active' THEN jukirs.id END) as jumlah_jukir"),
            DB::raw("SUM(CASE WHEN summary_jukir_month.ket_jukir = 'Active' THEN COALESCE(summary_jukir_month.potensi, 0) ELSE 0 END) as total_potensi_bulanan"),
            DB::raw('SUM(COALESCE(summary_jukir_month.non_tunai, 0)) as total_pencapaian'),
            DB::raw('SUM(COALESCE(summary_jukir_month.kompensasi, 0)) as total_kompensasi')
        )
            ->selectRaw(
                "SUM(CASE WHEN summary_jukir_month.ket_jukir = 'Active' THEN (CASE WHEN jukirs.uji_petik > 0 AND jukirs.tgl_pkh_upl IS NOT NULL AND DATE_FORMAT(jukirs.tgl_pkh_upl, '%Y-%m') <= ? THEN jukirs.uji_petik ELSE jukirs.potensi_harian END) ELSE 0 END) as total_potensi_harian",
                [$periodYm]
            )
            ->join('lokasis', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->join('areas', 'lokasis.area_id', '=', 'areas.id')
            ->join('jukirs', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->leftJoin('summary_jukir_month', function ($join) use ($bulan) {
                $join->on('summary_jukir_month.jukir_id', '=', 'jukirs.id')
                    ->where('summary_jukir_month.bulan', $bulan)
                    ->where('summary_jukir_month.tahun', $this->tahun);
            })
            ->where('jukirs.status', 'Non-Tunai')
            ->groupBy('korlaps.id', 'korlaps.nama', 'areas.Kecamatan')
            ->get();

        $isHistoricalMonth = Carbon::createFromDate($this->tahun, $bulan, 1)->format('Y-m') < Carbon::now()->format('Y-m');
        $existingKorlap2 = SummaryKorlap2::where('tahun', $this->tahun)
            ->where('bulan', $bulan)
            ->get()
            ->keyBy('korlap_id');

        foreach ($korlaps as $korlap) {
            $potensi = (int) $korlap->total_potensi_bulanan;
            $pencapaian = (int) $korlap->total_pencapaian;
            $kompensasi = (int) $korlap->total_kompensasi;

            if ($isHistoricalMonth && isset($existingKorlap2[$korlap->id])) {
                $existing = $existingKorlap2[$korlap->id];
                $lockedPotensi = (int) $existing->potensi_bulanan;
                $ach = $lockedPotensi > 0 ? (($pencapaian + $kompensasi) / $lockedPotensi) * 100 : 0;

                if (
                    (int) $existing->pencapaian !== $pencapaian ||
                    (int) $existing->kompensasi !== $kompensasi
                ) {
                    $existing->update([
                        'kompensasi' => $kompensasi,
                        'pencapaian' => $pencapaian,
                        'ach' => $ach,
                    ]);
                }

                continue;
            }

            $ach = $potensi > 0 ? (($pencapaian + $kompensasi) / $potensi) * 100 : 0;

            SummaryKorlap2::updateOrCreate(
                [
                    'korlap_id' => $korlap->id,
                    'tahun' => $this->tahun,
                    'bulan' => $bulan,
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
