<?php

namespace Tests\Feature;

use Tests\TestCase;

class WelcomeMapFilterTest extends TestCase
{
    public function test_homepage_renders_map_filter_controls_and_scripts(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('id="filter-tipe"', false)
            ->assertSee('id="filter-jenis-lokasi"', false)
            ->assertSee('value="TJU"', false)
            ->assertSee('value="TKP"', false)
            ->assertSee('id="filter-kategori"', false)
            ->assertSee('id="filter-kecamatan"', false)
            ->assertSee('id="filter-jalan"', false)
            ->assertSee('id="map-search-input"', false)
            ->assertSee('id="map-filter-summary"', false)
            ->assertSee('id="btn-reset-filter"', false)
            ->assertSee('locationsData', false)
            ->assertSee('initMapFilters', false)
            ->assertSee('normalizeText', false);
    }

    public function test_homepage_does_not_embed_google_maps_and_renders_about_leaflet_map(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertDontSee('google.com/maps/embed', false)
            ->assertDontSee('maps.googleapis.com', false)
            ->assertSee('id="about-map"', false)
            ->assertSee('initAboutLeafletMap', false);
    }
}
