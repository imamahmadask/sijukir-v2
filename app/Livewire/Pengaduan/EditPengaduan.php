<?php

namespace App\Livewire\Pengaduan;

use App\Models\Pengaduan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EditPengaduan extends Component
{
    public $pengaduanId;

    public $tgl_pengaduan;

    public $nama;

    public $telepon;

    public $titik;

    public $lokasi;

    public $foto;

    public $jenis;

    public $status;

    public $tgl_diproses;

    public $tgl_selesai_proses;

    public $edited_by;

    public $pesan;

    public $saran;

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
        return view('livewire.pengaduan.edit-pengaduan');
    }

    protected $listeners = [
        'getPengaduan' => 'showPengaduan',
    ];

    public function showPengaduan($pengaduan)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->pengaduanId = $pengaduan['id'];
        $this->tgl_pengaduan = $pengaduan['created_at'];
        $this->nama = $pengaduan['nama'];
        $this->telepon = $pengaduan['telepon'];
        $this->titik = $pengaduan['titik'];
        $this->lokasi = $pengaduan['lokasi'];
        $this->foto = $pengaduan['foto'];
        $this->jenis = $pengaduan['jenis'];
        $this->pesan = $pengaduan['pesan'];
        $this->status = $pengaduan['status'];
        $this->saran = $pengaduan['saran'];
        $this->tgl_diproses = $pengaduan['tgl_diproses'];
        $this->tgl_selesai_proses = $pengaduan['tgl_selesai_proses'];
        $this->edited_by = $pengaduan['edited_by'];
    }

    public function editPengaduan()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        if ($this->pengaduanId) {
            $tgl_diproses = $this->tgl_diproses;
            $tgl_selesai_proses = $this->tgl_selesai_proses;

            if ($this->status == 'Sedang Diproses') {
                $tgl_diproses = Carbon::now()->toDateString();
            } elseif ($this->status == 'Selesai Diproses') {
                $tgl_selesai_proses = Carbon::now()->toDateString();
            }

            $pengaduan = Pengaduan::find($this->pengaduanId);
            $pengaduan->update([
                'status' => $this->status,
                'saran' => $this->saran,
                'tgl_diproses' => $tgl_diproses,
                'tgl_selesai_proses' => $tgl_selesai_proses,
                'edited_by' => Auth::user()->name,
            ]);

            $this->dispatch('pengaduanEdited');

            $this->clearForm();

            $this->dispatch('pengaduan-edited');
            $this->dispatch('notify', type: 'success', message: 'Status pengaduan masyarakat berhasil diperbarui!');
            session()->flash('message', 'Status pengaduan masyarakat berhasil diperbarui!');
        }
    }

    public function clearForm()
    {
        $this->status = '';
        $this->saran = '';
    }
}
