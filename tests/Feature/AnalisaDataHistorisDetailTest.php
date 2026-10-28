<?php

namespace Tests\Feature;

use App\Livewire\Analisa\AnalisaDataHistoris;
use App\Livewire\Analisa\AnalisaDataHistorisDetail;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class AnalisaDataHistorisDetailTest extends TestCase
{
    public function test_analisa_historis_detail_page_can_be_rendered(): void
    {
        $user = User::factory()->make(['role' => 'admin']);

        $response = $this->actingAs($user)->get(route('analisa.historis.detail', [
            'tahun' => 2026,
            'tipe' => 'jukir_terdaftar',
        ]));

        $response->assertOk();
    }

    public function test_analisa_historis_detail_component_switches_types_and_filters(): void
    {
        Livewire::test(AnalisaDataHistorisDetail::class, ['tahun' => 2026, 'tipe' => 'jukir_terdaftar'])
            ->assertStatus(200)
            ->assertSet('tipe', 'jukir_terdaftar')
            ->call('setTipe', 'titik_baru')
            ->assertSet('tipe', 'titik_baru')
            ->set('search', 'Pasar')
            ->assertSet('search', 'Pasar')
            ->call('resetFilter')
            ->assertSet('search', '');
    }

    public function test_analisa_capaian_redirects_to_analisa_historis(): void
    {
        $user = User::factory()->make(['role' => 'admin']);

        $this->actingAs($user)
            ->get(route('analisa.capaian'))
            ->assertRedirect(route('analisa.historis'));
    }

    public function test_analisa_data_historis_component_filters_jenis_and_restricts_force_sync(): void
    {
        $operator = User::factory()->make(['role' => 'operator']);

        Livewire::actingAs($operator)
            ->test(AnalisaDataHistoris::class)
            ->assertStatus(200)
            ->assertSet('jenis', 'total')
            ->set('jenis', 'non_tunai')
            ->assertSet('jenis', 'non_tunai')
            ->set('jenis', 'invalid_jenis')
            ->assertSet('jenis', 'total')
            ->call('forceSync')
            ->assertForbidden();
    }
}
