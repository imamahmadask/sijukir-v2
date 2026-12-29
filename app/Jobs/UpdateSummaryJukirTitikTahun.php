<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class UpdateSummaryJukirTitikTahun implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 300;

    protected $tahun;

    /**
     * Create a new job instance.
     *
     * @param  int|string|null  $tahun
     */
    public function __construct($tahun = null)
    {
        $this->tahun = $tahun ? (int) $tahun : (int) date('Y');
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
        $year = $this->tahun;
        $endOfYear = "{$year}-12-31";

        // 1. Jukir terdaftar di tahun ini
        $jukirTerdaftar = DB::table('jukirs')
            ->whereNotNull('tgl_perjanjian')
            ->whereYear('tgl_perjanjian', $year)
            ->count();

        // 2. Jukir yang dinonaktifkan di tahun ini
        $jukirNonAktif = DB::table('jukirs')
            ->whereNotNull('tgl_nonactive')
            ->whereYear('tgl_nonactive', $year)
            ->count();

        // 3. Jukir aktif di tahun ini (diselaraskan dengan kriteria lokasi valid di SummaryArea)
        $jukirAktif = DB::table('jukirs')
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->whereNotNull('jukirs.tgl_perjanjian')
            ->where('jukirs.tgl_perjanjian', '<=', $endOfYear)
            ->where(function ($q) use ($endOfYear) {
                $q->whereNull('jukirs.tgl_nonactive')
                    ->orWhere('jukirs.tgl_nonactive', '>', $endOfYear);
            })
            ->distinct('jukirs.id')
            ->count('jukirs.id');

        // 4. Titik/lokasi baru di tahun ini
        $titikBaru = DB::table('lokasis')
            ->whereNotNull('tgl_registrasi')
            ->whereYear('tgl_registrasi', $year)
            ->count();

        // 5. Titik/lokasi aktif di tahun ini (memiliki minimal 1 jukir aktif)
        $titikAktif = DB::table('lokasis')
            ->whereExists(function ($q) use ($endOfYear) {
                $q->select(DB::raw(1))
                    ->from('jukirs')
                    ->whereColumn('jukirs.lokasi_id', 'lokasis.id')
                    ->whereNotNull('jukirs.tgl_perjanjian')
                    ->where('jukirs.tgl_perjanjian', '<=', $endOfYear)
                    ->where(function ($sq) use ($endOfYear) {
                        $sq->whereNull('jukirs.tgl_nonactive')
                            ->orWhere('jukirs.tgl_nonactive', '>', $endOfYear);
                    });
            })
            ->count();

        // 6. Titik non-aktif (semua jukir di lokasi ini dinonaktifkan pada tahun ini)
        $titikNonRaw = DB::select("
            SELECT COUNT(*) as jumlah
            FROM (
                SELECT l.id, MAX(j.tgl_nonactive) as max_nonactive
                FROM lokasis l
                INNER JOIN jukirs j ON j.lokasi_id = l.id
                WHERE NOT EXISTS (
                    SELECT 1 FROM jukirs j2 
                    WHERE j2.lokasi_id = l.id 
                    AND j2.ket_jukir != 'Non Active'
                )
                AND j.tgl_nonactive IS NOT NULL
                GROUP BY l.id
            ) as deactivated_lokasi
            WHERE YEAR(max_nonactive) = ?
        ", [$year]);

        $titikNonAktif = $titikNonRaw[0]->jumlah ?? 0;

        DB::table('summary_jukir_titik_tahun')->updateOrInsert(
            ['tahun' => $year],
            [
                'jukir_terdaftar' => $jukirTerdaftar,
                'jukir_aktif' => $jukirAktif,
                'jukir_non_aktif' => $jukirNonAktif,
                'titik_baru' => $titikBaru,
                'titik_aktif' => $titikAktif,
                'titik_non_aktif' => $titikNonAktif,
                'updated_at' => now(),
            ]
        );

        info("Update Summary Jukir Titik Tahun {$year} Success: Jukir Aktif={$jukirAktif}, Titik Aktif={$titikAktif}");
    }
}
