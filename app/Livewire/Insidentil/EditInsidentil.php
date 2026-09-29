<?php

namespace App\Livewire\Insidentil;

use App\Http\Controllers\PrivateDocumentController;
use App\Models\Insidentil;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditInsidentil extends Component
{
    use WithFileUploads;

    public $tgl_pendaftaran;

    public $nik;

    public $nama;

    public $alamat;

    public $tempat_lahir;

    public $tgl_lahir;

    public $jk;

    public $agama;

    public $pekerjaan;

    public $telepon;

    public $nama_perusahaan;

    public $alamat_perusahaan;

    public $akta_perusahaan;

    public $npwp_perusahaan;

    public $nama_acara;

    public $lokasi_acara;

    public $tgl_awal_acara;

    public $tgl_akhir_acara;

    public $waktu_acara;

    public $luas_lokasi;

    public $r2;

    public $r4;

    public $lokasi_parkir;

    public $potensi;

    public $setoran;

    public $dokumen;

    public $keterangan;

    public $merchant_id;

    public $tgl_surat;

    public $no_surat;

    public $jenis_izin;

    public $kriteria_lokasi;

    public $jumlah_hari;

    public $status;

    public $insidentil_id;

    public $array_bln = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    public function render()
    {
        return view('livewire.insidentil.edit-insidentil');
    }

    protected $listeners = [
        'getInsidentil' => 'showInsidentil',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'tgl_pendaftaran' => 'required|date|before_or_equal:today',
        'nik' => 'required|numeric',
        'nama' => 'required',
        'alamat' => 'required',
        'tempat_lahir' => 'required',
        'tgl_lahir' => 'required|date',
        'jk' => 'required',
        'agama' => 'required',
        'pekerjaan' => 'required',
        'telepon' => 'required',
        'nama_perusahaan' => 'required',
        'alamat_perusahaan' => 'required',
        'akta_perusahaan' => 'required',
        'npwp_perusahaan' => 'required',
        'nama_acara' => 'required',
        'lokasi_acara' => 'required',
        'tgl_awal_acara' => 'required|date',
        'tgl_akhir_acara' => 'required|date',
        'waktu_acara' => 'required',
        'luas_lokasi' => 'required|numeric',
        'lokasi_parkir' => 'required',
        'potensi' => 'required|numeric',
        'setoran' => 'required|numeric',
        'r2' => 'required|numeric',
        'r4' => 'required|numeric',
        'jenis_izin' => 'required',
        'kriteria_lokasi' => 'required',
        'jumlah_hari' => 'required|numeric',
        'no_surat' => 'required',
        'tgl_surat' => 'required',
    ];

    public function showInsidentil($insidentil)
    {
        $this->insidentil_id = $insidentil['id'];
        $this->tgl_pendaftaran = $insidentil['tgl_pendaftaran'];
        $this->nik = $insidentil['nik'];
        $this->nama = $insidentil['nama'];
        $this->alamat = $insidentil['alamat'];
        $this->tempat_lahir = $insidentil['tempat_lahir'];
        $this->tgl_lahir = $insidentil['tgl_lahir'];
        $this->jk = $insidentil['jk'];
        $this->agama = $insidentil['agama'];
        $this->pekerjaan = $insidentil['pekerjaan'];
        $this->telepon = $insidentil['telepon'];
        $this->jenis_izin = $insidentil['jenis_izin'];
        $this->nama_perusahaan = $insidentil['nama_perusahaan'];
        $this->alamat_perusahaan = $insidentil['alamat_perusahaan'];
        $this->akta_perusahaan = $insidentil['akta_perusahaan'];
        $this->npwp_perusahaan = $insidentil['npwp_perusahaan'];
        $this->nama_acara = $insidentil['nama_acara'];
        $this->lokasi_acara = $insidentil['lokasi_acara'];
        $this->jumlah_hari = $insidentil['jumlah_hari'];
        $this->tgl_awal_acara = $insidentil['tgl_awal_acara'];
        $this->tgl_akhir_acara = $insidentil['tgl_akhir_acara'];
        $this->waktu_acara = $insidentil['waktu_acara'];
        $this->luas_lokasi = $insidentil['luas_lokasi'];
        $this->lokasi_parkir = $insidentil['lokasi_parkir'];
        $this->kriteria_lokasi = $insidentil['kriteria_lokasi'];
        $this->r2 = $insidentil['r2'];
        $this->r4 = $insidentil['r4'];
        $this->potensi = $insidentil['potensi'];
        $this->setoran = $insidentil['setoran'];
        $this->dokumen = $insidentil['dokumen'];
        $this->keterangan = $insidentil['keterangan'];
        $this->status = $insidentil['status'];
        $this->merchant_id = $insidentil['merchant_id'];
        $this->no_surat = $insidentil['no_surat'];
        $this->tgl_surat = $insidentil['tgl_surat'];
    }

    public function editInsidentil()
    {
        $this->validate();

        if ($this->insidentil_id) {
            $insidentil = Insidentil::find($this->insidentil_id);

            // setting nama file document
            if ($this->dokumen == $insidentil->dokumen || $this->dokumen == null) {
                $file_dokumen = $insidentil->dokumen;
            } else {
                PrivateDocumentController::deleteStoredFile($insidentil->dokumen);
                $file_dokumen = $this->dokumen->store('dokumen_insidentil', 'local');
            }

            if ($this->status == 'Succeed' && $this->jenis_izin == 'Pajak') {
                $this->tgl_surat = Carbon::now()->format('Y-m-d');
                $this->no_surat = sprintf('%04s', $insidentil->id).'/UPTDPP-INSIDENTIL-PJK/'.$this->array_bln[Carbon::parse($this->tgl_surat)->format('n')].'/'.Carbon::parse($this->tgl_surat)->format('Y');
            }

            $insidentil->update([
                'tgl_pendaftaran' => $this->tgl_pendaftaran,
                'nik' => $this->nik,
                'nama' => $this->nama,
                'alamat' => $this->alamat,
                'tempat_lahir' => $this->tempat_lahir,
                'tgl_lahir' => $this->tgl_lahir,
                'jk' => $this->jk,
                'agama' => $this->agama,
                'pekerjaan' => $this->pekerjaan,
                'telepon' => $this->telepon,
                'jenis_izin' => $this->jenis_izin,
                'nama_perusahaan' => $this->nama_perusahaan,
                'alamat_perusahaan' => $this->alamat_perusahaan,
                'akta_perusahaan' => $this->akta_perusahaan,
                'npwp_perusahaan' => $this->npwp_perusahaan,
                'nama_acara' => $this->nama_acara,
                'lokasi_acara' => $this->lokasi_acara,
                'jumlah_hari' => $this->jumlah_hari,
                'tgl_awal_acara' => $this->tgl_awal_acara,
                'tgl_akhir_acara' => $this->tgl_akhir_acara,
                'waktu_acara' => $this->waktu_acara,
                'lokasi_parkir' => $this->lokasi_parkir,
                'kriteria_lokasi' => $this->kriteria_lokasi,
                'luas_lokasi' => $this->luas_lokasi,
                'r2' => $this->r2,
                'r4' => $this->r4,
                'potensi' => $this->potensi,
                'setoran' => $this->setoran,
                'dokumen' => $file_dokumen,
                'keterangan' => $this->keterangan,
                'merchant_id' => $this->merchant_id,
                'status' => $this->status,
                'tgl_surat' => $this->tgl_surat,
                'no_surat' => $this->no_surat,
            ]);

            $this->dispatch('insidentilEdited');

            $this->clearForm();

            $this->dispatch('insidentil-edited');
            $this->dispatch('notify', type: 'success', message: 'Data Parkir Insidentil berhasil diperbarui!');
            session()->flash('message', 'Data Parkir Insidentil berhasil diperbarui!');
        }
    }

    public function clearForm()
    {
        $this->tgl_pendaftaran = '';
        $this->nik = '';
        $this->nama = '';
        $this->alamat = '';
        $this->tempat_lahir = '';
        $this->tgl_lahir = '';
        $this->jk = '';
        $this->agama = '';
        $this->pekerjaan = '';
        $this->telepon = '';
        $this->jenis_izin = '';
        $this->nama_perusahaan = '';
        $this->alamat_perusahaan = '';
        $this->akta_perusahaan = '';
        $this->npwp_perusahaan = '';
        $this->nama_acara = '';
        $this->lokasi_acara = '';
        $this->jumlah_hari = '';
        $this->tgl_awal_acara = '';
        $this->tgl_akhir_acara = '';
        $this->waktu_acara = '';
        $this->lokasi_parkir = '';
        $this->kriteria_lokasi = '';
        $this->luas_lokasi = '';
        $this->r2 = '';
        $this->r4 = '';
        $this->potensi = '';
        $this->setoran = '';
        $this->dokumen = '';
        $this->keterangan = '';
        $this->merchant_id = '';
    }

    public function updatedPotensi($value)
    {
        if ($value != 0) {
            $this->setoran = $this->potensi / 2;
        } elseif ($value == 0) {
            $this->clearForm();
        }
    }

    public function updatedKriteriaLokasi($value)
    {
        if ($value == 'Tempat Parkir Khusus') {
            $this->jenis_izin = 'Pajak';
            $this->potensi = 0;
            $this->setoran = 0;
        } elseif ($value == 'Tepi Jalan Umum' || $value == 'Tempat Khusus Parkir') {
            $this->jenis_izin = 'Retribusi';
        }
    }
}
