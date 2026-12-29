<?php

namespace Tests\Feature;

use App\Livewire\Analisa\AnalisaJukirPerKorlap;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class AnalisaJukirPerKorlapTest extends TestCase
{
    use DatabaseTransactions;

    public function test_mobile_view_displays_setoran_and_kurang_setor_in_collapsed_row(): void
    {
        $sample = DB::table('summary_jukir_month')
            ->join('jukirs', 'jukirs.id', '=', 'summary_jukir_month.jukir_id')
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->where('jukirs.status', 'Non-Tunai')
            ->where('summary_jukir_month.ket_jukir', 'Active')
            ->where('summary_jukir_month.kurang_setor', '<', 0)
            ->where('summary_jukir_month.non_tunai', '>', 0)
            ->select(
                'lokasis.korlap_id',
                'summary_jukir_month.tahun',
                'summary_jukir_month.bulan',
                'jukirs.id as jukir_id',
                'jukirs.nama_jukir',
                'summary_jukir_month.non_tunai',
                'summary_jukir_month.kurang_setor'
            )
            ->first();

        $this->assertNotNull($sample, 'Expected at least one active Non-Tunai jukir with partial deposit in summary_jukir_month.');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $bulan = sprintf('%04d-%02d', (int) $sample->tahun, (int) $sample->bulan);
        $expectedSetoran = 'Rp. '.number_format($sample->non_tunai);
        $expectedKurangSetor = 'Rp. '.number_format($sample->kurang_setor);

        $component = Livewire::test(AnalisaJukirPerKorlap::class)
            ->set('filterKorlap', $sample->korlap_id)
            ->set('bulan', $bulan)
            ->assertStatus(200)
            ->assertSee('List Data Jukir')
            ->assertSee('Buka Semua')
            ->assertSee('Setoran Bulan')
            ->assertSee('Ketuk baris untuk detail')
            ->assertSee('Capaian Setoran')
            ->assertSee($sample->nama_jukir);

        $html = $component->html();

        $marker = 'wire:key="jukir-acc-'.$sample->jukir_id.'"';
        $rowStart = strpos($html, $marker);
        $this->assertNotFalse($rowStart, 'Expected mobile accordion row for sampled jukir.');

        $detailStart = strpos($html, 'x-show="open"', $rowStart);
        $this->assertNotFalse($detailStart, 'Expected collapsible detail section inside mobile accordion row.');

        $collapsedHeaderHtml = substr($html, $rowStart, $detailStart - $rowStart);

        $this->assertStringContainsString($expectedSetoran, $collapsedHeaderHtml);
        $this->assertStringContainsString($expectedKurangSetor, $collapsedHeaderHtml);
    }
}
