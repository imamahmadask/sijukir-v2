<?php

namespace App\Livewire\Insidentil;

use App\Models\Insidentil;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateInsidentil extends Component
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

    public $lokasi_parkir;

    public $luas_lokasi;

    public $r2;

    public $r4;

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

    public function render()
    {
        return view('livewire.insidentil.create-insidentil');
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
        'potensi' => 'required',
        'setoran' => 'required',
        'r2' => 'required|numeric',
        'r4' => 'required|numeric',
        'jenis_izin' => 'required',
        'kriteria_lokasi' => 'required',
        'jumlah_hari' => 'required',
        // 'dokumen' => 'mimes:pdf|max:2000'
    ];

    // realtime validation form
    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function addInsidentil()
    {
        $this->validate();

        $this->merchant_id = 123456;

        // Setting insert dokumen
        if ($this->dokumen != null) {
            $nama_dokumen = $this->nama_acara.'_'.$this->tgl_awal_acara.'.'.$this->dokumen->extension();
            $file_dokumen = $this->dokumen->storeAs('dokumen_insidentil', $nama_dokumen, 'public');
        } else {
            $file_dokumen = '-';
        }

        Insidentil::create([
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
        ]);

        $this->dispatch('insidentilAdded');

        $this->clearForm();

        $this->dispatch('insidentil-added');
        $this->dispatch('notify', type: 'success', message: 'Data Parkir Insidentil berhasil ditambahkan!');
        session()->flash('message', 'Data Parkir Insidentil berhasil ditambahkan!');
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
        } elseif ($value == 'Tepi Jalan Umum' || $value == 'Tempat Khusus Parkir') {
            $this->jenis_izin = 'Retribusi';
        }
    }
}
