<?php

namespace App\Livewire\Lokasi;

use App\Models\Lokasi;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Titik Lokasi Parkir')]
class LokasiDetail extends Component
{
    public $lokasi;

    public $kordinat;

    public function mount(?Lokasi $lokasi = null)
    {
        if ($lokasi && $lokasi->exists) {
            $this->lokasi = $lokasi;
            $this->kordinat = [
                0 => $lokasi->kord_lat,
                1 => $lokasi->kord_long,
                2 => $lokasi->titik_parkir,
                3 => $lokasi->lokasi_parkir,
                4 => $lokasi->google_maps,
            ];
        }
    }

    public function render()
    {
        return view('livewire.lokasi.lokasi-detail');
    }

    public function detailLokasi(Lokasi $lokasi)
    {
        $this->lokasi = $lokasi;

        $this->kordinat = [
            0 => $lokasi->kord_lat,
            1 => $lokasi->kord_long,
            2 => $lokasi->titik_parkir,
            3 => $lokasi->lokasi_parkir,
            4 => $lokasi->google_maps,
        ];

        return view('lokasi', [
            'lokasi' => $this->lokasi,
            'kordinat' => $this->kordinat,
        ]);
    }
}
