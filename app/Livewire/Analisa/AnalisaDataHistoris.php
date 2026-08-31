<?php

namespace App\Livewire\Analisa;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Analisa Data Historis')]
class AnalisaDataHistoris extends Component
{
    public function forceSync()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $currentYear = (int) date('Y');
        $years = range(2022, max(2026, $currentYear));

        $this->syncData(true);

        session()->flash('message', 'Sinkronisasi ulang seluruh data historis berhasil dilakukan!');

        // Fetch fresh data for client-side chart update
        $summaryData = DB::table('summary_jukir_titik_tahun')
            ->whereIn('tahun', $years)
            ->orderBy('tahun')
            ->get();

        $growthData = [];
        $jukirStats = [];
        $titikStats = [];

        foreach ($summaryData as $row) {
            $growthData[] = [
                'tahun' => $row->tahun,
                'jukir_aktif' => $row->jukir_aktif,
                'titik_aktif' => $row->titik_aktif,
            ];
            $jukirStats[] = [
                'tahun' => $row->tahun,
                'reg' => $row->jukir_terdaftar,
                'nonactive' => $row->jukir_non_aktif,
            ];
            $titikStats[] = [
                'tahun' => $row->tahun,
                'baru' => $row->titik_baru,
                'dinonaktifkan' => $row->titik_non_aktif,
            ];
        }

        $targetData = DB::table('target')
            ->whereIn('tahun', $years)
            ->orderBy('tahun')
            ->get()
            ->map(function ($item) {
                $arr = (array) $item;
                $pencapaian = (int) $arr['pencapaian'];
                $sebelum = (int) ($arr['penangguhan_year_before'] ?? 0);
                $setelah = (int) ($arr['penangguhan_year_after'] ?? 0);
                $arr['pencapaian'] = ($pencapaian + $sebelum) - $setelah;
                $targetVal = $arr['target'] ?: 1;
                $arr['persentase'] = round(($arr['pencapaian'] / $targetVal) * 100, 2);

                return $arr;
            })
            ->toArray();

        $this->dispatch('updateHistorisCharts', [
            'growthData' => $growthData,
            'targetData' => $targetData,
            'jukirStats' => $jukirStats,
            'titikStats' => $titikStats,
        ]);
    }

    public function syncData($force = false)
    {
        $currentYear = (int) date('Y');
        $years = range(2022, max(2026, $currentYear));

        foreach ($years as $year) {
            if (! $force && $year != $currentYear) {
                continue;
            }

            $endOfYear = "$year-12-31";

            // Recalculate Potensi
            $calculatedPotensi = DB::table('jukirs')
                ->whereNotNull('tgl_perjanjian')
                ->where('tgl_perjanjian', '<=', $endOfYear)
                ->where(function ($q) use ($endOfYear) {
                    $q->whereNull('tgl_nonactive')
                        ->orWhere('tgl_nonactive', '>', $endOfYear);
                })
                ->selectRaw('SUM(
                    CASE WHEN potensi_bulanan_upl IS NOT NULL AND potensi_bulanan_upl > 0 
                          THEN potensi_bulanan_upl 
                          ELSE potensi_bulanan 
                    END
                ) * 12 as total')
                ->value('total') ?? 0;

            // Fetch target row to update potensi, selisih, and persentase
            $tRow = DB::table('target')->where('tahun', $year)->first();
            if ($tRow) {
                $pencapaian = $tRow->pencapaian;
                $sebelum = $tRow->penangguhan_year_before ?? 0;
                $setelah = $tRow->penangguhan_year_after ?? 0;
                $targetVal = $tRow->target ?: 1;

                $pencapaianAdjusted = ($pencapaian + $sebelum) - $setelah;
                $selisih = $pencapaianAdjusted - $tRow->target;
                $persentase = ($pencapaianAdjusted / $targetVal) * 100;

                DB::table('target')
                    ->where('tahun', $year)
                    ->update([
                        'potensi' => $calculatedPotensi,
                        'selisih' => $selisih,
                        'persentase' => round($persentase, 2),
                    ]);
            } else {
                DB::table('target')->insert([
                    'tahun' => $year,
                    'target' => 0,
                    'pencapaian' => 0,
                    'selisih' => 0,
                    'persentase' => 0,
                    'potensi' => $calculatedPotensi,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Recalculate summary_jukir_titik_tahun values
            $jukirTerdaftar = DB::table('jukirs')
                ->whereNotNull('tgl_perjanjian')
                ->whereYear('tgl_perjanjian', $year)
                ->count();

            $jukirNonAktif = DB::table('jukirs')
                ->whereNotNull('tgl_nonactive')
                ->whereYear('tgl_nonactive', $year)
                ->count();

            $jukirAktif = DB::table('jukirs')
                ->whereNotNull('tgl_perjanjian')
                ->where('tgl_perjanjian', '<=', $endOfYear)
                ->where(function ($q) use ($endOfYear) {
                    $q->whereNull('tgl_nonactive')
                        ->orWhere('tgl_nonactive', '>', $endOfYear);
                })
                ->count();

            $titikBaru = DB::table('lokasis')
                ->whereNotNull('tgl_registrasi')
                ->whereYear('tgl_registrasi', $year)
                ->count();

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
        }
    }

    public function render()
    {
        $currentYear = (int) date('Y');
        $years = range(2022, max(2026, $currentYear));

        $this->syncData(false);

        // Fetch data from summary_jukir_titik_tahun
        $summaryData = DB::table('summary_jukir_titik_tahun')
            ->whereIn('tahun', $years)
            ->orderBy('tahun')
            ->get();

        $growthData = [];
        $jukirStats = [];
        $titikStats = [];

        foreach ($summaryData as $row) {
            $growthData[] = [
                'tahun' => $row->tahun,
                'jukir_aktif' => $row->jukir_aktif,
                'titik_aktif' => $row->titik_aktif,
            ];
            $jukirStats[] = [
                'tahun' => $row->tahun,
                'reg' => $row->jukir_terdaftar,
                'nonactive' => $row->jukir_non_aktif,
            ];
            $titikStats[] = [
                'tahun' => $row->tahun,
                'baru' => $row->titik_baru,
                'dinonaktifkan' => $row->titik_non_aktif,
            ];
        }

        // 2. Data Target, Pencapaian, Potensi dari tabel target
        $targetData = DB::table('target')
            ->whereIn('tahun', $years)
            ->orderBy('tahun')
            ->get()
            ->map(function ($item) {
                $arr = (array) $item;
                $pencapaian = (int) $arr['pencapaian'];
                $sebelum = (int) ($arr['penangguhan_year_before'] ?? 0);
                $setelah = (int) ($arr['penangguhan_year_after'] ?? 0);

                // Rumus: pencapaian = (pencapaian + ditangguhkan_sebelum) - ditangguhkan_setelah
                $arr['pencapaian'] = ($pencapaian + $sebelum) - $setelah;
                $targetVal = $arr['target'] ?: 1;
                $arr['persentase'] = round(($arr['pencapaian'] / $targetVal) * 100, 2);

                return $arr;
            })
            ->toArray();

        return view('livewire.analisa.analisa-data-historis', compact(
            'growthData',
            'targetData',
            'jukirStats',
            'titikStats'
        ));
    }
}
