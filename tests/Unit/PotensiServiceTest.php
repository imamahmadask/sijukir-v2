<?php

namespace Tests\Unit;

use App\Services\PotensiService;
use PHPUnit\Framework\TestCase;

class PotensiServiceTest extends TestCase
{
    public function test_before_tgl_pkh_upl_uses_base_potensi(): void
    {
        $jukir670 = (object) [
            'potensi_harian' => 20000,
            'potensi_bulanan' => 400000,
            'uji_petik' => 11000,
            'potensi_bulanan_upl' => 220000,
            'tgl_pkh_upl' => '2026-11-18',
            'hari_kerja_bulan' => 20,
            'hari_libur' => null,
        ];

        $jukir988 = (object) [
            'potensi_harian' => 40000,
            'potensi_bulanan' => 960000,
            'uji_petik' => 50000,
            'potensi_bulanan_upl' => 1200000,
            'tgl_pkh_upl' => '2026-11-20',
            'hari_kerja_bulan' => 24,
            'hari_libur' => '["Minggu"]',
        ];

        $this->assertFalse(PotensiService::isUplEffectiveForPeriod($jukir670, 2026, 10));
        $this->assertSame(400000, PotensiService::resolveMonthlyPotensi($jukir670, 2026, 10));
        $this->assertSame(960000, PotensiService::resolveMonthlyPotensi($jukir988, 2026, 10));
    }

    public function test_after_tgl_pkh_upl_uses_upl_potensi(): void
    {
        $jukir670 = (object) [
            'potensi_bulanan' => 400000,
            'potensi_bulanan_upl' => 220000,
            'tgl_pkh_upl' => '2026-11-18',
        ];
        $jukir988 = (object) [
            'potensi_bulanan' => 960000,
            'potensi_bulanan_upl' => 1200000,
            'tgl_pkh_upl' => '2026-11-20',
        ];

        $this->assertTrue(PotensiService::isUplEffectiveForPeriod($jukir670, 2026, 12));
        $this->assertSame(220000, PotensiService::resolveMonthlyPotensi($jukir670, 2026, 12));
        $this->assertSame(1200000, PotensiService::resolveMonthlyPotensi($jukir988, 2026, 12));
    }

    public function test_day_one_tgl_pkh_upl_uses_full_upl_potensi(): void
    {
        $jukir1223 = (object) [
            'potensi_harian' => 200000,
            'potensi_bulanan' => 5600000,
            'uji_petik' => 325000,
            'potensi_bulanan_upl' => 9100000,
            'tgl_pkh_upl' => '2026-12-01',
            'hari_kerja_bulan' => 28,
            'hari_libur' => '[]',
        ];

        $this->assertSame(9100000, PotensiService::resolveMonthlyPotensi($jukir1223, 2026, 12));
        $this->assertSame(5600000, PotensiService::resolveMonthlyPotensi($jukir1223, 2026, 11));
    }

    public function test_mid_month_preserves_any_existing_positive_potensi(): void
    {
        $jukir645 = (object) [
            'potensi_harian' => 80000,
            'potensi_bulanan' => 2240000,
            'uji_petik' => 30000,
            'potensi_bulanan_upl' => 840000,
            'tgl_pkh_upl' => '2026-11-03',
            'hari_kerja_bulan' => 28,
            'hari_libur' => '[]',
        ];

        $this->assertSame(940000, PotensiService::resolveMonthlyPotensi($jukir645, 2026, 11, 940000));
        $this->assertSame(2240000, PotensiService::resolveMonthlyPotensi($jukir645, 2026, 11, 2240000));
    }

    public function test_mid_month_fresh_prorata_calculation(): void
    {
        $jukir645 = (object) [
            'potensi_harian' => 80000,
            'potensi_bulanan' => 2240000,
            'uji_petik' => 30000,
            'potensi_bulanan_upl' => 840000,
            'tgl_pkh_upl' => '2026-11-03',
            'hari_kerja_bulan' => 28,
            'hari_libur' => '[]',
        ];
        $this->assertSame(940000, PotensiService::resolveMonthlyPotensi($jukir645, 2026, 11));

        $jukir108 = (object) [
            'potensi_harian' => 30000,
            'potensi_bulanan' => 720000,
            'uji_petik' => 45000,
            'potensi_bulanan_upl' => 1080000,
            'tgl_pkh_upl' => '2026-11-03',
            'hari_kerja_bulan' => 24,
            'hari_libur' => '["Minggu"]',
        ];
        $this->assertSame(1065000, PotensiService::resolveMonthlyPotensi($jukir108, 2026, 11));

        $jukir81 = (object) [
            'potensi_harian' => 30000,
            'potensi_bulanan' => 720000,
            'uji_petik' => 45000,
            'potensi_bulanan_upl' => 1080000,
            'tgl_pkh_upl' => '2026-11-25',
            'hari_kerja_bulan' => 24,
            'hari_libur' => '["Minggu"]',
        ];
        $this->assertSame(780000, PotensiService::resolveMonthlyPotensi($jukir81, 2026, 11));
    }

    public function test_fallback_when_no_upl_or_no_tgl_pkh(): void
    {
        $noDate = (object) [
            'potensi_bulanan' => 1000000,
            'potensi_bulanan_upl' => 1500000,
            'tgl_pkh_upl' => null,
        ];
        $zeroUpl = (object) [
            'potensi_bulanan' => 1000000,
            'potensi_bulanan_upl' => 0,
            'tgl_pkh_upl' => '2026-05-01',
        ];

        $this->assertSame(1000000, PotensiService::resolveMonthlyPotensi($noDate, 2026, 12));
        $this->assertSame(1000000, PotensiService::resolveMonthlyPotensi($zeroUpl, 2026, 12));
    }

    public function test_resolve_daily_potensi_respects_tgl_pkh_upl(): void
    {
        $jukir = (object) [
            'potensi_harian' => 30000,
            'potensi_bulanan' => 720000,
            'uji_petik' => 45000,
            'potensi_bulanan_upl' => 1080000,
            'tgl_pkh_upl' => '2026-11-03',
        ];

        $this->assertSame(30000, PotensiService::resolveDailyPotensi($jukir, 2026, 10));
        $this->assertSame(45000, PotensiService::resolveDailyPotensi($jukir, 2026, 11));
        $this->assertSame(45000, PotensiService::resolveDailyPotensi($jukir, 2026, 12));
    }
}
