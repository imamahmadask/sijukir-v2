<?php

namespace App\Livewire\Lokasi;

use App\Models\Area;
use App\Models\Kelurahan;
use App\Models\Korlap;
use App\Models\Lokasi;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Registrasi Lokasi Parkir')]
class CreateLokasi extends Component
{
    use WithFileUploads;

    public $areas;

    public $kecamatan;

    public $kelurahan;

    public $korlap = null;

    public $titik_parkir;

    public $lokasi_parkir;

    public $slug;

    public $jenis_lokasi;

    public $waktu_pelayanan;

    public $dasarKetetapan;

    public $gambar;

    public $keterangan;

    public $pendaftaran;

    public $no_ketetapan;

    public $tgl_registrasi;

    public $sisi;

    public $panjang_luas;

    public $google_maps;

    public $tgl_ketetapan;

    public $hari_buka;

    public $kord_long;

    public $kord_lat;

    public $kategori;

    public $is_jukir = 0;

    public $kel;

    public $korlaps = [];

    public $kordinat;

    protected $rules = [
        'titik_parkir' => 'required|min:6|unique:lokasis,titik_parkir',
        'lokasi_parkir' => 'required|min:6',
        'kecamatan' => 'required',
        'kelurahan' => 'required',
        'korlap' => 'required',
        'jenis_lokasi' => 'required',
        'waktu_pelayanan' => 'required',
        'dasarKetetapan' => 'required',
        'no_ketetapan' => 'required',
        'tgl_ketetapan' => 'required|date',
        'tgl_registrasi' => 'required|date|before_or_equal:today',
        'google_maps' => 'required',
        'kordinat' => 'required|regex:/^-?\d{1,2}\.\d+,\s?-?\d{1,3}\.\d+$/',
        'sisi' => 'required',
        'panjang_luas' => 'required',
        'pendaftaran' => 'required',
        'kategori' => 'required',
        'gambar' => 'image|mimes:jpeg,png,jpg|max:2000',
        'hari_buka' => 'required|numeric|min:1|max:7',
    ];

    // pesan error khusus
    protected $messages = [
        'pendaftaran.required' => 'Harap pilih Jenis Registrasi',
    ];

    public function render()
    {
        return view('livewire.lokasi.create-lokasi');
    }

    // realtime validation form
    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function addLokasi()
    {

        $this->validate();

        // Gambar Lokasi
        $nama_gambar = $this->titik_parkir.'.'.$this->gambar->extension();
        $file_gambar = $this->gambar->storeAs('foto_lokasi', $nama_gambar, 'public');

        // Pecah Koordinat Latitude Longitude
        $pecah = explode(', ', $this->kordinat);
        $this->kord_lat = $pecah[0];
        $this->kord_long = $pecah[1];

        // Set Slug titik parkir
        $this->slug = Str::slug($this->titik_parkir, '-');

        Lokasi::create([
            'titik_parkir' => $this->titik_parkir,
            'lokasi_parkir' => $this->lokasi_parkir,
            'slug' => $this->slug,
            'jenis_lokasi' => $this->jenis_lokasi,
            'waktu_pelayanan' => $this->waktu_pelayanan,
            'dasar_ketetapan' => $this->dasarKetetapan,
            'no_ketetapan' => $this->no_ketetapan,
            'tgl_ketetapan' => $this->tgl_ketetapan,
            'kord_long' => $this->kord_long,
            'kord_lat' => $this->kord_lat,
            'tgl_registrasi' => $this->tgl_registrasi,
            'sisi' => $this->sisi,
            'panjang_luas' => $this->panjang_luas,
            'google_maps' => $this->google_maps,
            'pendaftaran' => $this->pendaftaran,
            'gambar' => $file_gambar,
            'status' => 'Tunai',
            'is_jukir' => $this->is_jukir,
            'hari_buka' => $this->hari_buka,
            'area_id' => $this->kecamatan,
            'kelurahan_id' => $this->kelurahan,
            'korlap_id' => $this->korlap,
            'kategori' => $this->kategori,
            'keterangan' => $this->keterangan,
        ]);

        $this->resetForm();

        session()->flash('message', 'Data berhasil diinput!');

        redirect()->route('lokasi.index');

    }

    public function resetForm()
    {
        $this->titik_parkir = '';
        $this->lokasi_parkir = '';
        $this->jenis_lokasi = '';
        $this->waktu_pelayanan = '';
        $this->dasarKetetapan = '';
        $this->no_ketetapan = '';
        $this->google_maps = '';
        $this->sisi = '';
        $this->panjang_luas = '';
        $this->tgl_ketetapan = '';
        $this->tgl_registrasi = '';
        $this->hari_buka = '';
        $this->kecamatan = '';
        $this->kelurahan = '';
        $this->gambar = '';
        $this->kategori = '';
        $this->keterangan = '';
        $this->kecamatan = null;
        $this->kelurahan = null;
        $this->korlap = null;
    }

    public function updatedKecamatan($value)
    {
        if (! is_null($value)) {
            $this->kel = Kelurahan::where('area_id', $value)->get();
        }
    }

    public function updatedDasarKetetapan($value)
    {
        if (! is_null($value)) {
            if ($value == 'SK WALIKOTA') {
                $this->no_ketetapan = 'No. 697/VIII/2021';
                $this->tgl_ketetapan = '2021-08-31';
            } elseif ($value == 'PERWAL') {
                $this->no_ketetapan = 'No. 09 Tahun 2016';
                $this->tgl_ketetapan = '2016-04-01';
            } elseif ($value == 'SK KADIS') {
                $this->no_ketetapan = '449/SK/DISHUB/XII/2022';
                $this->tgl_ketetapan = '2022-12-30';
            }
        }
    }

    public function mount()
    {
        $this->areas = Area::all();
        $this->korlaps = Korlap::select('id', 'nama')->orderBy('nama', 'asc')->get();
    }
}
