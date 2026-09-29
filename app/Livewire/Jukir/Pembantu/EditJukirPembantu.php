<?php

namespace App\Livewire\Jukir\Pembantu;

use App\Http\Controllers\PrivateDocumentController;
use App\Models\Jukir_Pembantu;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditJukirPembantu extends Component
{
    use WithFileUploads;

    public $nama;

    public $nik;

    public $alamat;

    public $kel_alamat;

    public $kec_alamat;

    public $kab_kota_alamat;

    public $telepon;

    public $tempat_lahir;

    public $tgl_lahir;

    public $jenis_kelamin;

    public $agama;

    public $status;

    public $foto;

    public $jukpemId;

    public $foto_asli;

    public function render()
    {
        return view('livewire.jukir.pembantu.edit-jukir-pembantu');
    }

    public function updatedFoto()
    {
        $this->validate([
            'foto' => 'image|mimes:jpg,jpeg,png|max:2000', // 2MB Max
        ]);
    }

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'nama' => 'required',
        'nik' => 'required',
        'alamat' => 'required',
        'kel_alamat' => 'required',
        'kec_alamat' => 'required',
        'kab_kota_alamat' => 'required',
        'telepon' => 'required',
        'tempat_lahir' => 'required',
        'tgl_lahir' => 'required|date',
        'jenis_kelamin' => 'required',
        'agama' => 'required',
        'status' => 'required',
    ];

    #[On('getJukpem')]
    public function showJukpem($jukpem)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->jukpemId = $jukpem['id'];
        $this->nama = $jukpem['nama'];
        $this->nik = $jukpem['nik'];
        $this->alamat = $jukpem['alamat'];
        $this->kel_alamat = $jukpem['kel_alamat'];
        $this->kec_alamat = $jukpem['kec_alamat'];
        $this->kab_kota_alamat = $jukpem['kab_kota_alamat'];
        $this->telepon = $jukpem['telepon'];
        $this->tempat_lahir = $jukpem['tempat_lahir'];
        $this->tgl_lahir = $jukpem['tgl_lahir'];
        $this->jenis_kelamin = $jukpem['jenis_kelamin'];
        $this->agama = $jukpem['agama'];
        $this->status = $jukpem['status'];
        $this->foto_asli = $jukpem['foto'];
    }

    public function editJukpem()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->validate();

        if ($this->jukpemId) {
            $jukpem = Jukir_Pembantu::find($this->jukpemId);

            // setting nama file foto jukir pembantu
            if ($this->foto == $jukpem->foto || $this->foto == null) {
                $file_foto = $jukpem->foto;
            } else {
                PrivateDocumentController::deleteStoredFile($jukpem->foto);
                $file_foto = $this->foto->store('foto_jukpem', 'public');
            }

            $jukpem->update([
                'nama' => $this->nama,
                'nik' => $this->nik,
                'alamat' => $this->alamat,
                'kel_alamat' => $this->kel_alamat,
                'kec_alamat' => $this->kec_alamat,
                'kab_kota_alamat' => $this->kab_kota_alamat,
                'telepon' => $this->telepon,
                'tempat_lahir' => $this->tempat_lahir,
                'tgl_lahir' => $this->tgl_lahir,
                'jenis_kelamin' => $this->jenis_kelamin,
                'agama' => $this->agama,
                'status' => $this->status,
                'foto' => $file_foto,
            ]);

            $this->dispatch('jukpemEdited');

            $this->clearForm();

            $this->dispatch('jukpem-edited');
            $this->dispatch('notify', type: 'success', message: 'Data Jukir Pembantu berhasil diperbarui!');
            session()->flash('message', 'Data Jukir Pembantu berhasil diperbarui!');
        }
    }

    public function clearForm()
    {
        $this->jukpemId = '';
        $this->nama = '';
        $this->nik = '';
        $this->alamat = '';
        $this->kel_alamat = '';
        $this->kec_alamat = '';
        $this->kab_kota_alamat = '';
        $this->telepon = '';
        $this->tempat_lahir = '';
        $this->tgl_lahir = '';
        $this->jenis_kelamin = '';
        $this->agama = '';
        $this->status = '';
        $this->foto = '';
    }
}
