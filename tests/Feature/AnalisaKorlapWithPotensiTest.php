<?php

namespace Tests\Feature;

use App\Livewire\Analisa\AnalisaKorlapWithPotensi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class AnalisaKorlapWithPotensiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_component_supports_period_modes_filters_and_safe_sorting(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        Livewire::test(AnalisaKorlapWithPotensi::class)
            ->assertStatus(200)
            ->set('bulan', 'range')
            ->set('bulanMulai', 8)
            ->set('bulanAkhir', 3)
            ->assertSet('bulanMulai', 3)
            ->assertSet('bulanAkhir', 3)
            ->set('bulanMulai', 9)
            ->assertSet('bulanAkhir', 9)
            ->set('filterStatus', 'INVALID')
            ->assertSet('filterStatus', '')
            ->set('filterStatus', 'ASN')
            ->assertSet('filterStatus', 'ASN')
            ->set('filterCapaian', 'tercapai')
            ->assertSet('filterCapaian', 'tercapai')
            ->call('setCapaianFilter', 'tercapai')
            ->assertSet('filterCapaian', '')
            ->set('sortBy', 'malicious_sql_column')
            ->assertSet('sortBy', 'ach')
            ->call('sortByColumn', 'korlap')
            ->assertSet('sortBy', 'korlap')
            ->assertSet('sortDir', 'asc')
            ->call('toggleSortDir')
            ->assertSet('sortDir', 'desc')
            ->set('search', 'Budi')
            ->call('clearSearch')
            ->assertSet('search', '')
            ->call('resetFilters')
            ->assertSet('filterKecamatan', '')
            ->assertSet('filterStatus', '')
            ->assertSet('filterCapaian', '')
            ->assertSet('sortBy', 'ach')
            ->assertSet('sortDir', 'desc');
    }
}
