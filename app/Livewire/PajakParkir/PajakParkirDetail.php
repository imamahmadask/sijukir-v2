<?php

namespace App\Livewire\PajakParkir;

use App\Models\PajakParkir;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Objek Pajak Parkir')]
class PajakParkirDetail extends Component
{
    public $pajakParkir;

    public function mount($id)
    {
        $this->pajakParkir = PajakParkir::findOrFail($id);
    }

    public function detailPajakParkir($id)
    {
        return redirect()->route('pajak-parkir.detail', $id);
    }

    public function render()
    {
        return view('livewire.pajak-parkir.pajak-parkir-detail', [
            'pajakParkir' => $this->pajakParkir,
            'kordinat' => [
                $this->pajakParkir->latitude,
                $this->pajakParkir->longitude,
                $this->pajakParkir->nama_objek,
                $this->pajakParkir->kecamatan,
                $this->pajakParkir->alamat_objek,
                $this->pajakParkir->link_google_maps],
        ]);
    }
}
