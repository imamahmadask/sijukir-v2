<?php

namespace App\Livewire\Pengaduan;

use App\Models\Pengaduan;
use App\Support\PdpMasker;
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

    public $read_at;

    public $read_by;

    public function mount(?int $pengaduanId = null): void
    {
        if ($pengaduanId) {
            $pengaduan = Pengaduan::find($pengaduanId);
            if ($pengaduan) {
                $this->showPengaduan($pengaduan);
            }
        }
    }

    public function render()
    {
        return view('livewire.pengaduan.pengaduan-detail');
    }

    protected $listeners = [
        'detailPengaduan' => 'showPengaduan',
    ];

    public function showPengaduan($pengaduan)
    {
        $isPrivileged = in_array(auth()->user()?->role, ['admin', 'user'], true);

        $this->pengaduanId = $pengaduan['id'] ?? null;
        $this->nama = $isPrivileged ? ($pengaduan['nama'] ?? null) : PdpMasker::maskName($pengaduan['nama'] ?? null);
        $this->telepon = $isPrivileged ? ($pengaduan['telepon'] ?? null) : PdpMasker::maskPhone($pengaduan['telepon'] ?? null);
        $this->titik = $pengaduan['titik'] ?? null;
        $this->lokasi = $pengaduan['lokasi'] ?? null;
        $this->pesan = $pengaduan['pesan'] ?? null;
        $this->foto = $pengaduan['foto'] ?? null;
        $this->status = $pengaduan['status'] ?? null;
        $this->jenis = $pengaduan['jenis'] ?? null;
        $this->saran = $pengaduan['saran'] ?? null;
        $this->tgl_pengaduan = $pengaduan['created_at'] ?? null;
        $this->tgl_diproses = $pengaduan['tgl_diproses'] ?? null;
        $this->tgl_selesai_proses = $pengaduan['tgl_selesai_proses'] ?? null;
        $this->edited_by = $pengaduan['edited_by'] ?? null;
        $this->read_at = $pengaduan['read_at'] ?? null;
        $this->read_by = $pengaduan['read_by'] ?? null;
    }
}
