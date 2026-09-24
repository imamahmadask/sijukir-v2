<?php

namespace Tests\Feature;

use App\Livewire\Analisa\WidgetChartQrisMasyarakat;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class WidgetChartQrisMasyarakatTest extends TestCase
{
    /**
     * Test widget initializes with default filter 'semua'.
     */
    public function test_widget_initializes_with_default_filter_semua(): void
    {
        Livewire::test(WidgetChartQrisMasyarakat::class)
            ->assertStatus(200)
            ->assertSet('filterSender', 'semua')
            ->assertSee('Semua');
    }

    /**
     * Test yearly filter calculates data for previous years.
     */
    public function test_yearly_filter_calculates_data_for_previous_years(): void
    {
        $test = Livewire::test(WidgetChartQrisMasyarakat::class)
            ->set('periode', '1_tahun')
            ->set('tahun', 2023);

        $summary = $test->viewData('summary');
        $this->assertEquals('Tahun 2023', $summary['periodeLabel']);
        $this->assertArrayHasKey('totTrx', $summary);
        $this->assertArrayHasKey('totRp', $summary);
    }

    /**
     * Test custom date range filter calculates data correctly.
     */
    public function test_custom_date_range_filter_calculates_data(): void
    {
        $test = Livewire::test(WidgetChartQrisMasyarakat::class)
            ->call('setPeriode', 'kustom')
            ->set('startDate', '2025-01-01')
            ->set('endDate', '2025-01-15');

        $test->assertStatus(200);
        $test->assertSet('periode', 'kustom');

        $chartData = $test->viewData('chartData');
        $this->assertCount(15, $chartData['labels']); // 15 days
    }

    /**
     * Test year-over-year comparison mode.
     */
    public function test_year_over_year_comparison_mode(): void
    {
        $test = Livewire::test(WidgetChartQrisMasyarakat::class)
            ->call('setPeriode', '1_tahun')
            ->set('tahun', 2024)
            ->call('toggleComparing')
            ->set('tahunPembanding', 2023);

        $test->assertStatus(200);
        $test->assertSet('isComparing', true);

        $summary = $test->viewData('summary');
        $this->assertTrue($summary['isComparing']);
        $this->assertEquals(2024, $summary['year1']);
        $this->assertEquals(2023, $summary['year2']);
        $this->assertCount(12, $summary['comparisonMonthly']);

        $chartData = $test->viewData('chartData');
        $this->assertCount(12, $chartData['labels']);
        $this->assertCount(2, $chartData['datasets']); // Dataset Tahun 2024 & Tahun 2023
        $this->assertEquals('Tahun 2024', $chartData['datasets'][0]['label']);
        $this->assertEquals('Tahun 2023', $chartData['datasets'][1]['label']);
    }

    /**
     * Test switching period away from 1_tahun resets comparison mode.
     */
    public function test_switching_away_from_yearly_resets_comparison(): void
    {
        Livewire::test(WidgetChartQrisMasyarakat::class)
            ->call('setPeriode', '1_tahun')
            ->call('toggleComparing')
            ->assertSet('isComparing', true)
            ->call('setPeriode', '7_hari')
            ->assertSet('isComparing', false);
    }

    /**
     * Test QRIS analysis page can be rendered for authenticated user.
     */
    public function test_qris_analysis_page_can_be_rendered(): void
    {
        $user = User::factory()->make(['role' => 'admin']);

        $response = $this->actingAs($user)->get(route('analisa.qris-masyarakat'));

        $response->assertOk();
        $response->assertSee('Analisa QRIS');
    }
}
