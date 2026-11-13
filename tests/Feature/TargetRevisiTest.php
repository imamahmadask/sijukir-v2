<?php

namespace Tests\Feature;

use App\Livewire\Dashboard\KinerjaRetribusi;
use App\Models\Target;
use App\Models\TargetKategori;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class TargetRevisiTest extends TestCase
{
    public function test_target_model_attributes_and_revisi_detection(): void
    {
        $target = new Target([
            'tahun' => 2026,
            'target' => 2000000000,
            'target_awal' => 1500000000,
            'pencapaian' => 1200000000,
            'penangguhan_year_before' => 50000000,
            'penangguhan_year_after' => 0,
        ]);

        $this->assertTrue($target->is_perubahan);
        $this->assertEquals(1500000000, $target->target_awal);
        $this->assertEquals(1250000000, $target->pencapaian_adjusted);
        $this->assertEquals(-250000000, $target->selisih_awal);
        $this->assertEquals(83.33, $target->persentase_awal);

        // When target equals target_awal, is_perubahan is false
        $targetNoChange = new Target([
            'tahun' => 2026,
            'target' => 1500000000,
            'target_awal' => 1500000000,
        ]);
        $this->assertFalse($targetNoChange->is_perubahan);
    }

    public function test_target_kategori_model_target_awal_fallback(): void
    {
        $tk = new TargetKategori([
            'tahun' => 2026,
            'kategori' => 'TJU',
            'target' => 500000000,
        ]);

        $this->assertEquals(500000000, $tk->target_awal);
    }

    public function test_kinerja_retribusi_modal_requires_admin(): void
    {
        $operator = User::factory()->make(['role' => 'operator']);

        Livewire::actingAs($operator)
            ->test(KinerjaRetribusi::class, ['tahun' => 2026])
            ->call('openModalTarget')
            ->assertForbidden();

        Livewire::actingAs($operator)
            ->test(KinerjaRetribusi::class, ['tahun' => 2026])
            ->call('saveTargetPerubahan')
            ->assertForbidden();
    }

    public function test_admin_can_open_and_adjust_target_modal(): void
    {
        $admin = User::factory()->make(['role' => 'admin']);

        Livewire::actingAs($admin)
            ->test(KinerjaRetribusi::class, ['tahun' => 2026])
            ->assertSet('showModalTarget', false)
            ->call('openModalTarget')
            ->assertSet('showModalTarget', true)
            ->call('closeModalTarget')
            ->assertSet('showModalTarget', false);
    }
}
