<?php

namespace App\Livewire\Lokasi;

use App\Jobs\UpdateSummaryArea;
use App\Models\Area;
use App\Models\Kelurahan;
use App\Models\Korlap;
use App\Models\Lokasi;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditLokasi extends Component
{
    use WithFileUploads;

    public ?int $lokasiId = null;

    public ?int $kecamatan = null;

    public ?int $kelurahan_id = null;

    public ?int $korlap = null;

    public string $titik_parkir = '';

    public string $lokasi_parkir = '';

    public string $slug = '';

    public ?int $area_id = null;

    public string $jenis_lokasi = '';

    public string $waktu_pelayanan = '';

    public string $dasarKetetapan = '';

    public string $no_ketetapan = '';

    public string $tgl_registrasi = '';

    public string $status = 'Tunai';

    public string $tgl_ketetapan = '';

    public string $sisi = '';

    public string $panjang_luas = '';

    public string $google_maps = '';

    public $gambar;

    public ?int $hari_buka = 7;

    public ?string $kord_lat = null;

    public ?string $kord_long = null;

    public string $kategori = '';

    public ?string $gambar_asli = null;

    public string $pendaftaran = '';

    public string $kordinat = '';

    public ?string $keterangan = null;

    public int $is_active = 1;

    public ?int $area_id_lama = null;

    public function mount(?int $lokasiId = null): void
    {
        if ($lokasiId) {
            $lokasi = Lokasi::find($lokasiId);
            if ($lokasi) {
                $this->showLokasi($lokasi);
            }
        }
    }

    protected function rules(): array
    {
        return [
            'titik_parkir' => 'required|min:6',
            'lokasi_parkir' => 'required|min:6',
            'pendaftaran' => 'required',
            'korlap' => 'required|exists:korlaps,id',
            'kecamatan' => 'required|exists:areas,id',
            'kelurahan_id' => 'required|exists:kelurahan,id',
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
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    protected array $messages = [
        'pendaftaran.required' => 'Harap pilih Jenis Registrasi',
        'kecamatan.required' => 'Kecamatan wajib dipilih',
        'kelurahan_id.required' => 'Kelurahan wajib dipilih',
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
        $this->kelurahan_id = null;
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

    #[On('getLokasi')]
    public function showLokasi($lokasi): void
    {
        $this->lokasiId = (int) ($lokasi['id'] ?? 0);
        $this->titik_parkir = (string) ($lokasi['titik_parkir'] ?? '');
        $this->lokasi_parkir = (string) ($lokasi['lokasi_parkir'] ?? '');
        $this->pendaftaran = (string) ($lokasi['pendaftaran'] ?? '');
        $this->jenis_lokasi = (string) ($lokasi['jenis_lokasi'] ?? '');
        $this->waktu_pelayanan = (string) ($lokasi['waktu_pelayanan'] ?? '');
        $this->dasarKetetapan = (string) ($lokasi['dasar_ketetapan'] ?? '');
        $this->no_ketetapan = (string) ($lokasi['no_ketetapan'] ?? '');
        $this->tgl_registrasi = (string) ($lokasi['tgl_registrasi'] ?? '');
        $this->tgl_ketetapan = (string) ($lokasi['tgl_ketetapan'] ?? '');
        $this->google_maps = (string) ($lokasi['google_maps'] ?? '');
        $this->sisi = (string) ($lokasi['sisi'] ?? '');
        $this->panjang_luas = (string) ($lokasi['panjang_luas'] ?? '');
        $this->status = (string) ($lokasi['status'] ?? 'Tunai');
        $this->gambar_asli = $lokasi['gambar'] ?? null;
        $this->hari_buka = (int) ($lokasi['hari_buka'] ?? 7);
        $this->kecamatan = ! empty($lokasi['area_id']) ? (int) $lokasi['area_id'] : null;
        $this->kelurahan_id = ! empty($lokasi['kelurahan_id']) ? (int) $lokasi['kelurahan_id'] : null;
        $this->kordinat = ($lokasi['kord_lat'] ?? '').', '.($lokasi['kord_long'] ?? '');
        $this->korlap = ! empty($lokasi['korlap_id']) ? (int) $lokasi['korlap_id'] : null;
        $this->kategori = (string) ($lokasi['kategori'] ?? '');
        $this->keterangan = $lokasi['keterangan'] ?? null;
        $this->is_active = (int) ($lokasi['is_active'] ?? 1);
        $this->gambar = null;
    }

    public function editLokasi(): void
    {
        $this->validate();

        if (! $this->lokasiId) {
            return;
        }

        $lokasi = Lokasi::find($this->lokasiId);
        if (! $lokasi) {
            return;
        }

        $this->area_id_lama = $lokasi->area_id;

        // Setting Gambar Lokasi
        if ($this->gambar) {
            $nama_gambar = Str::slug($this->titik_parkir, '-').'_'.time().'.'.$this->gambar->extension();
            $file_gambar = $this->gambar->storeAs('foto_lokasi', $nama_gambar, 'public');
        } else {
            $file_gambar = $lokasi->gambar;
        }

        // Pecah Koordinat Latitude Longitude
        $pecah = array_map('trim', explode(',', $this->kordinat));
        $this->kord_lat = $pecah[0] ?? null;
        $this->kord_long = $pecah[1] ?? null;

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
                $lokasi->jukir()->update([
                    'area_id' => $this->kecamatan,
                ]);

                $affectedJukirIds = [];
                $affectedMerchantIds = [];

                foreach ($lokasi->jukir as $jukir) {
                    if ($jukir->status == 'Non-Tunai') {
                        $jukir->merchant?->update([
                            'area_id' => $this->kecamatan,
                        ]);

                        TransaksiTunai::where('jukir_id', $jukir->id)->update([
                            'area_id' => $this->kecamatan,
                        ]);

                        TransNonTunai::where('merchant_id', $jukir->merchant_id)->update([
                            'area_id' => $this->kecamatan,
                        ]);

                        $affectedJukirIds[] = $jukir->id;
                        if (! empty($jukir->merchant_id)) {
                            $affectedMerchantIds[] = $jukir->merchant_id;
                        }
                    }
                }

                $affectedPeriods = [];
                if (! empty($affectedJukirIds)) {
                    $tunaiPeriods = TransaksiTunai::selectRaw('YEAR(tgl_transaksi) as tahun, MONTH(tgl_transaksi) as bulan')
                        ->whereIn('jukir_id', $affectedJukirIds)
                        ->distinct()
                        ->get();

                    foreach ($tunaiPeriods as $p) {
                        $key = ((int) $p->tahun).'-'.((int) $p->bulan);
                        $affectedPeriods[$key] = [(int) $p->tahun, (int) $p->bulan];
                    }
                }

                if (! empty($affectedMerchantIds)) {
                    $nonTunaiPeriods = TransNonTunai::select('tahun', 'bulan')
                        ->whereIn('merchant_id', $affectedMerchantIds)
                        ->distinct()
                        ->get();

                    foreach ($nonTunaiPeriods as $p) {
                        $key = ((int) $p->tahun).'-'.((int) $p->bulan);
                        $affectedPeriods[$key] = [(int) $p->tahun, (int) $p->bulan];
                    }
                }

                foreach ($affectedPeriods as [$y, $m]) {
                    UpdateSummaryArea::dispatch($y, $m);
                }
            }
        }

        $this->dispatch('lokasiEdited');
        $this->clearForm();
        $this->dispatch('lokasi-edited');
        $this->dispatch('notify', type: 'success', message: 'Data titik lokasi parkir berhasil diperbarui!');
        session()->flash('message', 'Data titik lokasi parkir berhasil diperbarui!');
    }

    public function clearForm(): void
    {
        $this->lokasiId = null;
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
        $this->kecamatan = null;
        $this->area_id = null;
        $this->kelurahan_id = null;
        $this->korlap = null;
        $this->hari_buka = 7;
        $this->kategori = '';
        $this->keterangan = null;
        $this->is_active = 1;
        $this->gambar = null;
        $this->gambar_asli = null;
        $this->kordinat = '';
    }

    public function render(): View
    {
        return view('livewire.lokasi.edit-lokasi');
    }
}
