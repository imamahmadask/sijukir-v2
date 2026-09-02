<?php

namespace App\Livewire\Potensi;

use App\Models\Area;
use App\Models\Kelurahan;
use App\Models\Korlap;
use App\Models\PotensiTitik;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreatePotensi extends Component
{
    use WithFileUploads;

    public $tgl_terdata;

    public $titik;

    public $lokasi;

    public $slug;

    public $jenis_lokasi;

    public $kategori;

    public $kordinat;

    public $google_maps;

    public $gambar;

    public $keterangan;

    public $info_by;

    public $is_register;

    public $status;

    public $kecamatan;

    public $kelurahan;

    public $korlap = null;

    public $areas;

    public $kel;

    public $korlaps = [];

    public $kord_lat;

    public $kord_long;

    protected $rules = [
        'tgl_terdata' => 'required|date|before_or_equal:today',
        'titik' => 'required',
        'lokasi' => 'required',
        'kecamatan' => 'required',
        'kelurahan' => 'required',
        'korlap' => 'required',
        'jenis_lokasi' => 'required',
        'kategori' => 'required',
        'google_maps' => 'required',
        'kordinat' => 'required|regex:/^-?\d{1,2}\.\d+,\s?-?\d{1,3}\.\d+$/',
        'gambar' => 'image|mimes:jpeg,png,jpg|max:2000',
        'status' => 'required',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function render()
    {
        return view('livewire.potensi.create-potensi');
    }

    public function mount()
    {
        $this->korlaps = Korlap::select('id', 'nama')->orderBy('nama', 'asc')->get();
        $this->areas = Area::all();
    }

    public function updatedKecamatan($value)
    {
        if (! is_null($value)) {
            $this->kel = Kelurahan::where('area_id', $value)->get();
        }
    }

    public function addPotensi()
    {

        $this->validate();

        // Gambar Lokasi
        $nama_gambar = $this->titik.'.'.$this->gambar->extension();
        $file_gambar = $this->gambar->storeAs('foto_potensi_titik', $nama_gambar, 'public');

        // Pecah Koordinat Latitude Longitude
        $pecah = explode(', ', $this->kordinat);
        $this->kord_lat = $pecah[0];
        $this->kord_long = $pecah[1];

        // Set Slug titik parkir
        $this->slug = Str::slug($this->titik, '-');

        $this->is_register = 0;

        PotensiTitik::create([
            'titik' => $this->titik,
            'lokasi' => $this->lokasi,
            'slug' => $this->slug,
            'jenis_lokasi' => $this->jenis_lokasi,
            'kord_long' => $this->kord_long,
            'kord_lat' => $this->kord_lat,
            'tgl_terdata' => $this->tgl_terdata,
            'google_maps' => $this->google_maps,
            'gambar' => $file_gambar,
            'area_id' => $this->kecamatan,
            'kelurahan_id' => $this->kelurahan,
            'korlap_id' => $this->korlap,
            'kategori' => $this->kategori,
            'keterangan' => $this->keterangan,
            'info_by' => $this->info_by,
            'is_register' => $this->is_register,
            'status' => $this->status,
        ]);

        $this->clearForm();

        $this->dispatch('potensiAdded');

        $this->dispatch('potensi-added');
        $this->dispatch('notify', type: 'success', message: 'Data Potensi Titik Baru berhasil ditambahkan!');
        session()->flash('message', 'Data Potensi Titik Baru berhasil ditambahkan!');

    }

    public function clearForm()
    {
        $this->titik = '';
        $this->lokasi = '';
        $this->jenis_lokasi = '';
        $this->google_maps = '';
        $this->tgl_terdata = '';
        $this->kecamatan = '';
        $this->kelurahan = '';
        $this->gambar = '';
        $this->kategori = '';
        $this->keterangan = '';
        $this->kecamatan = null;
        $this->kelurahan = null;
        $this->korlap = null;
        $this->is_register = '';
        $this->status = '';
    }
}
