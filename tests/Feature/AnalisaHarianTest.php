<?php

namespace Tests\Feature;

use App\Livewire\Analisa\AnalisaHarian;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class AnalisaHarianTest extends TestCase
{
    public function test_analisa_harian_page_can_be_rendered(): void
    {
        $user = User::factory()->make(['role' => 'admin']);

        $response = $this->actingAs($user)->get(route('analisa.harian'));
        $response->assertOk();
    }

    public function test_analisa_harian_component_initializes(): void
    {
        Livewire::test(AnalisaHarian::class)
            ->assertStatus(200)
            ->assertSet('periode', '30_hari')
            ->call('setPeriode', '7_hari')
            ->assertSet('periode', '7_hari')
            ->call('toggleHideEmptyDays')
            ->assertSet('hideEmptyDays', true);
    }
}
