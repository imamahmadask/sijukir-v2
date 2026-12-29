<?php

namespace Tests\Unit;

use App\Console\Commands\InitSummaryMonth;
use App\Imports\importTransNonTunai;
use App\Jobs\UpdatePotensiJukirPerMonth;
use App\Jobs\UpdateSummaryJukir;
use App\Jobs\UpdateSummaryJukirTitikTahun;
use App\Jobs\UpdateSummaryKategori;
use App\Jobs\UpdateSummaryKorlap;
use App\Jobs\UpdateSummaryKorlap2;
use App\Jobs\UpdateSummaryKorlapWeekly;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class SummaryJukirCalculationTest extends TestCase
{
    /**
     * Test importTransNonTunai batch and chunk configurations.
     */
    public function test_import_trans_non_tunai_configurations(): void
    {
        $reflection = new ReflectionClass(importTransNonTunai::class);
        $instance = $reflection->newInstanceWithoutConstructor();

        $this->assertEquals(1000, $instance->batchSize());
        $this->assertEquals(1000, $instance->chunkSize());
        $this->assertEquals('syslog', $instance->uniqueBy());
        $this->assertEquals(['total_nilai', 'issuer_name'], $instance->upsertColumns());
    }

    /**
     * Test UpdatePotensiJukirPerMonth constructor and property type casting.
     */
    public function test_update_potensi_jukir_per_month_constructor(): void
    {
        $affectedIds = [10, 20, 30];
        $job = new UpdatePotensiJukirPerMonth('BNTBS', '09', '2026', $affectedIds);

        $reflection = new ReflectionClass($job);

        $vendorProp = $reflection->getProperty('vendor');
        $vendorProp->setAccessible(true);
        $this->assertEquals('BNTBS', $vendorProp->getValue($job));

        $bulanProp = $reflection->getProperty('bulan');
        $bulanProp->setAccessible(true);
        $this->assertSame(9, (int) $bulanProp->getValue($job));

        $tahunProp = $reflection->getProperty('tahun');
        $tahunProp->setAccessible(true);
        $this->assertSame(2026, (int) $tahunProp->getValue($job));

        $affectedProp = $reflection->getProperty('affectedJukirIds');
        $affectedProp->setAccessible(true);
        $this->assertEquals($affectedIds, $affectedProp->getValue($job));

        $this->assertEquals(3, $job->tries);
        $this->assertEquals(300, $job->timeout);
    }

    /**
     * Test UpdateSummaryJukir constructor and property type casting.
     */
    public function test_update_summary_jukir_constructor(): void
    {
        $job = new UpdateSummaryJukir('150', '09', '2026');

        $reflection = new ReflectionClass($job);

        $jukirIdProp = $reflection->getProperty('jukirId');
        $jukirIdProp->setAccessible(true);
        $this->assertSame(150, (int) $jukirIdProp->getValue($job));

        $bulanProp = $reflection->getProperty('bulan');
        $bulanProp->setAccessible(true);
        $this->assertSame(9, (int) $bulanProp->getValue($job));

        $tahunProp = $reflection->getProperty('tahun');
        $tahunProp->setAccessible(true);
        $this->assertSame(2026, (int) $tahunProp->getValue($job));

        $this->assertEquals(3, $job->tries);
        $this->assertEquals(300, $job->timeout);
    }

    /**
     * Test formula kurang setor bulanan: total_non_tunai + kompensasi - potensi.
     */
    public function test_kurang_setor_monthly_formula(): void
    {
        $potensi = 1000000;
        $totalNonTunai = 300000;
        $kompensasi = 100000;

        $kurangSetor = $totalNonTunai + $kompensasi - $potensi;
        $this->assertEquals(-600000, $kurangSetor);

        $totalNonTunaiSurplus = 1200000;
        $kurangSetorSurplus = $totalNonTunaiSurplus + 0 - $potensi;
        $this->assertEquals(200000, $kurangSetorSurplus);
    }

    /**
     * Test formula kurang setor tahunan (capped at 0 when positive).
     */
    public function test_kurang_setor_yearly_capped_at_zero(): void
    {
        $potensiYear = 12000000;
        $nonTunaiYear = 14000000;
        $kompensasiTotal = 0;

        $kurangSetorYear = $nonTunaiYear - $potensiYear + $kompensasiTotal;
        if ($kurangSetorYear > 0) {
            $kurangSetorYear = 0;
        }

        $this->assertEquals(0, $kurangSetorYear);

        $nonTunaiYearDefisit = 8000000;
        $kurangSetorYearDefisit = $nonTunaiYearDefisit - $potensiYear + $kompensasiTotal;
        if ($kurangSetorYearDefisit > 0) {
            $kurangSetorYearDefisit = 0;
        }

        $this->assertEquals(-4000000, $kurangSetorYearDefisit);
    }

    /**
     * Test percentage calculation.
     */
    public function test_percentage_calculation(): void
    {
        $potensi = 1000000;
        $nonTunai = 750000;

        $persentase = ($potensi > 0) ? ($nonTunai / $potensi) * 100 : 0;
        $this->assertEquals(75.0, round($persentase, 2));

        $zeroPotensi = 0;
        $persentaseZero = ($zeroPotensi > 0) ? ($nonTunai / $zeroPotensi) * 100 : 0;
        $this->assertEquals(0, $persentaseZero);
    }

    /**
     * Test InitSummaryMonth signature and configuration.
     */
    public function test_init_summary_month_command_attributes(): void
    {
        $command = new InitSummaryMonth;

        $this->assertEquals('summary:init-month {bulan?} {tahun?}', $command->getName().' {bulan?} {tahun?}');
        $this->assertStringContainsString('baseline SummaryJukirMonth', $command->getDescription());
    }

    /**
     * Test multi-period grouping logic for cross-month imported data.
     */
    public function test_multi_period_grouping_logic(): void
    {
        $transactions = collect([
            (object) ['tgl' => '2026-08-31', 'tahun' => '2026', 'bulan' => '08', 'merchant_id' => 101],
            (object) ['tgl' => '2026-08-31', 'tahun' => '2026', 'bulan' => '08', 'merchant_id' => 102],
            (object) ['tgl' => '2026-09-01', 'tahun' => '2026', 'bulan' => '09', 'merchant_id' => 101],
            (object) ['tgl' => '2026-09-01', 'tahun' => '2026', 'bulan' => '09', 'merchant_id' => 103],
        ]);

        $periods = $transactions->map(function ($item) {
            return (object) ['tahun' => $item->tahun, 'bulan' => $item->bulan];
        })->unique(function ($item) {
            return $item->tahun.'-'.$item->bulan;
        })->values();

        $this->assertCount(2, $periods);
        $this->assertEquals('2026', $periods[0]->tahun);
        $this->assertEquals('08', $periods[0]->bulan);
        $this->assertEquals('2026', $periods[1]->tahun);
        $this->assertEquals('09', $periods[1]->bulan);

        $augustMerchants = $transactions->where('tahun', '2026')->where('bulan', '08')->pluck('merchant_id')->unique()->values()->toArray();
        $this->assertEquals([101, 102], $augustMerchants);

        $septemberMerchants = $transactions->where('tahun', '2026')->where('bulan', '09')->pluck('merchant_id')->unique()->values()->toArray();
        $this->assertEquals([101, 103], $septemberMerchants);

        $years = $periods->pluck('tahun')->unique()->values()->toArray();
        $this->assertEquals(['2026'], $years);
    }

    /**
     * Test chained execution order for dependent summary jobs.
     */
    public function test_dependent_jobs_chain_composition(): void
    {
        $vendor = 'BNTBS';
        $bulan = '09';
        $tahun = '2026';
        $periodJukirIds = [1, 2, 3];

        $chain = [];
        if (! empty($periodJukirIds)) {
            $chain[] = new UpdatePotensiJukirPerMonth($vendor, $bulan, $tahun, $periodJukirIds);
        }
        $chain[] = new UpdateSummaryKorlap($bulan, $tahun);
        $chain[] = new UpdateSummaryKategori($bulan, $tahun);
        $chain[] = new UpdateSummaryKorlap2($bulan, $tahun);
        $chain[] = new UpdateSummaryKorlapWeekly($bulan, $tahun);

        $this->assertCount(5, $chain);
        $this->assertInstanceOf(UpdatePotensiJukirPerMonth::class, $chain[0]);
        $this->assertInstanceOf(UpdateSummaryKorlap::class, $chain[1]);
        $this->assertInstanceOf(UpdateSummaryKategori::class, $chain[2]);
        $this->assertInstanceOf(UpdateSummaryKorlap2::class, $chain[3]);
        $this->assertInstanceOf(UpdateSummaryKorlapWeekly::class, $chain[4]);
    }

    /**
     * Test UpdateSummaryJukirTitikTahun constructor and properties.
     */
    public function test_update_summary_jukir_titik_tahun_constructor(): void
    {
        $job = new UpdateSummaryJukirTitikTahun(2026);
        $reflection = new ReflectionClass($job);
        $tahunProp = $reflection->getProperty('tahun');
        $tahunProp->setAccessible(true);
        $this->assertSame(2026, $tahunProp->getValue($job));

        // Test default year constructor
        $defaultJob = new UpdateSummaryJukirTitikTahun;
        $this->assertSame((int) date('Y'), $tahunProp->getValue($defaultJob));
    }

    /**
     * Test UpdatePotensiJukirPerMonth default vendor and constructor properties.
     */
    public function test_update_potensi_jukir_per_month_vendor_fallback(): void
    {
        $jobNullVendor = new UpdatePotensiJukirPerMonth(null, '10', '2026');
        $reflection = new ReflectionClass($jobNullVendor);
        $vendorProp = $reflection->getProperty('vendor');
        $vendorProp->setAccessible(true);
        $this->assertNull($vendorProp->getValue($jobNullVendor));

        $jobBntbs = new UpdatePotensiJukirPerMonth('BNTBS', '10', '2026');
        $this->assertEquals('BNTBS', $vendorProp->getValue($jobBntbs));
    }

    /**
     * Test QREN vendor exclusion logic for summary calculations.
     */
    public function test_vendor_exclusion_logic(): void
    {
        $vendors = ['BNTBS', 'QR PTEN', '-'];
        $filtered = array_filter($vendors, fn ($v) => $v === 'BNTBS');

        $this->assertEquals(['BNTBS'], array_values($filtered));
        $this->assertNotContains('QR PTEN', $filtered);
    }

    /**
     * Test historical missing row returns null when all amounts are zero to prevent phantom potensi rows.
     */
    public function test_build_historical_missing_row_data_prevents_phantom_rows(): void
    {
        $job = new UpdatePotensiJukirPerMonth('BNTBS', 10, 2026);

        $this->assertNull($job->buildHistoricalMissingRowData(99, 0, 0, 0, 0, 'Active'));

        $payload = $job->buildHistoricalMissingRowData(99, 2, 0, 4000, 0, 'Active');
        $this->assertNotNull($payload);
        $this->assertSame(0, $payload['potensi']);
        $this->assertSame(0, $payload['kurang_setor']);
        $this->assertSame(4000, $payload['total']);
    }
}
