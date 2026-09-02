<?php

namespace App\Livewire\Jukir\Pembantu;

use App\Models\Jukir;
use App\Models\Jukir_Pembantu;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateJukirPembantu extends Component
{
    use WithFileUploads;

    public $jukir_id;

    public $nama;

    public $nik;

    public $alamat;

    public $kel_alamat;

    public $kec_alamat;

    public $kab_kota_alamat;

    public $tempat_lahir;

    public $tgl_lahir;

    public $telepon;

    public $agama;

    public $jenis_kelamin;

    public $jenis_jukir;

    public $foto;

    public function render()
    {
        return view('livewire.jukir.pembantu.create-jukir-pembantu');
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
        'foto' => 'required|image|mimes:jpeg,png,jpg|max:2000',
    ];

    public function addJukpem()
    {
        $this->validate();

        $kode_jukir = Jukir::find($this->jukir_id)->value('kode_jukir');

        // Setting insert foto Jukir
        $nama_foto = $this->nama.'_'.$kode_jukir.'.'.$this->foto->extension();
        $file_foto = $this->foto->storeAs('foto_jukpem', $nama_foto, 'public');

        Jukir_Pembantu::create([
            'nama' => $this->nama,
            'nik' => $this->nik,
            'alamat' => $this->alamat,
            'kel_alamat' => $this->kel_alamat,
            'kec_alamat' => $this->kec_alamat,
            'kab_kota_alamat' => $this->kab_kota_alamat,
            'tempat_lahir' => $this->tempat_lahir,
            'tgl_lahir' => $this->tgl_lahir,
            'agama' => $this->agama,
            'jenis_kelamin' => $this->jenis_kelamin,
            'telepon' => $this->telepon,
            'jukir_id' => $this->jukir_id,
            'foto' => $file_foto,
        ]);

        $this->dispatch('jukpemAdded');

        $this->clearForm();

        $this->dispatch('jukpem-added');
        $this->dispatch('notify', type: 'success', message: 'Data Jukir Pembantu berhasil ditambahkan!');
        session()->flash('message', 'Data Jukir Pembantu berhasil ditambahkan!');
    }

    public function clearForm()
    {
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
        $this->foto = '';
    }
}
