<?php

namespace Tests\Feature;

use App\Livewire\Notifikasi\NotifikasiIndex;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class NotifikasiIndexTest extends TestCase
{
    /**
     * Test NotifikasiIndex renders TJU, TKP, and Total revenue cards.
     */
    public function test_notifikasi_index_renders_tju_and_tkp_cards(): void
    {
        $user = User::factory()->make(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(NotifikasiIndex::class)
            ->assertStatus(200)
            ->assertSee('Pendapatan TJU')
            ->assertSee('Pendapatan TKP')
            ->assertSee('Total Pendapatan')
            ->assertSee('Vol Trx 1.000 (R2)')
            ->assertSee('Vol Trx 2.000 (R4)');
    }

    /**
     * Test NotifikasiIndex rekap calculation includes TJU, TKP, and Total statistics.
     */
    public function test_notifikasi_index_rekap_structure()
    {
        $component = new NotifikasiIndex;
        $component->mount();
        $component->render();

        $this->assertArrayHasKey('jml_tju', $component->rekap);
        $this->assertArrayHasKey('count_tju', $component->rekap);
        $this->assertArrayHasKey('jml_tkp', $component->rekap);
        $this->assertArrayHasKey('count_tkp', $component->rekap);
        $this->assertArrayHasKey('jml_total', $component->rekap);
        $this->assertArrayHasKey('count_total', $component->rekap);
        $this->assertEquals(
            $component->rekap['jml_tju'] + $component->rekap['jml_tkp'],
            $component->rekap['jml_total']
        );
        $this->assertEquals(
            $component->rekap['count_tju'] + $component->rekap['count_tkp'],
            $component->rekap['count_total']
        );
    }

    /**
     * Test Notifikasi page can be rendered for authenticated user.
     */
    public function test_notifikasi_page_can_be_rendered(): void
    {
        $user = User::factory()->make(['role' => 'admin']);

        $response = $this->actingAs($user)->get(route('notifikasi'));

        $response->assertOk();
        $response->assertSee('Notifikasi Transaksi');
    }
}
