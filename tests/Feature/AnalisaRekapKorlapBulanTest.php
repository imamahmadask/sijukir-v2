<?php

namespace Tests\Feature;

use App\Livewire\Analisa\AnalisaRekapKorlapBulan;
use App\Livewire\Analisa\AnalisaRekapKorlapTahun;
use App\Models\Area;
use App\Models\User;
use App\Services\KorlapScoreService;
use Livewire\Livewire;
use Tests\TestCase;

class AnalisaRekapKorlapBulanTest extends TestCase
{
    public function test_renders_skor_mutu_skor_beban_and_skor_akhir_in_descending_order(): void
    {
        $expectedMaxJukir = KorlapScoreService::getMaxJukirForMonth(2026, 1);
        $this->assertGreaterThan(0, $expectedMaxJukir);

        $component = Livewire::test(AnalisaRekapKorlapBulan::class)
            ->set('bulan', '2026-01')
            ->assertStatus(200)
            ->assertSee('Skor Mutu')
            ->assertSee('Skor Beban')
            ->assertSee('Skor Akhir')
            ->assertSee('90% Skor Mutu')
            ->assertSee('10% Skor Beban Kerja')
            ->assertSee("{$expectedMaxJukir} Jukir");

        $this->assertSame($expectedMaxJukir, $component->viewData('maxJukir'));

        $data = $component->viewData('data');
        $this->assertNotEmpty($data);

        $previousScore = null;
        foreach ($data as $row) {
            $expected = KorlapScoreService::calculateAll(
                (int) $row->hijau,
                (int) $row->kuning,
                (int) $row->jml_jukir,
                $expectedMaxJukir
            );

            $this->assertEqualsWithDelta($expected['skor_mutu'], $row->skor_mutu, 0.0001);
            $this->assertEqualsWithDelta($expected['skor_beban'], $row->skor_beban, 0.0001);
            $this->assertEqualsWithDelta($expected['skor_akhir'], $row->skor_akhir, 0.0001);
            $this->assertGreaterThanOrEqual(0.0, $row->skor_akhir);
            $this->assertLessThanOrEqual(9.0, $row->skor_akhir);

            if ($previousScore !== null) {
                $this->assertLessThanOrEqual($previousScore, $row->skor_akhir);
            }
            $previousScore = $row->skor_akhir;
        }
    }

    public function test_max_jukir_benchmark_remains_unchanged_under_search_status_and_kecamatan_filters(): void
    {
        $unfiltered = Livewire::test(AnalisaRekapKorlapBulan::class)
            ->set('bulan', '2026-01');

        $expectedMaxJukir = $unfiltered->viewData('maxJukir');
        $allRows = $unfiltered->viewData('data');
        $this->assertNotEmpty($allRows);

        $targetRow = $allRows->first(fn ($row): bool => (int) $row->jml_jukir < $expectedMaxJukir);
        $this->assertNotNull($targetRow);

        $searched = Livewire::test(AnalisaRekapKorlapBulan::class)
            ->set('bulan', '2026-01')
            ->set('search', $targetRow->korlap);

        $this->assertSame($expectedMaxJukir, $searched->viewData('maxJukir'));
        $matchedRow = $searched->viewData('data')->firstWhere('korlap_id', $targetRow->korlap_id);
        $this->assertNotNull($matchedRow);
        $this->assertEqualsWithDelta($targetRow->skor_mutu, $matchedRow->skor_mutu, 0.0001);
        $this->assertEqualsWithDelta($targetRow->skor_beban, $matchedRow->skor_beban, 0.0001);
        $this->assertEqualsWithDelta($targetRow->skor_akhir, $matchedRow->skor_akhir, 0.0001);

        $statusFiltered = Livewire::test(AnalisaRekapKorlapBulan::class)
            ->set('bulan', '2026-01')
            ->set('filterStatus', $targetRow->status);

        $this->assertSame($expectedMaxJukir, $statusFiltered->viewData('maxJukir'));
        $statusMatchedRow = $statusFiltered->viewData('data')->firstWhere('korlap_id', $targetRow->korlap_id);
        $this->assertNotNull($statusMatchedRow);
        $this->assertEqualsWithDelta($targetRow->skor_beban, $statusMatchedRow->skor_beban, 0.0001);
        $this->assertEqualsWithDelta($targetRow->skor_akhir, $statusMatchedRow->skor_akhir, 0.0001);

        $kecamatanKode = Area::where('Kecamatan', $targetRow->wilayah)->value('kode');
        if ($kecamatanKode) {
            $kecFiltered = Livewire::test(AnalisaRekapKorlapBulan::class)
                ->set('bulan', '2026-01')
                ->set('filterKecamatan', $kecamatanKode);

            $this->assertSame($expectedMaxJukir, $kecFiltered->viewData('maxJukir'));
            $kecMatchedRow = $kecFiltered->viewData('data')->firstWhere('korlap_id', $targetRow->korlap_id);
            $this->assertNotNull($kecMatchedRow);
            $this->assertEqualsWithDelta($targetRow->skor_beban, $kecMatchedRow->skor_beban, 0.0001);
            $this->assertEqualsWithDelta($targetRow->skor_akhir, $kecMatchedRow->skor_akhir, 0.0001);
        }
    }

    public function test_cross_menu_parity_between_bulanan_and_single_month_tahunan(): void
    {
        $bulanan = Livewire::test(AnalisaRekapKorlapBulan::class)
            ->set('bulan', '2026-01');

        $bulananMaxJukir = $bulanan->viewData('maxJukir');
        $bulananRows = $bulanan->viewData('data')->keyBy('korlap_id');

        $tahunan = Livewire::test(AnalisaRekapKorlapTahun::class)
            ->set('tahun', 2026)
            ->set('bulanMulai', 1)
            ->set('bulanAkhir', 1);

        $tahunanMaxJukir = $tahunan->viewData('maxTotalJukir');
        $tahunanRows = $tahunan->viewData('processedSummaries');

        $this->assertSame($bulananMaxJukir, $tahunanMaxJukir);
        $this->assertNotEmpty($bulananRows);
        $this->assertCount($bulananRows->count(), $tahunanRows);

        foreach ($bulananRows as $korlapId => $bulananRow) {
            $this->assertTrue($tahunanRows->has($korlapId), "Korlap ID {$korlapId} missing in Tahunan");
            $tahunanRow = $tahunanRows->get($korlapId);

            $this->assertEqualsWithDelta($bulananRow->skor_mutu, $tahunanRow['skor_mutu'], 0.0001);
            $this->assertEqualsWithDelta($bulananRow->skor_beban, $tahunanRow['skor_beban'], 0.0001);
            $this->assertEqualsWithDelta($bulananRow->skor_akhir, $tahunanRow['skor_akhir'], 0.0001);

            $this->assertEqualsWithDelta($bulananRow->skor_mutu, $tahunanRow['monthly_scores'][1]['skor_mutu'], 0.0001);
            $this->assertEqualsWithDelta($bulananRow->skor_beban, $tahunanRow['monthly_scores'][1]['skor_beban'], 0.0001);
            $this->assertEqualsWithDelta($bulananRow->skor_akhir, $tahunanRow['monthly_scores'][1]['skor_akhir'], 0.0001);
        }
    }

    public function test_non_admin_cannot_lock_or_create_revision(): void
    {
        $viewer = User::factory()->make(['id' => 999, 'role' => 'user']);
        $this->actingAs($viewer);

        Livewire::test(AnalisaRekapKorlapBulan::class)
            ->set('bulan', '2026-01')
            ->call('lockBulan')
            ->assertForbidden();
    }
}
