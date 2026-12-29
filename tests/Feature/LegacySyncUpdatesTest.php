<?php

namespace Tests\Feature;

use App\Jobs\UpdatePotensiJukirPerMonth;
use App\Jobs\UpdateSummaryArea;
use App\Jobs\UpdateSummaryDay;
use App\Jobs\UpdateSummaryJukir;
use App\Jobs\UpdateSummaryJukirTitikTahun;
use App\Jobs\UpdateSummaryKategori;
use App\Jobs\UpdateSummaryKorlap;
use App\Jobs\UpdateSummaryKorlap2;
use App\Jobs\UpdateSummaryKorlapWeekly;
use App\Jobs\UpdateSummaryLombaKorlap;
use App\Jobs\UpdateSummaryMonth;
use App\Jobs\UpdateTarget;
use App\Livewire\Berlangganan\BerlanggananIndex;
use App\Livewire\Dashboard\DataCenter;
use App\Livewire\GlobalSearch;
use App\Livewire\Jukir\JukirIndex;
use App\Livewire\Lokasi\LokasiIndex;
use App\Livewire\Merchant\MerchantIndex;
use App\Livewire\Pengaduan\PengaduanIndex;
use App\Models\Target;
use App\Models\User;
use App\Services\DashboardMetricsService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use Tests\TestCase;

class LegacySyncUpdatesTest extends TestCase
{
    public function test_target_model_includes_dasar_hukum_in_fillable(): void
    {
        $target = new Target;

        $this->assertContains('dasar_hukum', $target->getFillable());
    }

    public function test_all_summary_and_target_jobs_implement_should_be_unique(): void
    {
        $jobs = [
            [new UpdatePotensiJukirPerMonth('BNTBS', 11, 2026), 'BNTBS-2026-11'],
            [new UpdateSummaryArea(2026, 11), '2026-11'],
            [new UpdateSummaryDay(2026, 11), '2026-11'],
            [new UpdateSummaryJukir(42, 11, 2026), '42-2026-11'],
            [new UpdateSummaryJukirTitikTahun(2026), '2026'],
            [new UpdateSummaryKategori(11, 2026), '2026-11'],
            [new UpdateSummaryKorlap(11, 2026), '2026-11'],
            [new UpdateSummaryKorlap2(11, 2026), '2026-11'],
            [new UpdateSummaryKorlapWeekly(11, 2026), '2026-11'],
            [new UpdateSummaryLombaKorlap(2026, 11), '2026-11'],
            [new UpdateSummaryMonth(2026, 11), '2026-11'],
            [new UpdateTarget(2026), '2026'],
        ];

        foreach ($jobs as [$job, $expectedUniqueId]) {
            $this->assertInstanceOf(ShouldBeUnique::class, $job);
            $this->assertInstanceOf(ShouldBeUniqueUntilProcessing::class, $job);
            $this->assertSame(86400, $job->uniqueFor);
            $this->assertSame($expectedUniqueId, $job->uniqueId());
        }
    }

    public function test_dashboard_metrics_service_returns_insidentil_pacing_and_dasar_hukum(): void
    {
        $year = (int) date('Y');
        Cache::forget("dashboard_metrics_{$year}");

        $service = app(DashboardMetricsService::class);
        $metrics = $service->getDashboard($year);

        $this->assertArrayHasKey('dasar_hukum', $metrics);
        $this->assertArrayHasKey('insidentil', $metrics);
        $this->assertArrayHasKey('is_current_year', $metrics);
        $this->assertArrayHasKey('ideal_pacing', $metrics);
        $this->assertArrayHasKey('actual_pacing', $metrics);
        $this->assertArrayHasKey('pacing_diff', $metrics);
        $this->assertTrue($metrics['is_current_year']);
        $this->assertGreaterThan(0, $metrics['ideal_pacing']);

        $topJukirs = $service->getTopJukirs($year, 10);
        $this->assertLessThanOrEqual(10, $topJukirs->count());
    }

    public function test_data_center_sanitizes_top_jukir_limit_to_allowed_values(): void
    {
        $admin = User::factory()->make(['id' => 1, 'role' => 'admin']);
        $this->actingAs($admin);

        Livewire::test(DataCenter::class, [
            'tahun' => (int) date('Y'),
            'bulan' => (int) date('m'),
        ])
            ->assertSet('limitTopJukir', 5)
            ->call('setLimitTopJukir', 10)
            ->assertSet('limitTopJukir', 10)
            ->call('setLimitTopJukir', 20)
            ->assertSet('limitTopJukir', 20)
            ->call('setLimitTopJukir', 99)
            ->assertSet('limitTopJukir', 5);
    }

    public function test_global_search_dispatches_search_results_updated_event(): void
    {
        $user = User::factory()->make(['id' => 1, 'role' => 'admin']);
        $this->actingAs($user);

        Livewire::test(GlobalSearch::class)
            ->call('openModal')
            ->assertSet('isOpen', true)
            ->assertSet('selectedIndex', 0)
            ->assertDispatched('search-results-updated')
            ->set('query', 'jukir')
            ->assertSet('selectedIndex', 0)
            ->assertDispatched('search-results-updated');
    }

    public function test_index_components_use_single_request_modal_ids_and_nonces(): void
    {
        $admin = User::factory()->make(['id' => 1, 'role' => 'admin']);
        $this->actingAs($admin);

        Livewire::test(JukirIndex::class)
            ->call('getJukir', 12)
            ->assertSet('jukirUpdate', true)
            ->assertSet('editJukirId', 12)
            ->assertSet('editNonce', 1)
            ->assertNotDispatched('getJukir');

        Livewire::test(LokasiIndex::class)
            ->call('getLokasi', 34)
            ->assertSet('lokasiUpdate', true)
            ->assertSet('editLokasiId', 34)
            ->assertSet('editLokasiNonce', 1)
            ->assertNotDispatched('getLokasi');

        Livewire::test(BerlanggananIndex::class)
            ->call('getBerlangganan', 56)
            ->assertSet('berlanggananUpdate', true)
            ->assertSet('editBerlanggananId', 56)
            ->assertSet('editBerlanggananNonce', 1)
            ->call('detailBerlangganan', 78)
            ->assertSet('berlanggananDetail', true)
            ->assertSet('detailBerlanggananId', 78)
            ->assertSet('detailBerlanggananNonce', 1);

        Livewire::test(MerchantIndex::class)
            ->call('getMerchant', 90)
            ->assertSet('merchantUpdate', true)
            ->assertSet('editMerchantId', 90)
            ->assertSet('editMerchantNonce', 1)
            ->call('detailMerchant', 91)
            ->assertSet('merchantDetail', true)
            ->assertSet('detailMerchantId', 91)
            ->assertSet('detailMerchantNonce', 1);

        Livewire::test(PengaduanIndex::class)
            ->call('getPengaduan', 101)
            ->assertSet('pengaduanUpdate', true)
            ->assertSet('editPengaduanId', 101)
            ->assertSet('editPengaduanNonce', 1)
            ->call('detailPengaduan', 102)
            ->assertSet('pengaduanDetail', true)
            ->assertSet('detailPengaduanId', 102)
            ->assertSet('detailPengaduanNonce', 1);
    }
}
