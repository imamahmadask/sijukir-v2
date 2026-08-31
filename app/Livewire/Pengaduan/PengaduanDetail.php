<?php

namespace App\Livewire\Pengaduan;

use Livewire\Component;

class PengaduanDetail extends Component
{
    public $pengaduanId;

    public $nama;

    public $telepon;

    public $titik;

    public $lokasi;

    public $jenis;

    public $pesan;

    public $foto;

    public $tgl_pengaduan;

    public $status;

    public $saran;

    public $tgl_diproses;

    public $tgl_selesai_proses;

    public $edited_by;

    public function render()
    {
        return view('livewire.pengaduan.pengaduan-detail');
    }

    protected $listeners = [
        'detailPengaduan' => 'showPengaduan',
    ];

    public function showPengaduan($pengaduan)
    {
        $this->pengaduanId = $pengaduan['id'];
        $this->nama = $pengaduan['nama'];
        $this->telepon = $pengaduan['telepon'];
        $this->titik = $pengaduan['titik'];
        $this->lokasi = $pengaduan['lokasi'];
        $this->pesan = $pengaduan['pesan'];
        $this->foto = $pengaduan['foto'];
        $this->status = $pengaduan['status'];
        $this->jenis = $pengaduan['jenis'];
        $this->saran = $pengaduan['saran'];
        $this->tgl_pengaduan = $pengaduan['created_at'];
        $this->tgl_diproses = $pengaduan['tgl_diproses'];
        $this->tgl_selesai_proses = $pengaduan['tgl_selesai_proses'];
        $this->edited_by = $pengaduan['edited_by'];
    }
}
