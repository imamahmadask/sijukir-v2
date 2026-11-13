<?php

namespace App\Livewire\Analisa;

use App\Jobs\UpdateSummaryJukirTitikTahun;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Analisa Data Historis & Capaian')]
class AnalisaDataHistoris extends Component
{
    public const START_YEAR_HIST = 2022;

    public const START_YEAR_MOM = 2024;

    public const NAMA_BULAN = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    public const JENIS = [
        'total' => 'Total Pendapatan',
        'tunai' => 'Tunai',
        'non_tunai' => 'Non Tunai (QRIS)',
        'berlangganan' => 'Berlangganan',
        'insidentil' => 'Insidentil',
    ];

    /** Komponen pendapatan yang dianalisa pada Tab Capaian */
    public string $jenis = 'total';

    public function mount(): void
    {
        // Sinkronisasi otomatis tahun berjalan maksimal 1x setiap 30 menit agar halaman cepat dibuka
        $this->syncData(false);
    }

    public function updatedJenis(): void
    {
        if (! array_key_exists($this->jenis, self::JENIS)) {
            $this->jenis = 'total';
        }

        $currentYear = (int) date('Y');
        $yearsHist = range(self::START_YEAR_HIST, max(2026, $currentYear));
        $targetRows = $this->getTargetRows($yearsHist);
        $capaian = $this->buildCapaianData($targetRows);

        $this->dispatch('capaian-parkir-updated', $capaian);
    }

    public function forceSync(): void
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $this->syncData(true);

        session()->flash('message', 'Sinkronisasi ulang seluruh data historis berhasil dilakukan!');

        $allData = $this->buildAllData();

        $this->dispatch('updateHistorisCharts', [
            'growthData' => $allData['growthData'],
            'targetData' => $allData['targetData'],
            'jukirStats' => $allData['jukirStats'],
            'titikStats' => $allData['titikStats'],
            'capaian' => $allData['capaianPayload'],
        ]);
    }

    public function syncData($force = false): void
    {
        if ($force && ! app()->runningInConsole() && (! auth()->check() || auth()->user()->role !== 'admin')) {
            abort(403, 'Unauthorized action.');
        }

        $this->doSyncData((bool) $force);
    }

    private function doSyncData(bool $force = false): void
    {
        $currentYear = (int) date('Y');
        $cacheKey = 'analisa_historis_synced_'.$currentYear;

        if (! $force && Cache::has($cacheKey)) {
            return;
        }

        $years = range(self::START_YEAR_HIST, max(2026, $currentYear));

        foreach ($years as $year) {
            if (! $force && $year != $currentYear) {
                continue;
            }

            // Jika bukan force sync, cek apakah baris tahun berjalan sudah di-update dalam 30 menit terakhir
            if (! $force) {
                $lastUpd = DB::table('summary_jukir_titik_tahun')
                    ->where('tahun', $year)
                    ->value('updated_at');
                if ($lastUpd && strtotime($lastUpd) >= (time() - 1800)) {
                    Cache::put($cacheKey, true, now()->addMinutes(30));

                    continue;
                }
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

            // Recalculate summary_jukir_titik_tahun values via unified job
            (new UpdateSummaryJukirTitikTahun($year))->handle();
        }

        Cache::put($cacheKey, true, now()->addMinutes(30));
    }

    private function getTargetRows(array $years): array
    {
        return DB::table('target')
            ->whereIn('tahun', $years)
            ->orderBy('tahun')
            ->get()
            ->map(function ($item) {
                $arr = (array) $item;
                $pencapaian = (int) $arr['pencapaian'];
                $sebelum = (int) ($arr['penangguhan_year_before'] ?? 0);
                $setelah = (int) ($arr['penangguhan_year_after'] ?? 0);

                $arr['pencapaian_raw'] = $pencapaian;
                // Rumus adjusted: pencapaian = (pencapaian + ditangguhkan_sebelum) - ditangguhkan_setelah
                $arr['pencapaian'] = ($pencapaian + $sebelum) - $setelah;
                $targetVal = $arr['target'] ?: 1;
                $arr['persentase'] = round(($arr['pencapaian'] / $targetVal) * 100, 2);

                $targetAwal = (int) ($arr['target_awal'] ?? $arr['target'] ?? 0);
                $arr['target_awal'] = $targetAwal;
                $arr['is_perubahan'] = ($targetAwal > 0 && $targetAwal != (int) $arr['target']);
                $targetAwalVal = $targetAwal ?: 1;
                $arr['persentase_awal'] = round(($arr['pencapaian'] / $targetAwalVal) * 100, 2);
                $arr['selisih_awal'] = $arr['pencapaian'] - $targetAwal;

                return $arr;
            })
            ->toArray();
    }

    private function getMonthlyRows(): array
    {
        $currentYear = (int) date('Y');

        $rows = DB::table('summary_by_month')
            ->selectRaw('tahun, CAST(bulan AS UNSIGNED) as bln,
                SUM(tunai) as tunai, SUM(non_tunai) as non_tunai,
                SUM(berlangganan) as berlangganan, SUM(COALESCE(insidentil,0)) as insidentil,
                SUM(total) as total')
            ->whereBetween('tahun', [self::START_YEAR_HIST, $currentYear])
            ->groupBy('tahun', DB::raw('CAST(bulan AS UNSIGNED)'))
            ->orderBy('tahun')
            ->orderBy('bln')
            ->get();

        $data = [];
        foreach ($rows as $r) {
            $bln = (int) $r->bln;
            if ($bln < 1 || $bln > 12) {
                continue;
            }
            $data[(int) $r->tahun][$bln] = [
                'tunai' => (int) $r->tunai,
                'non_tunai' => (int) $r->non_tunai,
                'berlangganan' => (int) $r->berlangganan,
                'insidentil' => (int) $r->insidentil,
                'total' => (int) $r->total,
            ];
        }

        return $data;
    }

    private static function growth($current, $previous): ?float
    {
        if ($current === null || $previous === null || (float) $previous == 0.0) {
            return null;
        }

        return round((($current - $previous) / $previous) * 100, 2);
    }

    private function buildCapaianData(array $targetData): array
    {
        $jenis = array_key_exists($this->jenis, self::JENIS) ? $this->jenis : 'total';
        $monthly = $this->getMonthlyRows();
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        $yearsMom = range(self::START_YEAR_MOM, $currentYear);
        $yearsAll = range(self::START_YEAR_HIST, $currentYear);

        $val = function ($y, $m) use ($monthly, $jenis) {
            return isset($monthly[$y][$m]) ? $monthly[$y][$m][$jenis] : null;
        };

        // 1. Month to Month (mulai Jan 2024)
        $mom = [];
        foreach ($yearsMom as $y) {
            $lastMonth = $y == $currentYear ? $currentMonth : 12;
            for ($m = 1; $m <= $lastMonth; $m++) {
                $nilai = $val($y, $m);
                if ($nilai === null) {
                    continue;
                }
                $prevY = $m == 1 ? $y - 1 : $y;
                $prevM = $m == 1 ? 12 : $m - 1;
                $prevNilai = $val($prevY, $prevM);
                $lastYearNilai = $val($y - 1, $m);

                $mom[] = [
                    'label' => self::NAMA_BULAN[$m].' '.$y,
                    'tahun' => $y,
                    'bulan' => $m,
                    'nilai' => $nilai,
                    'sebelumnya' => $prevNilai,
                    'mom' => self::growth($nilai, $prevNilai),
                    'tahun_lalu' => $lastYearNilai,
                    'yoy' => self::growth($nilai, $lastYearNilai),
                    'berjalan' => ($y == $currentYear && $m == $currentMonth),
                ];
            }
        }

        // 2. Year on Year per bulan (2024 s.d. tahun berjalan)
        $yoyMonthly = [];
        foreach ($yearsMom as $y) {
            $series = [];
            for ($m = 1; $m <= 12; $m++) {
                $series[] = $val($y, $m);
            }
            $yoyMonthly[$y] = $series;
        }

        // 3. Year to Year (2022 s.d. tahun berjalan, menyatukan data target & potensi historis)
        $targetByYear = [];
        foreach ($targetData as $t) {
            $targetByYear[(int) $t['tahun']] = $t;
        }

        $ytdMonth = ! empty($monthly[$currentYear]) ? max(array_keys($monthly[$currentYear])) : $currentMonth;

        $sumYear = function ($y, $upToMonth = 12) use ($monthly, $jenis) {
            if (empty($monthly[$y])) {
                return null;
            }
            $sum = 0;
            foreach ($monthly[$y] as $m => $row) {
                if ($m <= $upToMonth) {
                    $sum += $row[$jenis];
                }
            }

            return $sum;
        };

        $yearly = [];
        foreach ($yearsAll as $y) {
            $total = $sumYear($y);
            $prevTotal = $sumYear($y - 1);
            $ytd = $sumYear($y, $ytdMonth);
            $prevYtd = $sumYear($y - 1, $ytdMonth);
            $tRow = $targetByYear[$y] ?? null;
            $target = $tRow ? (int) $tRow['target'] : null;
            $targetAwal = $tRow ? (int) ($tRow['target_awal'] ?? $target) : null;
            $isPerubahan = $tRow ? ! empty($tRow['is_perubahan']) : false;
            $persentaseAwal = $tRow ? (float) ($tRow['persentase_awal'] ?? 0) : null;
            $potensi = $tRow ? (int) ($tRow['potensi'] ?? 0) : null;
            $pencapaianAdj = $tRow ? (int) $tRow['pencapaian'] : $total;
            $persentaseAdj = $tRow ? (float) $tRow['persentase'] : null;
            $jumlahBulan = ! empty($monthly[$y]) ? count($monthly[$y]) : 0;

            $yearly[] = [
                'tahun' => $y,
                'total' => $total,
                'pencapaian_adjusted' => $pencapaianAdj,
                'tahun_lalu' => $prevTotal,
                'yoy' => self::growth($total, $prevTotal),
                'ytd' => $ytd,
                'ytd_tahun_lalu' => $prevYtd,
                'yoy_ytd' => self::growth($ytd, $prevYtd),
                'target' => $target,
                'target_awal' => $targetAwal,
                'is_perubahan' => $isPerubahan,
                'tgl_perubahan_target' => $tRow['tgl_perubahan_target'] ?? null,
                'dasar_hukum' => $tRow['dasar_hukum'] ?? null,
                'capaian_awal' => ($jenis === 'total' && $targetAwal) ? $persentaseAwal : null,
                'potensi' => $potensi,
                'capaian_target' => ($jenis === 'total' && $target) ? round($total / $target * 100, 2) : null,
                'capaian_target_awal' => ($jenis === 'total' && $targetAwal) ? round($total / $targetAwal * 100, 2) : null,
                'capaian_adjusted' => ($jenis === 'total' && $target) ? $persentaseAdj : null,
                'rata_bulanan' => $jumlahBulan ? (int) round($total / $jumlahBulan) : null,
                'jumlah_bulan' => $jumlahBulan,
                'berjalan' => $y == $currentYear,
            ];
        }

        return [
            'jenis' => $jenis,
            'jenisLabel' => self::JENIS[$jenis],
            'years' => $yearsMom,
            'yearsAll' => $yearsAll,
            'bulanLabels' => array_values(self::NAMA_BULAN),
            'mom' => $mom,
            'yoyMonthly' => $yoyMonthly,
            'yearly' => $yearly,
            'ytdMonth' => $ytdMonth,
            'ytdLabel' => 'Jan - '.self::NAMA_BULAN[$ytdMonth],
        ];
    }

    private function buildAllData(): array
    {
        $currentYear = (int) date('Y');
        $years = range(self::START_YEAR_HIST, max(2026, $currentYear));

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

        $targetData = $this->getTargetRows($years);
        $capaian = $this->buildCapaianData($targetData);

        return array_merge($capaian, [
            'growthData' => $growthData,
            'targetData' => $targetData,
            'jukirStats' => $jukirStats,
            'titikStats' => $titikStats,
            'capaianPayload' => $capaian,
            'jenisOptions' => self::JENIS,
        ]);
    }

    public function render()
    {
        return view('livewire.analisa.analisa-data-historis', $this->buildAllData());
    }
}
