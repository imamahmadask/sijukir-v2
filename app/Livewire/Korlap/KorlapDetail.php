<?php

namespace App\Livewire\Korlap;

use App\Models\Korlap;
use Livewire\Attributes\On;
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

    public $korlapUpdate = false;

    public function mount(?Korlap $korlap = null)
    {
        if ($korlap && $korlap->exists) {
            $this->korlap = $korlap;
        }
    }

    public function getKorlap($id)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->korlapUpdate = true;
        $korlap = Korlap::find($id);
        $this->dispatch('getKorlap', $korlap);
    }

    #[On('korlapEdited')]
    public function refreshKorlap(): void
    {
        $this->korlapUpdate = false;
        if ($this->korlap) {
            $this->korlap->refresh();
        }
    }

    public function render()
    {
        return view('livewire.korlap.korlap-detail');
    }

    #[On('detailKorlap')]
    public function detailKorlap(Korlap $korlap)
    {
        $this->korlap = $korlap;
    }
}
