<?php

namespace App\Livewire\Korlap;

use App\Models\Korlap;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Koordinator Lapangan')]
class KorlapDetail extends Component
{
    public $korlapId;

    public $nama;

    public $nik;

    public $alamat;

    public $telepon;

    public $status;

    public $foto;

    public $created_by;

    public $edited_by;

    public $created_at;

    public $updated_at;

    public $korlap;

    public function mount(?Korlap $korlap = null)
    {
        if ($korlap && $korlap->exists) {
            $this->korlap = $korlap;
        }
    }

    public function render()
    {
        return view('livewire.korlap.korlap-detail');
    }

    protected $listeners = [
        'detailKorlap' => 'showKorlap',
    ];

    public function detailKorlap(Korlap $korlap)
    {
        $this->korlap = $korlap;

        return view('korlap', ['korlap' => $this->korlap]);
    }
}
