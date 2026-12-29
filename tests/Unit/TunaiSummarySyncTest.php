<?php

namespace Tests\Unit;

use App\Jobs\SyncNonTunaiPeriodSummary;
use App\Jobs\SyncTunaiPeriodSummary;
use App\Jobs\UpdatePotensiJukirPerMonth;
use App\Jobs\UpdateSummaryArea;
use App\Jobs\UpdateSummaryDay;
use App\Jobs\UpdateSummaryJukir;
use App\Jobs\UpdateSummaryJukirTitikTahun;
use App\Jobs\UpdateSummaryKategori;
use App\Jobs\UpdateSummaryKorlap;
use App\Jobs\UpdateSummaryKorlap2;
use App\Jobs\UpdateSummaryKorlapWeekly;
use App\Jobs\UpdateSummaryMonth;
use App\Jobs\UpdateTarget;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use PHPUnit\Framework\TestCase;

class TunaiSummarySyncTest extends TestCase
{
    public function test_resolve_affected_periods_same_month_same_jukir(): void
    {
        $result = SyncTunaiPeriodSummary::resolveAffectedPeriodsAndJukirs(
            '2026-05-01',
            12,
            '2026-05-20',
            12
        );

        $this->assertSame([
            [
                'tahun' => 2026,
                'bulan' => 5,
                'jukir_ids' => [12],
            ],
        ], $result);
    }

    public function test_resolve_affected_periods_same_month_different_jukir(): void
    {
        $result = SyncTunaiPeriodSummary::resolveAffectedPeriodsAndJukirs(
            '2026-05-01',
            25,
            '2026-05-10',
            7
        );

        $this->assertSame([
            [
                'tahun' => 2026,
                'bulan' => 5,
                'jukir_ids' => [7, 25],
            ],
        ], $result);
    }

    public function test_resolve_affected_periods_cross_month_same_jukir(): void
    {
        $result = SyncTunaiPeriodSummary::resolveAffectedPeriodsAndJukirs(
            '2026-03-31',
            15,
            '2026-04-02',
            15
        );

        $this->assertSame([
            [
                'tahun' => 2026,
                'bulan' => 3,
                'jukir_ids' => [15],
            ],
            [
                'tahun' => 2026,
                'bulan' => 4,
                'jukir_ids' => [15],
            ],
        ], $result);
    }

    public function test_resolve_affected_periods_cross_year_different_jukir(): void
    {
        $result = SyncTunaiPeriodSummary::resolveAffectedPeriodsAndJukirs(
            '2025-12-29',
            30,
            '2026-01-03',
            42
        );

        $this->assertSame([
            [
                'tahun' => 2025,
                'bulan' => 12,
                'jukir_ids' => [30],
            ],
            [
                'tahun' => 2026,
                'bulan' => 1,
                'jukir_ids' => [42],
            ],
        ], $result);
    }

    public function test_build_existing_jukir_month_tunai_update_skips_when_unchanged(): void
    {
        $existing = (object) [
            'potensi' => 360000,
            'ket_jukir' => 'Active',
            'non_tunai' => 200000,
            'tunai' => 100000,
            'total' => 300000,
            'kurang_setor' => -160000,
        ];

        $this->assertNull(SyncTunaiPeriodSummary::buildExistingJukirMonthTunaiUpdate($existing, 100000));
    }

    public function test_build_existing_jukir_month_tunai_update_only_changes_tunai_and_total(): void
    {
        $existing = (object) [
            'potensi' => 360000,
            'ket_jukir' => 'Active',
            'non_tunai' => 200000,
            'tunai' => 100000,
            'total' => 300000,
            'kurang_setor' => -160000,
        ];

        $updated = SyncTunaiPeriodSummary::buildExistingJukirMonthTunaiUpdate($existing, 150000);
        $this->assertSame([
            'tunai' => 150000,
            'total' => 350000,
        ], $updated);

        $deleted = SyncTunaiPeriodSummary::buildExistingJukirMonthTunaiUpdate($existing, 0);
        $this->assertSame([
            'tunai' => 0,
            'total' => 200000,
        ], $deleted);
    }

    public function test_build_existing_summary_jukir_tunai_update(): void
    {
        $existing = (object) [
            'potensi' => 4320000,
            'non_tunai' => 1500000,
            'tunai' => 500000,
            'total' => 2000000,
        ];

        $this->assertNull(SyncTunaiPeriodSummary::buildExistingSummaryJukirTunaiUpdate($existing, 500000, 1500000));

        $updated = SyncTunaiPeriodSummary::buildExistingSummaryJukirTunaiUpdate($existing, 650000, 1500000);
        $this->assertSame([
            'tunai' => 650000,
            'total' => 2150000,
        ], $updated);
    }

    public function test_historical_period_detection_on_sync_tunai(): void
    {
        $ref = Carbon::create(2026, 12, 21);

        $pastJob = new SyncTunaiPeriodSummary(2026, 11, [1]);
        $currentJob = new SyncTunaiPeriodSummary(2026, 12, [1]);

        $this->assertTrue($pastJob->isHistoricalPeriod($ref));
        $this->assertFalse($currentJob->isHistoricalPeriod($ref));
    }

    public function test_unique_id_includes_sorted_jukir_ids(): void
    {
        $jobA = new SyncTunaiPeriodSummary(2026, 5, [5, 2]);
        $jobB = new SyncTunaiPeriodSummary(2026, 5, [2, 5, 5]);
        $jobC = new SyncTunaiPeriodSummary(2026, 5, [3, 5]);

        $this->assertSame($jobA->uniqueId(), $jobB->uniqueId());
        $this->assertNotSame($jobA->uniqueId(), $jobC->uniqueId());
        $this->assertSame('tunai-2026-5-2-5', $jobA->uniqueId());
    }

    public function test_update_summary_month_preserves_insidentil_in_total(): void
    {
        $this->assertSame(
            1850000,
            UpdateSummaryMonth::computeMonthlyTotal(100000, 200000, 1500000, 50000)
        );
        $this->assertSame(
            1800000,
            UpdateSummaryMonth::computeMonthlyTotal(100000, 200000, 1500000, 0)
        );
    }

    public function test_all_summary_jobs_use_should_be_unique_until_processing_and_three_tries(): void
    {
        $jobs = [
            SyncTunaiPeriodSummary::class => new SyncTunaiPeriodSummary(2026, 12, [1]),
            SyncNonTunaiPeriodSummary::class => new SyncNonTunaiPeriodSummary(2026, 12, 'BNTBS'),
            UpdateSummaryArea::class => new UpdateSummaryArea(2026, 12),
            UpdateSummaryMonth::class => new UpdateSummaryMonth(2026, 12),
            UpdateSummaryDay::class => new UpdateSummaryDay(2026, 12),
            UpdateSummaryKategori::class => new UpdateSummaryKategori(12, 2026),
            UpdateTarget::class => new UpdateTarget(2026),
            UpdatePotensiJukirPerMonth::class => new UpdatePotensiJukirPerMonth('BNTBS', 12, 2026),
            UpdateSummaryJukir::class => new UpdateSummaryJukir(1, 12, 2026),
            UpdateSummaryKorlap::class => new UpdateSummaryKorlap(12, 2026),
            UpdateSummaryKorlap2::class => new UpdateSummaryKorlap2(12, 2026),
            UpdateSummaryKorlapWeekly::class => new UpdateSummaryKorlapWeekly(12, 2026),
            UpdateSummaryJukirTitikTahun::class => new UpdateSummaryJukirTitikTahun(2026),
        ];

        foreach ($jobs as $jobClass => $instance) {
            $interfaces = class_implements($jobClass);
            $this->assertArrayHasKey(
                ShouldBeUniqueUntilProcessing::class,
                $interfaces,
                "{$jobClass} must implement ShouldBeUniqueUntilProcessing"
            );
            $this->assertSame(3, $instance->tries, "{$jobClass} tries must be 3");
            $this->assertSame(86400, $instance->uniqueFor, "{$jobClass} uniqueFor must be 86400");
        }
    }
}
