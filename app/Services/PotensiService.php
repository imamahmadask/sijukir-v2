<?php

namespace App\Services;

use Carbon\Carbon;

class PotensiService
{
    /**
     * Map Indonesian day names stored in jukirs.hari_libur to Carbon ISO day numbers (1=Mon .. 7=Sun).
     *
     * @var array<string, int>
     */
    private const DAY_NAME_MAP = [
        'senin' => 1,
        'selasa' => 2,
        'rabu' => 3,
        'kamis' => 4,
        'jumat' => 5,
        "jum'at" => 5,
        'sabtu' => 6,
        'minggu' => 7,
    ];

    /**
     * Determine whether potensi_bulanan_upl / uji_petik is effective for the given (tahun, bulan).
     */
    public static function isUplEffectiveForPeriod(object $jukir, int $tahun, int $bulan): bool
    {
        if ((int) ($jukir->potensi_bulanan_upl ?? 0) <= 0 || empty($jukir->tgl_pkh_upl)) {
            return false;
        }

        $periodYm = sprintf('%04d-%02d', $tahun, $bulan);
        $uplYm = Carbon::parse($jukir->tgl_pkh_upl)->format('Y-m');

        return $periodYm >= $uplYm;
    }

    /**
     * Resolve the monthly potensi for a jukir in (tahun, bulan) respecting tgl_pkh_upl.
     *
     * Rules:
     * - No tgl_pkh_upl or potensi_bulanan_upl <= 0 -> potensi_bulanan
     * - Before tgl_pkh_upl month -> potensi_bulanan
     * - After tgl_pkh_upl month -> potensi_bulanan_upl
     * - Same month as tgl_pkh_upl:
     *   - Day 1 -> full potensi_bulanan_upl
     *   - Mid-month with an existing positive potensi -> preserve existing potensi
     *   - Mid-month fresh calculation -> prorata based on working days before tgl_pkh_upl
     */
    public static function resolveMonthlyPotensi(
        object $jukir,
        int $tahun,
        int $bulan,
        ?int $existingPotensi = null
    ): int {
        $basePotensi = (int) ($jukir->potensi_bulanan ?? 0);
        $uplPotensi = (int) ($jukir->potensi_bulanan_upl ?? 0);

        if ($uplPotensi <= 0 || empty($jukir->tgl_pkh_upl)) {
            return $basePotensi;
        }

        $tglPkh = Carbon::parse($jukir->tgl_pkh_upl);
        $periodYm = sprintf('%04d-%02d', $tahun, $bulan);
        $uplYm = $tglPkh->format('Y-m');

        if ($periodYm < $uplYm) {
            return $basePotensi;
        }

        if ($periodYm > $uplYm) {
            return $uplPotensi;
        }

        if ($tglPkh->day <= 1) {
            return $uplPotensi;
        }

        if ($existingPotensi !== null && $existingPotensi > 0) {
            return $existingPotensi;
        }

        return self::calculateProrataPotensi($jukir, $tahun, $bulan, $tglPkh);
    }

    /**
     * Calculate prorated monthly potensi when tgl_pkh_upl falls mid-month.
     */
    public static function calculateProrataPotensi(
        object $jukir,
        int $tahun,
        int $bulan,
        Carbon $tglPkh
    ): int {
        $basePotensi = (int) ($jukir->potensi_bulanan ?? 0);
        $hariKerjaBulan = (int) ($jukir->hari_kerja_bulan ?? 0);
        $potensiHarian = (int) ($jukir->potensi_harian ?? 0);
        $ujiPetik = (int) ($jukir->uji_petik ?? 0);

        if ($hariKerjaBulan <= 0 || $potensiHarian <= 0 || $ujiPetik <= 0) {
            return $basePotensi;
        }

        $liburDays = self::parseHariLibur($jukir->hari_libur ?? null);
        $workingDaysBefore = 0;

        for ($day = 1; $day < $tglPkh->day; $day++) {
            $date = Carbon::createFromDate($tahun, $bulan, $day);
            if (! in_array($date->dayOfWeekIso, $liburDays, true)) {
                $workingDaysBefore++;
            }
        }

        $daysOld = min($workingDaysBefore, $hariKerjaBulan);
        $daysNew = max(0, $hariKerjaBulan - $daysOld);

        return ($daysOld * $potensiHarian) + ($daysNew * $ujiPetik);
    }

    /**
     * Resolve daily potensi (uji_petik vs potensi_harian) respecting tgl_pkh_upl.
     */
    public static function resolveDailyPotensi(object $jukir, int $tahun, int $bulan): int
    {
        if (self::isUplEffectiveForPeriod($jukir, $tahun, $bulan) && (int) ($jukir->uji_petik ?? 0) > 0) {
            return (int) $jukir->uji_petik;
        }

        return (int) ($jukir->potensi_harian ?? 0);
    }

    /**
     * Parse hari_libur (JSON string or array of Indonesian day names) into Carbon ISO day numbers.
     *
     * @return int[]
     */
    private static function parseHariLibur(mixed $hariLibur): array
    {
        if (is_string($hariLibur)) {
            $decoded = json_decode($hariLibur, true);
            $hariLibur = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($hariLibur)) {
            return [];
        }

        $isoDays = [];
        foreach ($hariLibur as $dayName) {
            if (! is_string($dayName)) {
                continue;
            }
            $key = strtolower(trim($dayName));
            if (isset(self::DAY_NAME_MAP[$key])) {
                $isoDays[] = self::DAY_NAME_MAP[$key];
            }
        }

        return array_values(array_unique($isoDays));
    }
}
