<?php

namespace Tests\Feature;

use App\Exports\AnalisaRekapKorlapTahunExport;
use App\Livewire\Analisa\AnalisaRekapKorlapTahun;
use App\Models\SummaryKorlap;
use App\Services\KorlapScoreService;
use Livewire\Livewire;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Writer;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Tests\TestCase;

class AnalisaRekapKorlapTahunTest extends TestCase
{
    public function test_default_loads_full_year_january_to_december(): void
    {
        $currentYear = (int) date('Y');

        $test = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->assertStatus(200)
            ->assertSet('tahun', $currentYear)
            ->assertSet('bulanMulai', 1)
            ->assertSet('bulanAkhir', 12)
            ->assertSee("Januari - Desember {$currentYear}")
            ->assertSee('12 Bulan')
            ->assertSee('Export Excel')
            ->assertDontSee('Reset ke 1 Tahun (Jan - Des)');

        $this->assertEquals(range(1, 12), $test->viewData('months'));
        $this->assertTrue($test->viewData('isFullYear'));
        $this->assertEquals("Januari - Desember {$currentYear}", $test->viewData('periodeLabel'));
        $this->assertEquals("Total {$currentYear}", $test->viewData('totalColLabel'));
    }

    public function test_month_range_filter_august_to_october_filters_months_and_recalculates_totals(): void
    {
        $fullYearTest = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026);
        $fullYearSummaries = $fullYearTest->viewData('processedSummaries');

        $test = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026)
            ->set('bulanMulai', 8)
            ->set('bulanAkhir', 10)
            ->assertStatus(200)
            ->assertSee('Agustus - Oktober 2026')
            ->assertSee('3 Bulan')
            ->assertSee('Total Agt-Okt')
            ->assertSee('Reset ke 1 Tahun (Jan - Des)');

        $this->assertEquals([8, 9, 10], $test->viewData('months'));
        $this->assertFalse($test->viewData('isFullYear'));
        $this->assertEquals('Agustus - Oktober 2026', $test->viewData('periodeLabel'));
        $this->assertEquals('Total Agt-Okt', $test->viewData('totalColLabel'));

        $processedSummaries = $test->viewData('processedSummaries');
        $this->assertNotEmpty($processedSummaries);
        $benchmarks = KorlapScoreService::getPeriodBenchmarks(2026, 8, 10);
        $this->assertSame($benchmarks['max_total_jukir'], $test->viewData('maxTotalJukir'));

        $previousScore = null;
        $foundDifferenceFromFullYear = false;

        foreach ($processedSummaries as $korlapId => $summary) {
            $monthsInRecords = $summary['data']->pluck('bulan')->unique()->values()->all();
            foreach ($monthsInRecords as $m) {
                $this->assertGreaterThanOrEqual(8, $m);
                $this->assertLessThanOrEqual(10, $m);
            }

            $expectedJukirSum = (int) SummaryKorlap::where('tahun', 2026)
                ->where('korlap_id', $korlapId)
                ->whereBetween('bulan', [8, 10])
                ->sum('jml_jukir');

            $this->assertEquals($expectedJukirSum, $summary['total_jukir']);
            $this->assertArrayHasKey('skor_mutu', $summary);
            $this->assertArrayHasKey('skor_beban', $summary);
            $this->assertArrayHasKey('skor_akhir', $summary);
            $this->assertArrayHasKey('monthly_scores', $summary);
            $this->assertEquals([8, 9, 10], array_keys($summary['monthly_scores']));

            $this->assertGreaterThanOrEqual(0.0, $summary['skor_mutu']);
            $this->assertLessThanOrEqual(9.0, $summary['skor_mutu']);
            $this->assertGreaterThanOrEqual(0.0, $summary['skor_beban']);
            $this->assertLessThanOrEqual(9.0, $summary['skor_beban']);
            $this->assertGreaterThanOrEqual(0.0, $summary['skor_akhir']);
            $this->assertLessThanOrEqual(9.0, $summary['skor_akhir']);

            $expectedPeriodScores = KorlapScoreService::calculateAll(
                $summary['total_hijau'],
                $summary['total_kuning'],
                $summary['total_jukir'],
                $benchmarks['max_total_jukir']
            );
            $this->assertEqualsWithDelta($expectedPeriodScores['skor_mutu'], $summary['skor_mutu'], 0.0001);
            $this->assertEqualsWithDelta($expectedPeriodScores['skor_beban'], $summary['skor_beban'], 0.0001);
            $this->assertEqualsWithDelta($expectedPeriodScores['skor_akhir'], $summary['skor_akhir'], 0.0001);

            foreach ([8, 9, 10] as $m) {
                $this->assertArrayHasKey('skor_mutu', $summary['monthly_scores'][$m]);
                $this->assertArrayHasKey('skor_beban', $summary['monthly_scores'][$m]);
                $this->assertArrayHasKey('skor_akhir', $summary['monthly_scores'][$m]);
                $this->assertLessThanOrEqual(9.0, $summary['monthly_scores'][$m]['skor_akhir']);
            }

            if (isset($fullYearSummaries[$korlapId]) && $fullYearSummaries[$korlapId]['total_jukir'] !== $summary['total_jukir']) {
                $foundDifferenceFromFullYear = true;
            }

            if ($previousScore !== null) {
                $this->assertLessThanOrEqual($previousScore, $summary['skor_akhir']);
            }
            $previousScore = $summary['skor_akhir'];
        }

        $this->assertTrue($foundDifferenceFromFullYear);
    }

    public function test_benchmarks_and_scores_are_invariant_under_filters(): void
    {
        $unfiltered = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026)
            ->set('bulanMulai', 8)
            ->set('bulanAkhir', 10);

        $expectedMaxTotal = $unfiltered->viewData('maxTotalJukir');
        $unfilteredSummaries = $unfiltered->viewData('processedSummaries');
        $this->assertNotEmpty($unfilteredSummaries);

        $filtered = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026)
            ->set('bulanMulai', 8)
            ->set('bulanAkhir', 10)
            ->set('filterStatus', 'ASN');

        $this->assertSame($expectedMaxTotal, $filtered->viewData('maxTotalJukir'));
        $filteredSummaries = $filtered->viewData('processedSummaries');
        $this->assertNotEmpty($filteredSummaries);

        foreach ($filteredSummaries as $korlapId => $summary) {
            $baseline = $unfilteredSummaries->get($korlapId);
            $this->assertNotNull($baseline);
            $this->assertEqualsWithDelta($baseline['skor_mutu'], $summary['skor_mutu'], 0.0001);
            $this->assertEqualsWithDelta($baseline['skor_beban'], $summary['skor_beban'], 0.0001);
            $this->assertEqualsWithDelta($baseline['skor_akhir'], $summary['skor_akhir'], 0.0001);

            foreach ([8, 9, 10] as $m) {
                $this->assertEqualsWithDelta($baseline['monthly_scores'][$m]['skor_beban'], $summary['monthly_scores'][$m]['skor_beban'], 0.0001);
                $this->assertEqualsWithDelta($baseline['monthly_scores'][$m]['skor_akhir'], $summary['monthly_scores'][$m]['skor_akhir'], 0.0001);
            }
        }
    }

    public function test_invalid_inverted_month_range_auto_adjusts(): void
    {
        $test = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('bulanMulai', 8)
            ->set('bulanAkhir', 10);

        $test->set('bulanAkhir', 5)
            ->assertSet('bulanMulai', 5)
            ->assertSet('bulanAkhir', 5);

        $this->assertEquals([5], $test->viewData('months'));

        $test->set('bulanMulai', 9)
            ->assertSet('bulanMulai', 9)
            ->assertSet('bulanAkhir', 9);

        $this->assertEquals([9], $test->viewData('months'));

        $test->set('bulanMulai', 0)
            ->assertSet('bulanMulai', 1);

        $test->set('bulanAkhir', 15)
            ->assertSet('bulanAkhir', 12);
    }

    public function test_reset_bulan_range_and_quick_presets(): void
    {
        $test = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->call('setPeriod', 'q3')
            ->assertSet('bulanMulai', 7)
            ->assertSet('bulanAkhir', 9)
            ->call('resetBulanRange')
            ->assertSet('bulanMulai', 1)
            ->assertSet('bulanAkhir', 12)
            ->assertDontSee('Reset ke 1 Tahun (Jan - Des)');

        $this->assertEquals(range(1, 12), $test->viewData('months'));
        $this->assertTrue($test->viewData('isFullYear'));
    }

    protected function loadSpreadsheetFromExport(AnalisaRekapKorlapTahunExport $export): Spreadsheet
    {
        $temporaryFile = app(Writer::class)->export($export, ExcelWriter::XLSX);

        try {
            return IOFactory::load($temporaryFile->getLocalPath());
        } finally {
            $temporaryFile->delete();
        }
    }

    public function test_export_excel_full_year_downloads_correct_workbook(): void
    {
        Excel::fake();

        $component = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026);
        $expectedCount = $component->viewData('processedSummaries')->count();

        $capturedExport = null;
        $component->call('exportExcel');

        Excel::assertDownloaded('analisa_tahunan_2026_Jan-Des.xlsx', function (AnalisaRekapKorlapTahunExport $export) use (&$capturedExport, $expectedCount): bool {
            $capturedExport = $export;
            $rows = $export->array();

            $this->assertCount(5 + $expectedCount, $rows);
            $this->assertCount(94, $rows[3]);
            $this->assertEquals('Jan', $rows[3][3]);
            $this->assertEquals('Des', $rows[3][80]);
            $this->assertEquals('Total 2026', $rows[3][87]);
            $this->assertEquals('Skor Mutu', $rows[3][91]);
            $this->assertEquals('Skor Beban', $rows[3][92]);
            $this->assertEquals('Skor Akhir', $rows[3][93]);

            $this->assertEquals(['Jukir', 'H (%)', 'K (%)', 'M (%)', 'Mutu', 'Beban', 'Skor'], array_slice($rows[4], 3, 7));

            return true;
        });

        $this->assertNotNull($capturedExport);
        $spreadsheet = $this->loadSpreadsheetFromExport($capturedExport);
        $sheet = $spreadsheet->getActiveSheet();

        $this->assertEquals('Rekap 2026', $sheet->getTitle());
        $this->assertContains('CN4:CN5', $sheet->getMergeCells());
        $this->assertContains('CO4:CO5', $sheet->getMergeCells());
        $this->assertContains('CP4:CP5', $sheet->getMergeCells());
        $this->assertStringContainsString('Januari - Desember 2026', (string) $sheet->getCell('A1')->getValue());
        $this->assertEquals(1, $sheet->getCell('A6')->getValue());
    }

    public function test_export_excel_month_range_with_filters_downloads_filtered_workbook(): void
    {
        Excel::fake();

        $component = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026)
            ->set('bulanMulai', 8)
            ->set('bulanAkhir', 10)
            ->set('filterStatus', 'ASN');
        $summaries = $component->viewData('processedSummaries');
        $this->assertNotEmpty($summaries);

        $capturedExport = null;
        $component->call('exportExcel');

        Excel::assertDownloaded('analisa_tahunan_2026_Agt-Okt_ASN.xlsx', function (AnalisaRekapKorlapTahunExport $export) use (&$capturedExport, $summaries): bool {
            $capturedExport = $export;
            $rows = $export->array();

            $this->assertCount(5 + $summaries->count(), $rows);
            $this->assertCount(31, $rows[3]);
            $this->assertEquals('Agt', $rows[3][3]);
            $this->assertEquals('Sep', $rows[3][10]);
            $this->assertEquals('Okt', $rows[3][17]);
            $this->assertEquals('Total Agt-Okt', $rows[3][24]);
            $this->assertEquals('Skor Mutu', $rows[3][28]);
            $this->assertEquals('Skor Beban', $rows[3][29]);
            $this->assertEquals('Skor Akhir', $rows[3][30]);
            $this->assertNotContains('Jan', $rows[3]);
            $this->assertNotContains('Des', $rows[3]);

            $firstKorlapId = $summaries->keys()->first();
            $firstSummary = $summaries->first();
            $expectedFirstJukir = (int) SummaryKorlap::where('tahun', 2026)
                ->where('korlap_id', $firstKorlapId)
                ->whereBetween('bulan', [8, 10])
                ->sum('jml_jukir');

            $this->assertEquals('ASN', $rows[5][2]);
            $this->assertEquals($expectedFirstJukir, $rows[5][24]);
            $this->assertEquals(round((float) $firstSummary['skor_mutu'], 2), $rows[5][28]);
            $this->assertEquals(round((float) $firstSummary['skor_beban'], 2), $rows[5][29]);
            $this->assertEquals(round((float) $firstSummary['skor_akhir'], 2), $rows[5][30]);

            foreach (array_slice($rows, 5) as $dataRow) {
                $this->assertEquals('ASN', $dataRow[2]);
            }

            return true;
        });

        $this->assertNotNull($capturedExport);
        $spreadsheet = $this->loadSpreadsheetFromExport($capturedExport);
        $sheet = $spreadsheet->getActiveSheet();

        $this->assertEquals('Rekap Agt-Okt 2026', $sheet->getTitle());
        $this->assertContains('AC4:AC5', $sheet->getMergeCells());
        $this->assertContains('AD4:AD5', $sheet->getMergeCells());
        $this->assertContains('AE4:AE5', $sheet->getMergeCells());
        $this->assertStringContainsString('Agustus - Oktober 2026', (string) $sheet->getCell('A1')->getValue());
        $this->assertStringContainsString('Status: ASN', (string) $sheet->getCell('A2')->getValue());
    }

    public function test_zero_merah_and_largest_remainder_percentages_sum_to_100_in_web_and_excel(): void
    {
        $fullYear = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026);

        $allSummaries = $fullYear->viewData('processedSummaries');
        $this->assertNotEmpty($allSummaries);

        $foundIsmawan = false;
        foreach ($allSummaries as $summary) {
            $totalSum = $summary['persen_hijau_bulat'] + $summary['persen_kuning_bulat'] + $summary['persen_merah_bulat'];
            $this->assertSame(100, $totalSum, "Total H+K+M for {$summary['korlap_nama']} should sum to 100%");

            if (stripos($summary['korlap_nama'], 'Ismawan Hadi') !== false) {
                $foundIsmawan = true;
                $this->assertSame(72, $summary['persen_hijau_bulat']);
                $this->assertSame(16, $summary['persen_kuning_bulat']);
                $this->assertSame(12, $summary['persen_merah_bulat']);
            }

            foreach ($summary['monthly_scores'] as $m => $mScore) {
                $mSum = $mScore['persen_hijau_bulat'] + $mScore['persen_kuning_bulat'] + $mScore['persen_merah_bulat'];
                if ($mScore['jml_jukir'] > 0) {
                    $this->assertSame(100, $mSum, "Month {$m} H+K+M for {$summary['korlap_nama']} should sum to 100%");
                } else {
                    $this->assertSame(0, $mSum);
                }
            }
        }
        $this->assertTrue($foundIsmawan);

        Excel::fake();
        $zeroComponent = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026)
            ->set('bulanMulai', 6)
            ->set('bulanAkhir', 9)
            ->set('search', 'Puji Hariadi')
            ->assertStatus(200)
            ->assertSee('78%')
            ->assertSee('22%')
            ->assertSee('0%')
            ->assertDontSee('0.00%');

        $zeroExport = null;
        $zeroComponent->call('exportExcel');
        Excel::assertDownloaded('analisa_tahunan_2026_Jun-Sep.xlsx', function (AnalisaRekapKorlapTahunExport $export) use (&$zeroExport): bool {
            $zeroExport = $export;

            return true;
        });

        $this->assertNotNull($zeroExport);
        $zeroSheet = $this->loadSpreadsheetFromExport($zeroExport)->getActiveSheet();

        $this->assertNotNull($zeroSheet->getCell('G6')->getValue());
        $this->assertEquals('0%', $zeroSheet->getCell('G6')->getFormattedValue());
        $this->assertEquals('78%', $zeroSheet->getCell('AG6')->getFormattedValue());
        $this->assertEquals('22%', $zeroSheet->getCell('AH6')->getFormattedValue());
        $this->assertNotNull($zeroSheet->getCell('AI6')->getValue());
        $this->assertEquals('0%', $zeroSheet->getCell('AI6')->getFormattedValue());

        Excel::fake();
        $roundedComponent = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026)
            ->set('bulanMulai', 5)
            ->set('bulanAkhir', 9)
            ->set('search', 'Puji Hariadi')
            ->assertStatus(200)
            ->assertSee('76%')
            ->assertSee('23%')
            ->assertSee('1%');

        $roundedExport = null;
        $roundedComponent->call('exportExcel');
        Excel::assertDownloaded('analisa_tahunan_2026_Mei-Sep.xlsx', function (AnalisaRekapKorlapTahunExport $export) use (&$roundedExport): bool {
            $roundedExport = $export;

            return true;
        });

        $this->assertNotNull($roundedExport);
        $roundedSheet = $this->loadSpreadsheetFromExport($roundedExport)->getActiveSheet();

        $this->assertEquals('76%', $roundedSheet->getCell('AN6')->getFormattedValue());
        $this->assertEquals('23%', $roundedSheet->getCell('AO6')->getFormattedValue());
        $this->assertNotNull($roundedSheet->getCell('AP6')->getValue());
        $this->assertEquals('1%', $roundedSheet->getCell('AP6')->getFormattedValue());

        $this->assertNotNull($roundedSheet->getCell('N6')->getValue());
        $this->assertEquals('0%', $roundedSheet->getCell('N6')->getFormattedValue());
    }

    public function test_mobile_responsive_layout_does_not_trap_table_height(): void
    {
        Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026)
            ->assertStatus(200)
            ->assertSee('analisa-tahun-root')
            ->assertSee('analisa-tahun-table-scroll')
            ->assertSee('Geser tabel ke kiri/kanan')
            ->assertDontSee('style="height: calc(100vh - 150px); overflow: hidden;"', false);
    }
}
