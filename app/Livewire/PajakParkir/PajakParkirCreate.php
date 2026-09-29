<?php

namespace App\Livewire\PajakParkir;

use App\Models\PajakParkir;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Tambah Objek Pajak Parkir')]
class PajakParkirCreate extends Component
{
    use WithFileUploads;

    public ?string $npwpd = null;

    public ?string $nama_objek = null;

    public ?string $kecamatan = null;

    public ?string $alamat_objek = null;

    public ?string $nama_pengelola = null;

    public ?string $status_pengelolaan = null;

    public ?string $coordinate = null;

    public ?string $keterangan = null;

    public ?string $link_google_maps = null;

    public ?string $jenis_tarif = 'Flat';

    public $foto_lokasi;

    public $file_rekomendasi;

    public ?int $tarif_roda2 = 0;

    public ?int $tarif_roda4 = 0;

    public ?int $srp_roda2 = 0;

    public ?int $srp_roda4 = 0;

    public $is_rekomendasi;

    public ?string $no_rekomendasi = null;

    public ?string $tgl_rekomendasi = null;

    public $file_document;

    protected function rules(): array
    {
        return [
            'nama_objek' => 'required',
            'kecamatan' => 'required',
            'alamat_objek' => 'required',
            'coordinate' => 'required|regex:/^\s*-?\d{1,3}(?:\.\d+)?\s*,\s*-?\d{1,3}(?:\.\d+)?\s*$/',
            'jenis_tarif' => 'required|in:Flat,Progresif',
            'file_document' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_rekomendasi' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
            'foto_lokasi' => 'nullable|image|max:10240',
            'is_rekomendasi' => 'nullable|in:0,1',
            'link_google_maps' => 'nullable|url',
            'status_pengelolaan' => 'required',
        ];
    }

    public function store()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->validate();

        $pecah = explode(',', str_replace(' ', '', $this->coordinate));
        $latitude = $pecah[0];
        $longitude = $pecah[1];

        $filePath = null;
        if ($this->file_document) {
            $filePath = $this->file_document->store('pajak-parkir', 'local');
        }

        $fileRekomendasiPath = null;
        if ($this->file_rekomendasi) {
            $fileRekomendasiPath = $this->file_rekomendasi->store('pajak-parkir', 'local');
        }

        $fotoLokasiPath = null;
        if ($this->foto_lokasi) {
            $fotoLokasiPath = $this->foto_lokasi->store('pajak-parkir/foto', 'public');
        }

        PajakParkir::create([
            'npwpd' => $this->npwpd,
            'nama_objek' => $this->nama_objek,
            'kecamatan' => $this->kecamatan,
            'alamat_objek' => $this->alamat_objek,
            'nama_pengelola' => $this->nama_pengelola,
            'status_pengelolaan' => $this->status_pengelolaan,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'link_google_maps' => $this->link_google_maps,
            'tarif' => [
                'roda2' => $this->tarif_roda2 ?? 0,
                'roda4' => $this->tarif_roda4 ?? 0,
            ],
            'jenis_tarif' => $this->jenis_tarif,
            'foto_lokasi' => $fotoLokasiPath,
            'srp' => [
                'roda2' => $this->srp_roda2 ?? 0,
                'roda4' => $this->srp_roda4 ?? 0,
            ],
            'is_rekomendasi' => $this->is_rekomendasi,
            'no_rekomendasi' => $this->no_rekomendasi,
            'tgl_rekomendasi' => $this->tgl_rekomendasi,
            'file_document' => $filePath,
            'file_rekomendasi' => $fileRekomendasiPath,
            'keterangan' => $this->keterangan,
        ]);

        session()->flash('success', 'Data Pajak Parkir berhasil ditambahkan.');

        return redirect()->route('pajak-parkir.index');
    }

    public function render()
    {
        return view('livewire.pajak-parkir.pajak-parkir-create');
    }

    public function updatedStatusPengelolaan($value)
    {
        if ($value == 'Pemilik Usaha') {
            $this->is_rekomendasi = 0;
        } elseif ($value == 'Pihak Ketiga' || $value == 'Perorangan') {
            $this->is_rekomendasi = 1;
        }
    }
}
