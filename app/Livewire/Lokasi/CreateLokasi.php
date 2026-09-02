<?php

namespace App\Livewire\Lokasi;

use App\Models\Area;
use App\Models\Kelurahan;
use App\Models\Korlap;
use App\Models\Lokasi;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Registrasi Lokasi Parkir')]
class CreateLokasi extends Component
{
    use WithFileUploads;

    public ?int $kecamatan = null;

    public ?int $kelurahan = null;

    public ?int $korlap = null;

    public string $titik_parkir = '';

    public string $lokasi_parkir = '';

    public string $slug = '';

    public string $jenis_lokasi = '';

    public string $waktu_pelayanan = '';

    public string $dasarKetetapan = '';

    public $gambar;

    public ?string $keterangan = null;

    public string $pendaftaran = '';

    public string $no_ketetapan = '';

    public string $tgl_registrasi = '';

    public string $sisi = '';

    public string $panjang_luas = '';

    public string $google_maps = '';

    public string $tgl_ketetapan = '';

    public ?int $hari_buka = 7;

    public ?string $kord_long = null;

    public ?string $kord_lat = null;

    public string $kategori = '';

    public int $is_jukir = 0;

    public string $kordinat = '';

    protected function rules(): array
    {
        return [
            'titik_parkir' => 'required|min:6|unique:lokasis,titik_parkir',
            'lokasi_parkir' => 'required|min:6',
            'kecamatan' => 'required|exists:areas,id',
            'kelurahan' => 'required|exists:kelurahan,id',
            'korlap' => 'required|exists:korlaps,id',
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
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'hari_buka' => 'required|numeric|min:1|max:7',
        ];
    }

    protected array $messages = [
        'pendaftaran.required' => 'Harap pilih Jenis Registrasi',
        'kecamatan.required' => 'Kecamatan wajib dipilih',
        'kelurahan.required' => 'Kelurahan wajib dipilih',
        'korlap.required' => 'Korlap wajib dipilih',
    ];

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    #[Computed]
    public function areas(): Collection
    {
        return Area::orderBy('Kecamatan', 'asc')->get();
    }

    #[Computed]
    public function korlaps(): Collection
    {
        return Korlap::select('id', 'nama')->orderBy('nama', 'asc')->get();
    }

    #[Computed]
    public function kelurahans(): Collection
    {
        if (! $this->kecamatan) {
            return collect();
        }

        return Kelurahan::where('area_id', $this->kecamatan)->orderBy('kelurahan', 'asc')->get();
    }

    public function updatedKecamatan(): void
    {
        $this->kelurahan = null;
    }

    public function updatedDasarKetetapan($value): void
    {
        if ($value === 'SK WALIKOTA') {
            $this->no_ketetapan = 'No. 697/VIII/2021';
            $this->tgl_ketetapan = '2021-08-31';
        } elseif ($value === 'PERWAL') {
            $this->no_ketetapan = 'No. 09 Tahun 2016';
            $this->tgl_ketetapan = '2016-04-01';
        } elseif ($value === 'SK KADIS') {
            $this->no_ketetapan = '449/SK/DISHUB/XII/2022';
            $this->tgl_ketetapan = '2022-12-30';
        } else {
            $this->no_ketetapan = '';
            $this->tgl_ketetapan = '';
        }
    }

    public function addLokasi()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->validate();

        // Gambar Lokasi
        $nama_gambar = Str::slug($this->titik_parkir, '-').'_'.time().'.'.$this->gambar->extension();
        $file_gambar = $this->gambar->storeAs('foto_lokasi', $nama_gambar, 'public');

        // Pecah Koordinat Latitude Longitude
        $pecah = array_map('trim', explode(',', $this->kordinat));
        $this->kord_lat = $pecah[0] ?? null;
        $this->kord_long = $pecah[1] ?? null;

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

        $this->dispatch('lokasiAdded');
        $this->dispatch('lokasi-added');
        $this->dispatch('notify', type: 'success', message: 'Titik lokasi parkir berhasil didaftarkan!');

        session()->flash('message', 'Titik lokasi parkir berhasil didaftarkan!');
    }

    public function resetForm(): void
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
        $this->hari_buka = 7;
        $this->kecamatan = null;
        $this->kelurahan = null;
        $this->korlap = null;
        $this->gambar = null;
        $this->kategori = '';
        $this->keterangan = null;
        $this->kordinat = '';
        $this->pendaftaran = '';
    }

    public function render(): View
    {
        return view('livewire.lokasi.create-lokasi');
    }
}
