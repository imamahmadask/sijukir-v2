<?php

namespace App\Livewire\Lokasi;

use App\Models\Lokasi;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Titik Lokasi Parkir')]
class LokasiDetail extends Component
{
    public Lokasi $lokasi;

    public array $kordinat = [];

    public function mount(Lokasi $lokasi): void
    {
        $this->lokasi = $lokasi->loadMissing([
            'area',
            'kelurahan',
            'korlap',
            'jukir.merchant',
            'jukir.jukir_pembantu',
        ]);

        $this->kordinat = [
            0 => $lokasi->kord_lat,
            1 => $lokasi->kord_long,
            2 => $lokasi->titik_parkir,
            3 => $lokasi->lokasi_parkir,
            4 => $lokasi->google_maps,
        ];
    }

    public function render(): View
    {
        return view('livewire.lokasi.lokasi-detail');
    }
}
