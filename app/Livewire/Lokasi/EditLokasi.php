<?php

namespace App\Livewire\Lokasi;

use App\Models\Area;
use App\Models\Kelurahan;
use App\Models\Korlap;
use App\Models\Lokasi;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditLokasi extends Component
{
    use WithFileUploads;

    public $areas;

    public $kecamatan;

    public $kelurahan_id;

    public $korlap;

    public $titik_parkir;

    public $lokasi_parkir;

    public $slug;

    public $area_id;

    public $jenis_lokasi;

    public $waktu_pelayanan;

    public $dasarKetetapan;

    public $no_ketetapan;

    public $tgl_registrasi;

    public $status;

    public $lokasiId;

    public $tgl_ketetapan;

    public $sisi;

    public $panjang_luas;

    public $google_maps;

    public $gambar;

    public $hari_buka;

    public $kord_lat;

    public $kord_long;

    public $kategori;

    public $gambar_asli;

    public $pendaftaran;

    public $kordinat;

    public $keterangan;

    public $is_active;

    public $kel;

    public $korlaps = [];

    public $area_id_lama;

    public function render()
    {
        return view('livewire.lokasi.edit-lokasi');
    }

    protected $listeners = [
        'getLokasi' => 'showLokasi',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'titik_parkir' => 'required|min:6',
        'lokasi_parkir' => 'required|min:6',
        'pendaftaran' => 'required',
        'korlap' => 'required',
        'kecamatan' => 'required',
        'kelurahan_id' => 'required',
        'jenis_lokasi' => 'required',
        'waktu_pelayanan' => 'required',
        'dasarKetetapan' => 'required',
        'no_ketetapan' => 'required',
        'tgl_ketetapan' => 'required|date',
        'tgl_registrasi' => 'required|date|before_or_equal:today',
        'google_maps' => 'required',
        'sisi' => 'required',
        'panjang_luas' => 'required',
        'kategori' => 'required',
        'kordinat' => 'required|regex:/^-?\d{1,2}\.\d+,\s?-?\d{1,3}\.\d+$/',
        'hari_buka' => 'required|numeric|min:1|max:7',
    ];

    // pesan error khusus
    protected $messages = [
        'pendaftaran.required' => 'Harap pilih Jenis Registrasi',
    ];

    public function updatedGambar()
    {
        $this->validate([
            'gambar' => 'image|mimes:jpg, jpeg, png|max:2000', // 1MB Max
        ]);
    }

    public function showLokasi($lokasi)
    {
        $this->lokasiId = $lokasi['id'];
        $this->titik_parkir = $lokasi['titik_parkir'];
        $this->lokasi_parkir = $lokasi['lokasi_parkir'];
        $this->pendaftaran = $lokasi['pendaftaran'];
        $this->jenis_lokasi = $lokasi['jenis_lokasi'];
        $this->waktu_pelayanan = $lokasi['waktu_pelayanan'];
        $this->dasarKetetapan = $lokasi['dasar_ketetapan'];
        $this->no_ketetapan = $lokasi['no_ketetapan'];
        $this->tgl_registrasi = $lokasi['tgl_registrasi'];
        $this->tgl_ketetapan = $lokasi['tgl_ketetapan'];
        $this->google_maps = $lokasi['google_maps'];
        $this->sisi = $lokasi['sisi'];
        $this->panjang_luas = $lokasi['panjang_luas'];
        $this->status = $lokasi['status'];
        $this->gambar_asli = $lokasi['gambar'];
        $this->hari_buka = $lokasi['hari_buka'];
        $this->kecamatan = $lokasi['area_id'];
        $this->kelurahan_id = $lokasi['kelurahan_id'];
        $this->kordinat = $lokasi['kord_lat'].', '.$lokasi['kord_long'];
        $this->korlap = $lokasi['korlap_id'];
        $this->kategori = $lokasi['kategori'];
        $this->keterangan = $lokasi['keterangan'];
        $this->is_active = $lokasi['is_active'];
    }

    public function editLokasi()
    {
        $this->validate();

        if ($this->lokasiId) {
            $lokasi = Lokasi::find($this->lokasiId);

            $this->area_id_lama = $lokasi->area_id;

            // setting Gambar Lokasi
            if ($this->gambar == $lokasi->gambar || $this->gambar == null) {
                $file_gambar = $lokasi->gambar;
            } else {
                $nama_gambar = $this->titik_parkir.'.'.$this->gambar->extension();
                $file_gambar = $this->gambar->storeAs('foto_lokasi', $nama_gambar, 'public');
            }

            // Pecah Koordinat Latitude Longitude
            $pecah = explode(', ', $this->kordinat);
            $this->kord_lat = $pecah[0];
            $this->kord_long = $pecah[1];

            // Set Slug titik parkir
            $this->slug = Str::slug($this->titik_parkir, '-');

            $lokasi->update([
                'titik_parkir' => $this->titik_parkir,
                'lokasi_parkir' => $this->lokasi_parkir,
                'korlap_id' => $this->korlap,
                'slug' => $this->slug,
                'jenis_lokasi' => $this->jenis_lokasi,
                'waktu_pelayanan' => $this->waktu_pelayanan,
                'dasar_ketetapan' => $this->dasarKetetapan,
                'no_ketetapan' => $this->no_ketetapan,
                'tgl_ketetapan' => $this->tgl_ketetapan,
                'sisi' => $this->sisi,
                'panjang_luas' => $this->panjang_luas,
                'tgl_registrasi' => $this->tgl_registrasi,
                'google_maps' => $this->google_maps,
                'status' => $this->status,
                'gambar' => $file_gambar,
                'hari_buka' => $this->hari_buka,
                'area_id' => $this->kecamatan,
                'kelurahan_id' => $this->kelurahan_id,
                'kord_lat' => $this->kord_lat,
                'kord_long' => $this->kord_long,
                'kategori' => $this->kategori,
                'pendaftaran' => $this->pendaftaran,
                'keterangan' => $this->keterangan,
                'is_active' => $this->is_active,
            ]);

            // update area on jukir, merchant dan transaksi Non Tunai
            if ($this->area_id_lama != $this->kecamatan) {
                if ($lokasi->status == 'Non-Tunai' && $lokasi->is_jukir == 1) {
                    // update on jukir
                    $lokasi->jukir()->update([
                        'area_id' => $this->kecamatan,
                    ]);

                    foreach ($lokasi->jukir as $jukir) {
                        if ($jukir->status == 'Non-Tunai') {
                            // update on merchant
                            $jukir->merchant->update([
                                'area_id' => $this->kecamatan,
                            ]);

                            // update on trans tunai
                            TransaksiTunai::where('jukir_id', $jukir->id)->update([
                                'area_id' => $this->kecamatan,
                            ]);

                            // update on trans non tunai
                            TransNonTunai::where('merchant_id', $jukir->merchant_id)->update([
                                'area_id' => $this->kecamatan,
                            ]);
                        }
                    }
                }
            }

            $this->dispatch('lokasiEdited');

            $this->clearForm();

            $this->dispatch('lokasi-edited');
        }
    }

    public function clearForm()
    {
        $this->titik_parkir = '';
        $this->lokasi_parkir = '';
        $this->jenis_lokasi = '';
        $this->pendaftaran = '';
        $this->waktu_pelayanan = '';
        $this->dasarKetetapan = '';
        $this->no_ketetapan = '';
        $this->google_maps = '';
        $this->sisi = '';
        $this->panjang_luas = '';
        $this->tgl_ketetapan = '';
        $this->tgl_registrasi = '';
        $this->kecamatan = '';
        $this->area_id = '';
        $this->kelurahan_id = '';
        $this->korlap = null;
        $this->hari_buka = '';
        $this->kategori = '';
        $this->keterangan = '';
        $this->is_active = '';
    }

    public function updatedKecamatan($value)
    {
        if (! is_null($value)) {
            $this->kel = Kelurahan::where('area_id', $value)->get();
        }
    }

    public function updatedDasarKetetapan($value)
    {
        if ($value) {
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
        $this->kel = Kelurahan::all();
        $this->korlaps = Korlap::select('id', 'nama')->orderBy('nama', 'asc')->get();
    }
}
