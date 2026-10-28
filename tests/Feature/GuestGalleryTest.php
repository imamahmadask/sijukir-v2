<?php

namespace Tests\Feature;

use App\Livewire\Guest\GalleryIndex;
use Livewire\Livewire;
use Tests\TestCase;

class GuestGalleryTest extends TestCase
{
    public function test_guest_gallery_page_can_be_rendered(): void
    {
        $response = $this->get(route('guestGallery'));
        $response->assertOk();
    }

    public function test_guest_gallery_component_initializes_and_filters(): void
    {
        Livewire::test(GalleryIndex::class)
            ->assertStatus(200)
            ->set('search', 'Aksesoris')
            ->assertSet('search', 'Aksesoris')
            ->call('setFilter', 'Sosialisasi')
            ->assertSet('filter', 'Sosialisasi')
            ->call('resetFilter')
            ->assertSet('filter', '')
            ->assertSet('search', '');
    }
}
