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
        $component = Livewire::test(AnalisaHarian::class)
            ->assertStatus(200)
            ->assertSet('periode', '30_hari')
            ->assertSee('max-md:max-w-none', false)
            ->assertSee('max-md:overflow-visible', false)
            ->assertSee('Total / Rerata')
            ->call('setPeriode', '7_hari')
            ->assertSet('periode', '7_hari')
            ->call('toggleHideEmptyDays')
            ->assertSet('hideEmptyDays', true);

        $dailyRecords = $component->viewData('dailyRecords');
        $first = collect($dailyRecords)->first();
        $this->assertNotNull($first);

        $component
            ->assertSee($first['hari'].', '.$first['short_label'])
            ->assertSee($first['label'])
            ->assertSee($first['tanggal']);
    }
}
