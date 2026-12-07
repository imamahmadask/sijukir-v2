<?php

namespace App\Services;

use App\Models\SummaryKorlap;

class KorlapScoreService
{
    public const WEIGHT_HIJAU = 9.0;

    public const WEIGHT_KUNING = 3.0;

    public const WEIGHT_MERAH = 0.0;

    public const MAX_SCORE = 9.0;

    public const RATIO_MUTU = 0.90;

    public const RATIO_BEBAN = 0.10;

    /**
     * Hitung Skor Mutu Kinerja berbasis bobot Hijau=9, Kuning=3, Merah=0 (skala 0 - 9).
     */
    public static function calculateSkorMutu(int $hijau, int $kuning, int $jmlJukir): float
    {
        if ($jmlJukir <= 0) {
            return 0.0;
        }

        return (($hijau * self::WEIGHT_HIJAU) + ($kuning * self::WEIGHT_KUNING)) / $jmlJukir;
    }

    /**
     * Hitung Skor Beban Kerja relatif terhadap jukir terbanyak pada periode (skala 0 - 9).
     */
    public static function calculateSkorBeban(int $jmlJukir, int $maxJukir): float
    {
        if ($jmlJukir <= 0 || $maxJukir <= 0) {
            return 0.0;
        }

        return min(self::MAX_SCORE, ($jmlJukir / $maxJukir) * self::MAX_SCORE);
    }

    /**
     * Hitung Skor Akhir gabungan 90% Skor Mutu + 10% Skor Beban (skala 0 - 9).
     */
    public static function calculateSkorAkhir(float $skorMutu, float $skorBeban): float
    {
        return (self::RATIO_MUTU * $skorMutu) + (self::RATIO_BEBAN * $skorBeban);
    }

    /**
     * Hitung sekaligus skor mutu, skor beban, dan skor akhir.
     *
     * @return array{skor_mutu: float, skor_beban: float, skor_akhir: float}
     */
    public static function calculateAll(int $hijau, int $kuning, int $jmlJukir, int $maxJukir): array
    {
        $skorMutu = self::calculateSkorMutu($hijau, $kuning, $jmlJukir);
        $skorBeban = self::calculateSkorBeban($jmlJukir, $maxJukir);
        $skorAkhir = self::calculateSkorAkhir($skorMutu, $skorBeban);

        return [
            'skor_mutu' => $skorMutu,
            'skor_beban' => $skorBeban,
            'skor_akhir' => $skorAkhir,
        ];
    }

    /**
     * Bulatkan persentase Hijau, Kuning, Merah ke bilangan bulat menggunakan
     * Metode Sisa Terbesar (Largest Remainder) dengan aturan minimal 1% untuk
     * kategori yang bernilai > 0 agar data kecil tidak tampil 0% dan totalnya
     * tetap konsisten (100% jika penuh).
     *
     * @return array{hijau: int, kuning: int, merah: int}
     */
    public static function roundPercentagesToWhole(float $hijau, float $kuning, float $merah): array
    {
        $items = [
            'hijau' => max(0.0, round($hijau, 6)),
            'kuning' => max(0.0, round($kuning, 6)),
            'merah' => max(0.0, round($merah, 6)),
        ];

        $rawSum = $items['hijau'] + $items['kuning'] + $items['merah'];
        if ($rawSum <= 0.0) {
            return ['hijau' => 0, 'kuning' => 0, 'merah' => 0];
        }

        $targetSum = (int) round($rawSum);
        $rounded = [];
        $remainders = [];
        $forcedMinKeys = [];

        foreach ($items as $key => $value) {
            if ($value > 0.0 && $value < 1.0) {
                $rounded[$key] = 1;
                $remainders[$key] = $value - 1.0;
                $forcedMinKeys[$key] = true;
            } else {
                $rounded[$key] = (int) floor($value);
                $remainders[$key] = $value - $rounded[$key];
            }
        }

        $order = ['hijau' => 0, 'kuning' => 1, 'merah' => 2];
        $diff = $targetSum - array_sum($rounded);

        if ($diff > 0) {
            $eligibleKeys = array_values(array_filter(
                array_keys($items),
                fn (string $key): bool => $items[$key] > 0.0 && ! isset($forcedMinKeys[$key])
            ));

            if (empty($eligibleKeys)) {
                $eligibleKeys = array_values(array_filter(
                    array_keys($items),
                    fn (string $key): bool => $items[$key] > 0.0
                ));
            }

            usort($eligibleKeys, function (string $a, string $b) use ($remainders, $order): int {
                $cmp = $remainders[$b] <=> $remainders[$a];

                return $cmp !== 0 ? $cmp : ($order[$a] <=> $order[$b]);
            });

            $countEligible = count($eligibleKeys);
            for ($i = 0; $i < min($diff, $countEligible); $i++) {
                $rounded[$eligibleKeys[$i]]++;
            }
        } elseif ($diff < 0) {
            $excess = abs($diff);
            $reducibleKeys = array_values(array_filter(
                array_keys($items),
                fn (string $key): bool => $rounded[$key] > 1
            ));

            usort($reducibleKeys, function (string $a, string $b) use ($remainders, $rounded, $order): int {
                $cmp = $remainders[$a] <=> $remainders[$b];
                if ($cmp !== 0) {
                    return $cmp;
                }

                $valCmp = $rounded[$b] <=> $rounded[$a];

                return $valCmp !== 0 ? $valCmp : ($order[$a] <=> $order[$b]);
            });

            foreach ($reducibleKeys as $key) {
                while ($excess > 0 && $rounded[$key] > 1) {
                    $rounded[$key]--;
                    $excess--;
                }
                if ($excess === 0) {
                    break;
                }
            }
        }

        return [
            'hijau' => $rounded['hijau'],
            'kuning' => $rounded['kuning'],
            'merah' => $rounded['merah'],
        ];
    }

    /**
     * Ambil jumlah jukir terbanyak pada satu bulan tertentu tanpa filter UI.
     */
    public static function getMaxJukirForMonth(int $tahun, int $bulan): int
    {
        return (int) (SummaryKorlap::where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->max('jml_jukir') ?? 0);
    }

    /**
     * Ambil acuan max_jukir per bulan dan max_total_jukir untuk satu rentang periode
     * dari seluruh Korlap aktif (tanpa filter kecamatan/status/search).
     *
     * @return array{max_jukir_per_month: array<int, int>, max_total_jukir: int}
     */
    public static function getPeriodBenchmarks(int $tahun, int $startMonth, int $endMonth): array
    {
        return self::getBenchmarksForMonths($tahun, range($startMonth, $endMonth));
    }

    /**
     * Ambil acuan max_jukir per bulan dan max_total_jukir untuk daftar bulan tertentu
     * dari seluruh Korlap aktif (tanpa filter kecamatan/status/search).
     *
     * @param  array<int, int>  $months
     * @return array{max_jukir_per_month: array<int, int>, max_total_jukir: int}
     */
    public static function getBenchmarksForMonths(int $tahun, array $months): array
    {
        $normalizedMonths = array_values(array_unique(array_map('intval', $months)));
        if (empty($normalizedMonths)) {
            return [
                'max_jukir_per_month' => [],
                'max_total_jukir' => 0,
            ];
        }

        $rows = SummaryKorlap::query()
            ->select(['korlap_id', 'bulan', 'jml_jukir'])
            ->where('tahun', $tahun)
            ->whereIn('bulan', $normalizedMonths)
            ->get();

        $maxJukirPerMonth = $rows
            ->groupBy(fn ($row): int => (int) $row->bulan)
            ->map(fn ($group): int => (int) $group->max('jml_jukir'))
            ->all();

        $maxTotalJukir = (int) ($rows
            ->groupBy('korlap_id')
            ->map(fn ($group): int => (int) $group->sum('jml_jukir'))
            ->max() ?? 0);

        return [
            'max_jukir_per_month' => $maxJukirPerMonth,
            'max_total_jukir' => $maxTotalJukir,
        ];
    }
}
