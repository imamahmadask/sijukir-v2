<?php

namespace Tests\Feature;

use App\Livewire\PajakParkir\PajakParkirEdit;
use App\Models\PajakParkir;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class PajakParkirTest extends TestCase
{
    public function test_index_page_does_not_contain_static_notification_card(): void
    {
        $user = User::factory()->make(['role' => 'admin']);

        $response = $this->actingAs($user)->get(route('pajak-parkir.index'));

        $response->assertOk();
        $response->assertDontSee('Alert Notifikasi Flash Message');
    }

    public function test_edit_updates_and_redirects_to_detail_page_with_toast_notification(): void
    {
        $user = User::factory()->make(['role' => 'admin']);
        $this->actingAs($user);

        $pajakParkir = PajakParkir::query()->first();

        if (! $pajakParkir) {
            $pajakParkir = PajakParkir::create([
                'nama_objek' => 'Test Objek',
                'kecamatan' => 'Mataram',
                'alamat_objek' => 'Jl. Test No. 1',
                'latitude' => '-8.5833',
                'longitude' => '116.1167',
                'jenis_tarif' => 'Flat',
                'status_pengelolaan' => 'Perorangan',
            ]);
        }

        Livewire::test(PajakParkirEdit::class, ['id' => $pajakParkir->id])
            ->set('nama_objek', 'Objek Pajak Updated')
            ->set('kecamatan', 'Mataram')
            ->set('alamat_objek', 'Jl. Test No. 1')
            ->set('coordinate', '-8.5833, 116.1167')
            ->set('jenis_tarif', 'Flat')
            ->set('status_pengelolaan', 'Perorangan')
            ->call('update')
            ->assertRedirect(route('pajak-parkir.detail', $pajakParkir->id))
            ->assertSessionHas('success', 'Data Pajak Parkir berhasil diperbarui.');
    }
}
