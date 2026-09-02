<?php

namespace App\Livewire\Potensi;

use App\Models\Area;
use App\Models\Kelurahan;
use App\Models\Korlap;
use App\Models\PotensiTitik;
use Illuminate\Support\Str;
use Livewire\Component;

class EditPotensi extends Component
{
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

    public $tgl_ujicoba;

    public $tgl_terdaftar;

    public $kecamatan;

    public $kelurahan;

    public $korlap = null;

    public $gambar_asli;

    public $areas;

    public $kel;

    public $korlaps = [];

    public $kord_lat;

    public $kord_long;

    public $potensi_id;

    public function render()
    {
        return view('livewire.potensi.edit-potensi');
    }

    protected $listeners = [
        'getPotensi' => 'showPotensi',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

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
        'status' => 'required',
        'tgl_ujicoba' => 'required_if:status,Uji Coba',
    ];

    public function updatedGambar()
    {
        $this->validate([
            'gambar' => 'image|mimes:jpg, jpeg, png|max:2000', // 1MB Max
        ]);
    }

    public function showPotensi($potensi)
    {
        $this->potensi_id = $potensi['id'];
        $this->titik = $potensi['titik'];
        $this->lokasi = $potensi['lokasi'];
        $this->jenis_lokasi = $potensi['jenis_lokasi'];
        $this->kordinat = $potensi['kord_lat'].', '.$potensi['kord_long'];
        $this->tgl_terdata = $potensi['tgl_terdata'];
        $this->google_maps = $potensi['google_maps'];
        $this->gambar_asli = $potensi['gambar'];
        $this->kecamatan = $potensi['area_id'];
        $this->kelurahan = $potensi['kelurahan_id'];
        $this->korlap = $potensi['korlap_id'];
        $this->kategori = $potensi['kategori'];
        $this->keterangan = $potensi['keterangan'];
        $this->info_by = $potensi['info_by'];
        $this->is_register = $potensi['is_register'];
        $this->status = $potensi['status'];
        $this->tgl_ujicoba = $potensi['tgl_ujicoba'];
        $this->tgl_terdaftar = $potensi['tgl_terdaftar'];
    }

    public function editPotensi()
    {
        $this->validate();

        if ($this->potensi_id) {
            $potensi = PotensiTitik::find($this->potensi_id);

            // setting Gambar Lokasi
            if ($this->gambar == $potensi->gambar || $this->gambar == null) {
                $file_gambar = $potensi->gambar;
            } else {
                $nama_gambar = $this->titik.'.'.$this->gambar->extension();
                $file_gambar = $this->gambar->storeAs('foto_lokasi', $nama_gambar, 'public');
            }

            // Pecah Koordinat Latitude Longitude
            $pecah = explode(', ', $this->kordinat);
            $this->kord_lat = $pecah[0];
            $this->kord_long = $pecah[1];

            // Set Slug titik parkir
            $this->slug = Str::slug($this->titik, '-');

            if ($this->status == 'Belum Ada Jukir') {
                $this->tgl_ujicoba = null;
                $this->tgl_terdaftar = null;
            }

            $potensi->update([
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
                'tgl_ujicoba' => $this->tgl_ujicoba,
                'tgl_terdaftar' => $this->tgl_terdaftar,
            ]);

            $this->dispatch('potensiEdited');

            $this->clearForm();

            $this->dispatch('potensi-edited');
            $this->dispatch('notify', type: 'success', message: 'Data Potensi Titik Baru berhasil diperbarui!');
            session()->flash('message', 'Data Potensi Titik Baru berhasil diperbarui!');
        }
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
        $this->gambar_asli = '';
        $this->kategori = '';
        $this->keterangan = '';
        $this->kecamatan = null;
        $this->kelurahan = null;
        $this->korlap = null;
        $this->is_register = '';
        $this->status = '';
        $this->tgl_ujicoba = '';
        $this->tgl_terdaftar = '';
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
}
