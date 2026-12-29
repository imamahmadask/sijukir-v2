<?php

namespace App\Livewire\Pengaduan;

use App\Models\Pengaduan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class EditPengaduan extends Component
{
    public ?int $pengaduanId = null;

    public $tgl_pengaduan;

    public ?string $nama = null;

    public ?string $telepon = null;

    public ?string $titik = null;

    public ?string $lokasi = null;

    public ?string $foto = null;

    public ?string $jenis = null;

    public ?string $status = null;

    public ?string $tgl_diproses = null;

    public ?string $tgl_selesai_proses = null;

    public ?string $edited_by = null;

    public ?string $pesan = null;

    public ?string $saran = null;

    public function mount(?int $pengaduanId = null): void
    {
        if ($pengaduanId) {
            $this->showPengaduan($pengaduanId);
        }
    }

    public function render()
    {
        return view('livewire.pengaduan.edit-pengaduan');
    }

    #[On('getPengaduan')]
    public function showPengaduan(mixed $pengaduan): void
    {
        abort_unless(Auth::check() && in_array(Auth::user()->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $id = is_array($pengaduan) ? ($pengaduan['id'] ?? null) : (is_object($pengaduan) ? $pengaduan->id : $pengaduan);
        $model = $id ? Pengaduan::find($id) : null;
        if (! $model) {
            return;
        }

        $this->pengaduanId = $model->id;
        $this->tgl_pengaduan = $model->created_at;
        $this->nama = $model->nama;
        $this->telepon = $model->telepon;
        $this->titik = $model->titik;
        $this->lokasi = $model->lokasi;
        $this->foto = $model->foto;
        $this->jenis = $model->jenis;
        $this->pesan = $model->pesan;
        $this->status = $model->status;
        $this->saran = $model->saran;
        $this->tgl_diproses = $model->tgl_diproses;
        $this->tgl_selesai_proses = $model->tgl_selesai_proses;
        $this->edited_by = $model->edited_by;
    }

    public function editPengaduan(): void
    {
        abort_unless(Auth::check() && in_array(Auth::user()->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        if ($this->pengaduanId) {
            $tglDiproses = $this->tgl_diproses;
            $tglSelesaiProses = $this->tgl_selesai_proses;

            if ($this->status == 'Sedang Diproses') {
                $tglDiproses = Carbon::now()->toDateString();
            } elseif ($this->status == 'Selesai Diproses') {
                $tglSelesaiProses = Carbon::now()->toDateString();
            }

            $pengaduan = Pengaduan::find($this->pengaduanId);
            if ($pengaduan) {
                $data = [
                    'status' => $this->status,
                    'saran' => $this->saran,
                    'tgl_diproses' => $tglDiproses,
                    'tgl_selesai_proses' => $tglSelesaiProses,
                    'edited_by' => Auth::user()->name,
                ];

                if (Auth::user()->role === 'admin' && $pengaduan->isUnread()) {
                    $data['read_at'] = now();
                    $data['read_by'] = Auth::user()->name;
                }

                $pengaduan->update($data);
            }

            $this->dispatch('pengaduanEdited');
            $this->dispatch('pengaduanRead');

            $this->clearForm();

            $this->dispatch('pengaduan-edited');
            $this->dispatch('notify', type: 'success', message: 'Status pengaduan masyarakat berhasil diperbarui!');
            session()->flash('message', 'Status pengaduan masyarakat berhasil diperbarui!');
        }
    }

    public function clearForm(): void
    {
        $this->status = '';
        $this->saran = '';
    }
}
