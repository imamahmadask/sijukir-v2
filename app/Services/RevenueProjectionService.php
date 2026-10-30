<?php

namespace App\Services;

use App\Models\SummaryMonth;
use App\Models\Target;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class RevenueProjectionService
{
    public function getProjection(int $tahun): array
    {
        $currentYear = (int) date('Y');
        $ttl = ($tahun >= $currentYear) ? now()->addMinutes(15) : now()->addHours(12);

        return Cache::remember("revenue_projection_{$tahun}", $ttl, function () use ($tahun, $currentYear) {
            $targetModel = Target::where('tahun', $tahun)->first();
            $targetNominal = (float) ($targetModel->target ?? 0);
            $pencapaian = (float) ($targetModel->pencapaian ?? 0);
            $penangguhanSebelum = (float) ($targetModel->penangguhan_year_before ?? 0);
            $penangguhanSetelah = (float) ($targetModel->penangguhan_year_after ?? 0);
            $currentTotal = $pencapaian + $penangguhanSebelum - $penangguhanSetelah;

            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ];

            $monthlyRows = SummaryMonth::where('tahun', $tahun)
                ->orderBy('bulan')
                ->get();

            // If historical year (past)
            if ($tahun < $currentYear) {
                $monthlyData = [];
                for ($m = 1; $m <= 12; $m++) {
                    $row = $monthlyRows->firstWhere('bulan', $m) ?? $monthlyRows->firstWhere('bulan', str_pad((string) $m, 2, '0', STR_PAD_LEFT));
                    $monthlyData[] = [
                        'bulan' => $m,
                        'name' => $namaBulan[$m],
                        'actual' => (float) ($row->total ?? 0),
                        'projected' => (float) ($row->total ?? 0),
                        'is_projected' => false,
                    ];
                }

                return [
                    'is_current_year' => false,
                    'target' => $targetNominal,
                    'realisasi' => $currentTotal,
                    'persentase' => $targetNominal > 0 ? round(($currentTotal / $targetNominal) * 100, 2) : 0,
                    'proyeksi_run_rate' => $currentTotal,
                    'proyeksi_musiman' => $currentTotal,
                    'gap' => $targetNominal - $currentTotal,
                    'monthly_trend' => $monthlyData,
                    'actual_daily_rate' => 0,
                    'required_daily_rate' => 0,
                    'days_remaining' => 0,
                ];
            }

            // Current year projection
            // Find latest update date
            $latestMaxCreatedAt = $monthlyRows->max('max_createdAt');
            $refDate = $latestMaxCreatedAt ? Carbon::parse($latestMaxCreatedAt) : Carbon::now();
            $currentMonth = (int) $refDate->month;
            $dayInCurrentMonth = (int) $refDate->day;
            $daysInMonth = $refDate->daysInMonth;

            // Day of year completed
            $dayOfYearCompleted = (int) $refDate->dayOfYear;
            $daysRemainingInYear = max(0, 365 - $dayOfYearCompleted);

            $monthlyData = [];
            $accumulatedActual = 0;
            $completedFullMonthsTotal = 0;
            $completedFullMonthsCount = 0;

            for ($m = 1; $m <= 12; $m++) {
                $row = $monthlyRows->firstWhere('bulan', $m) ?? $monthlyRows->firstWhere('bulan', str_pad((string) $m, 2, '0', STR_PAD_LEFT));
                $val = (float) ($row->total ?? 0);

                if ($m < $currentMonth) {
                    $monthlyData[$m] = [
                        'bulan' => $m,
                        'name' => $namaBulan[$m],
                        'actual' => $val,
                        'projected' => $val,
                        'is_projected' => false,
                    ];
                    $accumulatedActual += $val;
                    $completedFullMonthsTotal += $val;
                    $completedFullMonthsCount++;
                } elseif ($m === $currentMonth) {
                    // Current month in progress: extrapolate to end of month based on days completed
                    $extrapolated = ($dayInCurrentMonth > 0) ? ($val / $dayInCurrentMonth) * $daysInMonth : $val;
                    $monthlyData[$m] = [
                        'bulan' => $m,
                        'name' => $namaBulan[$m],
                        'actual' => $val,
                        'projected' => round($extrapolated),
                        'is_projected' => true,
                    ];
                    $accumulatedActual += $val;
                } else {
                    $monthlyData[$m] = [
                        'bulan' => $m,
                        'name' => $namaBulan[$m],
                        'actual' => 0,
                        'projected' => 0, // will fill below
                        'is_projected' => true,
                    ];
                }
            }

            // Historical baseline for remaining months
            $avgPerFullMonth = $completedFullMonthsCount > 0 ? ($completedFullMonthsTotal / $completedFullMonthsCount) : ($currentTotal / max(1, $currentMonth));

            // Fill remaining months with run-rate projection
            $projectedYearTotal = 0;
            for ($m = 1; $m <= 12; $m++) {
                if ($m > $currentMonth) {
                    $monthlyData[$m]['projected'] = round($avgPerFullMonth);
                }
                $projectedYearTotal += $monthlyData[$m]['projected'];
            }

            // Seasonal projection based on previous year's performance
            $lastYear = $tahun - 1;
            $lastYearMonths = SummaryMonth::where('tahun', $lastYear)->pluck('total', 'bulan')->toArray();
            $lastYearTotalYtd = 0;
            $thisYearTotalYtd = 0;
            for ($m = 1; $m <= $currentMonth; $m++) {
                $pad = str_pad((string) $m, 2, '0', STR_PAD_LEFT);
                $lyVal = (float) ($lastYearMonths[$m] ?? $lastYearMonths[$pad] ?? 0);
                $tyVal = (float) $monthlyData[$m]['actual'];
                $lastYearTotalYtd += $lyVal;
                $thisYearTotalYtd += $tyVal;
            }

            $growthFactor = ($lastYearTotalYtd > 0) ? ($thisYearTotalYtd / $lastYearTotalYtd) : 1.0;
            $seasonalRemaining = 0;
            for ($m = $currentMonth + 1; $m <= 12; $m++) {
                $pad = str_pad((string) $m, 2, '0', STR_PAD_LEFT);
                $lyVal = (float) ($lastYearMonths[$m] ?? $lastYearMonths[$pad] ?? $avgPerFullMonth);
                $seasonalRemaining += ($lyVal * $growthFactor);
            }
            $seasonalTotal = $accumulatedActual + $seasonalRemaining;

            // Daily rates
            $actualDailyRate = $dayOfYearCompleted > 0 ? ($currentTotal / $dayOfYearCompleted) : 0;
            $gap = $targetNominal - $currentTotal;
            $requiredDailyRate = ($daysRemainingInYear > 0 && $gap > 0) ? ($gap / $daysRemainingInYear) : 0;

            return [
                'is_current_year' => true,
                'target' => $targetNominal,
                'realisasi' => $currentTotal,
                'persentase' => $targetNominal > 0 ? round(($currentTotal / $targetNominal) * 100, 2) : 0,
                'proyeksi_run_rate' => $projectedYearTotal,
                'proyeksi_musiman' => round($seasonalTotal),
                'persentase_proyeksi' => $targetNominal > 0 ? round(($projectedYearTotal / $targetNominal) * 100, 2) : 0,
                'gap' => $gap,
                'monthly_trend' => array_values($monthlyData),
                'actual_daily_rate' => round($actualDailyRate),
                'required_daily_rate' => round($requiredDailyRate),
                'days_remaining' => $daysRemainingInYear,
                'ref_date' => $refDate->toDateString(),
            ];
        });
    }
}
