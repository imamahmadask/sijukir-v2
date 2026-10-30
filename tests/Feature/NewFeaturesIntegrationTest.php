<?php

namespace Tests\Feature;

use App\Http\Controllers\WelcomeController;
use App\Livewire\Analisa\AnalisaTotalJukir;
use App\Livewire\Analisa\DeteksiAnomali;
use App\Livewire\Analisa\PetaAnalisa;
use App\Livewire\Dashboard\ProyeksiAkhirTahun;
use App\Livewire\DashboardIndex;
use App\Livewire\GlobalSearch;
use App\Models\User;
use App\Services\AnomalyDetectionService;
use App\Services\DashboardMetricsService;
use App\Services\JukirComplianceScoreService;
use App\Services\RevenueProjectionService;
use App\Support\ComplianceBadge;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Livewire\Livewire;
use Tests\TestCase;

class NewFeaturesIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::firstOrCreate(
            ['email' => 'admin_test@mataram.go.id'],
            [
                'name' => 'Admin Test',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );
    }

    public function test_dashboard_metrics_service_returns_valid_structure(): void
    {
        $service = app(DashboardMetricsService::class);
        $dashboard = $service->getDashboard(2026);

        $this->assertIsArray($dashboard);
        $this->assertArrayHasKey('target', $dashboard);
        $this->assertArrayHasKey('total', $dashboard);
        $this->assertArrayHasKey('persentase', $dashboard);
        $this->assertArrayHasKey('nonTunai', $dashboard);
        $this->assertArrayHasKey('tunai', $dashboard);
    }

    public function test_revenue_projection_service_computes_projections(): void
    {
        $service = app(RevenueProjectionService::class);
        $projection = $service->getProjection(2026);

        $this->assertIsArray($projection);
        $this->assertArrayHasKey('proyeksi_run_rate', $projection);
        $this->assertArrayHasKey('proyeksi_musiman', $projection);
        $this->assertArrayHasKey('gap', $projection);
        $this->assertGreaterThanOrEqual(0, $projection['proyeksi_run_rate']);
    }

    public function test_anomaly_detection_service_detects_and_categorizes_rules(): void
    {
        $service = app(AnomalyDetectionService::class);
        $anomalies = $service->getAnomalies();

        $this->assertIsArray($anomalies);
        $this->assertArrayHasKey('counts', $anomalies);
        $this->assertArrayHasKey('anomalies', $anomalies);
        $this->assertArrayHasKey('window', $anomalies);
        $this->assertArrayHasKey('stop_paying', $anomalies['counts']);
        $this->assertArrayHasKey('chronic', $anomalies['counts']);
        $this->assertArrayHasKey('drop_50', $anomalies['counts']);
    }

    public function test_compliance_badge_tier_mapping(): void
    {
        $this->assertEquals(ComplianceBadge::Platinum, ComplianceBadge::fromScore(105.0));
        $this->assertEquals(ComplianceBadge::Platinum, ComplianceBadge::fromScore(100.0));
        $this->assertEquals(ComplianceBadge::Gold, ComplianceBadge::fromScore(95.0));
        $this->assertEquals(ComplianceBadge::Gold, ComplianceBadge::fromScore(80.0));
        $this->assertEquals(ComplianceBadge::Silver, ComplianceBadge::fromScore(75.0));
        $this->assertEquals(ComplianceBadge::Silver, ComplianceBadge::fromScore(60.0));
        $this->assertEquals(ComplianceBadge::Bronze, ComplianceBadge::fromScore(55.0));
        $this->assertEquals(ComplianceBadge::Bronze, ComplianceBadge::fromScore(40.0));
        $this->assertEquals(ComplianceBadge::Pembinaan, ComplianceBadge::fromScore(25.0));
        $this->assertEquals(ComplianceBadge::Pembinaan, ComplianceBadge::fromScore(0.0));
    }

    public function test_jukir_compliance_score_service_distribution(): void
    {
        $service = app(JukirComplianceScoreService::class);
        $distribution = $service->getDistribution(2026);

        $this->assertIsArray($distribution);
        $this->assertArrayHasKey('Platinum', $distribution);
        $this->assertArrayHasKey('Gold', $distribution);
        $this->assertArrayHasKey('Silver', $distribution);
        $this->assertArrayHasKey('Bronze', $distribution);
        $this->assertArrayHasKey('Pembinaan', $distribution);
    }

    public function test_global_search_component_renders_and_respects_privacy(): void
    {
        $this->actingAs($this->adminUser);

        $component = Livewire::test(GlobalSearch::class)
            ->assertStatus(200)
            ->call('openModal')
            ->assertSet('isOpen', true)
            ->set('query', 'Dashboard')
            ->assertSee('Dashboard Utama')
            ->set('query', 'analisa tahunan')
            ->assertSee('Analisa Tahunan Korlap')
            ->set('query', 'tahunan')
            ->assertSee('Analisa Tahunan Korlap');

        // Verify that searching for numeric patterns does not output NIK or phone numbers
        $component->set('query', '6471')
            ->assertDontSee('nik')
            ->assertDontSee('telepon');
    }

    public function test_deteksi_anomali_livewire_component_renders_and_filters(): void
    {
        $this->actingAs($this->adminUser);

        Livewire::test(DeteksiAnomali::class)
            ->assertStatus(200)
            ->assertSee('Deteksi Anomali &amp; Risiko Setoran', false)
            ->set('filterRule', 'stop_paying')
            ->assertStatus(200)
            ->call('refreshData')
            ->assertStatus(200);
    }

    public function test_analisa_total_jukir_combines_compliance_scores_and_icon_badges(): void
    {
        $this->actingAs($this->adminUser);

        // Verify route redirect from old skor URL to unified total jukir
        $this->get('/admin/analisa/skor-jukir')
            ->assertRedirect('/admin/analisa/total-jukir');

        // Test component rendering with compliance score column and icon badges
        Livewire::test(AnalisaTotalJukir::class)
            ->assertStatus(200)
            ->assertSee('Akumulasi Total &amp; Kepatuhan Jukir', false)
            ->assertSee('Kepatuhan')
            ->assertSee('💎')
            ->set('badgeFilter', 'platinum')
            ->assertStatus(200);
    }

    public function test_peta_analisa_livewire_component_renders(): void
    {
        $this->actingAs($this->adminUser);

        $test = Livewire::test(PetaAnalisa::class)
            ->assertStatus(200)
            ->assertSee('Peta GIS Analisa Wilayah &amp; Kepatuhan', false);

        $mapPayload = $test->viewData('mapPayload');
        $this->assertIsArray($mapPayload);
        $this->assertArrayHasKey('markers', $mapPayload);
        if (! empty($mapPayload['markers'])) {
            $this->assertArrayHasKey('merchant_name', $mapPayload['markers'][0]);
        }
    }

    public function test_dashboard_index_renders_with_subcomponents(): void
    {
        $this->actingAs($this->adminUser);

        Livewire::test(DashboardIndex::class, ['tahun' => 2026])
            ->assertStatus(200)
            ->assertSee('Dashboard Utama')
            ->assertSee('Update data terakhir:');
    }

    public function test_proyeksi_akhir_tahun_renders_modal_trigger_and_dialog(): void
    {
        $this->actingAs($this->adminUser);

        Livewire::test(ProyeksiAkhirTahun::class, ['tahun' => 2026])
            ->assertStatus(200)
            ->assertSee('Lihat Proyeksi')
            ->assertSee('Proyeksi &amp; Analisis Run-Rate Akhir Tahun', false)
            ->assertSee('Estimasi Penerimaan Final');
    }

    public function test_welcome_map_data_endpoint_supports_etag_304(): void
    {
        $controller = app(WelcomeController::class);
        $request = Request::create('/guest/map-data', 'GET');
        $response = $controller->mapData($request);

        $this->assertEquals(200, $response->getStatusCode());
        $etag = $response->headers->get('ETag');
        $this->assertNotEmpty($etag);

        // Second request with If-None-Match header should yield 304 Not Modified
        $requestWithEtag = Request::create('/guest/map-data', 'GET', [], [], [], [
            'HTTP_IF_NONE_MATCH' => $etag,
        ]);
        $cachedResponse = $controller->mapData($requestWithEtag);

        $this->assertEquals(304, $cachedResponse->getStatusCode());
    }
}
