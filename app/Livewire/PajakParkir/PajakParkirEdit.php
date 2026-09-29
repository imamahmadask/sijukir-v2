<?php

namespace App\Livewire\PajakParkir;

use App\Http\Controllers\PrivateDocumentController;
use App\Models\PajakParkir;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Edit Objek Pajak Parkir')]
class PajakParkirEdit extends Component
{
    use WithFileUploads;

    public ?int $pajakParkirId = null;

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

    public ?string $existing_file_document = null;

    public ?string $existing_file_rekomendasi = null;

    public ?string $existing_foto_lokasi = null;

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
            'status_pengelolaan' => 'required',
        ];
    }

    public function mount($id)
    {
        $pajakParkir = PajakParkir::findOrFail($id);
        $this->pajakParkirId = $pajakParkir->id;
        $this->npwpd = $pajakParkir->npwpd;
        $this->nama_objek = $pajakParkir->nama_objek;
        $this->alamat_objek = $pajakParkir->alamat_objek;
        $this->kecamatan = $pajakParkir->kecamatan;
        $this->nama_pengelola = $pajakParkir->nama_pengelola;
        $this->status_pengelolaan = $pajakParkir->status_pengelolaan;
        $this->coordinate = ($pajakParkir->latitude && $pajakParkir->longitude)
            ? $pajakParkir->latitude.', '.$pajakParkir->longitude
            : null;
        $this->link_google_maps = $pajakParkir->link_google_maps;
        $this->keterangan = $pajakParkir->keterangan;
        $this->tarif_roda2 = $pajakParkir->tarif['roda2'] ?? null;
        $this->tarif_roda4 = $pajakParkir->tarif['roda4'] ?? null;
        $this->jenis_tarif = $pajakParkir->jenis_tarif ?? 'Flat';
        $this->srp_roda2 = $pajakParkir->srp['roda2'] ?? null;
        $this->srp_roda4 = $pajakParkir->srp['roda4'] ?? null;
        $this->is_rekomendasi = $pajakParkir->is_rekomendasi;
        $this->no_rekomendasi = $pajakParkir->no_rekomendasi;
        $this->tgl_rekomendasi = $pajakParkir->tgl_rekomendasi;
        $this->existing_file_document = $pajakParkir->file_document;
        $this->existing_file_rekomendasi = $pajakParkir->file_rekomendasi;
        $this->existing_foto_lokasi = $pajakParkir->foto_lokasi;
    }

    public function update()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->validate();

        $pecah = explode(',', str_replace(' ', '', $this->coordinate));
        $latitude = $pecah[0];
        $longitude = $pecah[1];

        $filePath = $this->existing_file_document;
        if ($this->file_document) {
            PrivateDocumentController::deleteStoredFile($this->existing_file_document);
            $filePath = $this->file_document->store('pajak-parkir', 'local');
        }

        $fileRekomendasiPath = $this->existing_file_rekomendasi;
        if ($this->file_rekomendasi) {
            PrivateDocumentController::deleteStoredFile($this->existing_file_rekomendasi);
            $fileRekomendasiPath = $this->file_rekomendasi->store('pajak-parkir', 'local');
        }

        $fotoLokasiPath = $this->existing_foto_lokasi;
        if ($this->foto_lokasi) {
            PrivateDocumentController::deleteStoredFile($this->existing_foto_lokasi);
            $fotoLokasiPath = $this->foto_lokasi->store('pajak-parkir/foto', 'public');
        }

        $pajakParkir = PajakParkir::findOrFail($this->pajakParkirId);
        $pajakParkir->update([
            'npwpd' => $this->npwpd,
            'nama_objek' => $this->nama_objek,
            'alamat_objek' => $this->alamat_objek,
            'kecamatan' => $this->kecamatan,
            'nama_pengelola' => $this->nama_pengelola,
            'status_pengelolaan' => $this->status_pengelolaan,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'link_google_maps' => $this->link_google_maps,
            'tarif' => [
                'roda2' => $this->tarif_roda2,
                'roda4' => $this->tarif_roda4,
            ],
            'jenis_tarif' => $this->jenis_tarif,
            'foto_lokasi' => $fotoLokasiPath,
            'srp' => [
                'roda2' => $this->srp_roda2,
                'roda4' => $this->srp_roda4,
            ],
            'is_rekomendasi' => $this->is_rekomendasi,
            'no_rekomendasi' => $this->no_rekomendasi,
            'tgl_rekomendasi' => $this->tgl_rekomendasi,
            'file_document' => $filePath,
            'file_rekomendasi' => $fileRekomendasiPath,
            'keterangan' => $this->keterangan,
        ]);

        session()->flash('success', 'Data Pajak Parkir berhasil diperbarui.');

        return redirect()->route('pajak-parkir.detail', $this->pajakParkirId);
    }

    public function render()
    {
        return view('livewire.pajak-parkir.pajak-parkir-edit');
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
