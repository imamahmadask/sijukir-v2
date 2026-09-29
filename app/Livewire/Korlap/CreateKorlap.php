<?php

namespace App\Livewire\Korlap;

use App\Models\Korlap;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateKorlap extends Component
{
    use WithFileUploads;

    public $nama;

    public $nik;

    public $alamat;

    public $telepon;

    public $foto;

    public $status;

    public function render()
    {
        return view('livewire.korlap.create-korlap');
    }

    // rules untuk validasi form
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

    // realtime validation form
    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function addKorlap()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->validate();

        // Setting insert foto Jukir
        $file_foto = $this->foto->store('foto_korlap', 'public');

        Korlap::create([
            'nama' => $this->nama,
            'nik' => $this->nik,
            'alamat' => $this->alamat,
            'telepon' => $this->telepon,
            'status' => $this->status,
            'foto' => $file_foto,
            'created_by' => Auth::user()->name,
            'edited_by' => Auth::user()->name,
        ]);

        $this->dispatch('korlapAdded');

        $this->clearForm();

        $this->dispatch('korlap-added');
        $this->dispatch('notify', type: 'success', message: 'Data Koordinator Lapangan berhasil ditambahkan!');
        session()->flash('message', 'Data Koordinator Lapangan berhasil ditambahkan!');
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
