<?php

namespace App\Livewire\Korlap;

use App\Models\Korlap;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditKorlap extends Component
{
    use WithFileUploads;

    public $korlapId;

    public $nama;

    public $nik;

    public $alamat;

    public $telepon;

    public $foto;

    public $status;

    public function render()
    {
        return view('livewire.korlap.edit-korlap');
    }

    protected $listeners = [
        'getKorlap' => 'showKorlap',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected function rules()
    {
        return [
            'nama' => 'required',
            'nik' => 'required|numeric|min:16',
            'alamat' => 'required',
            'telepon' => 'required|numeric',
            'status' => 'required',
        ];
    }

    public function showKorlap($korlap)
    {

        $this->korlapId = $korlap['id'];
        $this->nama = $korlap['nama'];
        $this->nik = $korlap['nik'];
        $this->alamat = $korlap['alamat'];
        $this->telepon = $korlap['telepon'];
        $this->status = $korlap['status'];
        $this->foto = $korlap['foto'];

    }

    public function editKorlap()
    {
        $this->validate();

        if ($this->korlapId) {
            $korlap = Korlap::find($this->korlapId);

            // setting nama file foto korlap
            if ($this->foto == $korlap->foto) {
                $file_foto = $korlap->foto;
            } else {
                $nama_foto = $this->nama.'_'.'.'.$this->foto->extension();
                $file_foto = $this->foto->storeAs('foto_jukir', $nama_foto, 'public');
            }

            $korlap->update([
                'nama' => $this->nama,
                'nik' => $this->nik,
                'alamat' => $this->alamat,
                'telepon' => $this->telepon,
                'status' => $this->status,
                'foto' => $file_foto,

            ]);

            $this->dispatch('korlapEdited');

            $this->clearForm();

            $this->dispatch('korlap-edited');
        }
    }

    public function clearForm()
    {
        $this->nama = '';
        $this->nik = '';
        $this->alamat = '';
        $this->telepon = '';
        $this->foto = '';
        $this->status = '';
    }
}
