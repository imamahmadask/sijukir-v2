<?php

namespace App\Livewire\PajakParkir;

use App\Models\PajakParkir;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Pajak Parkir')]
class PajakParkirIndex extends Component
{
    use WithPagination;

    public $search = '';

    public $perPage = 10;

    public $status_pengelolaan = '';

    public $is_rekomendasi = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusPengelolaan()
    {
        $this->resetPage();
    }

    public function updatingIsRekomendasi()
    {
        $this->resetPage();
    }

    #[Computed]
    public function stats(): array
    {
        $raw = PajakParkir::query()
            ->selectRaw('
                COUNT(*) as total,
                COUNT(CASE WHEN status_pengelolaan = "Pihak Ketiga" THEN 1 END) as pihak_ketiga,
                COUNT(CASE WHEN status_pengelolaan = "Perorangan" THEN 1 END) as perorangan,
                COUNT(CASE WHEN status_pengelolaan = "Pemilik Usaha" THEN 1 END) as pemilik_usaha,
                COUNT(CASE WHEN status_pengelolaan = "Pihak Ketiga" AND is_rekomendasi = 1 THEN 1 END) as rekomendasi_pihak_ketiga,
                COUNT(CASE WHEN status_pengelolaan = "Perorangan" AND is_rekomendasi = 1 THEN 1 END) as rekomendasi_perorangan,
                COUNT(CASE WHEN status_pengelolaan = "Pihak Ketiga" AND is_rekomendasi = 0 THEN 1 END) as tidak_rekomendasi_pihak_ketiga,
                COUNT(CASE WHEN status_pengelolaan = "Perorangan" AND is_rekomendasi = 0 THEN 1 END) as tidak_rekomendasi_perorangan
            ')
            ->first();

        return [
            'total' => (int) ($raw->total ?? 0),
            'pihak_ketiga' => (int) ($raw->pihak_ketiga ?? 0),
            'perorangan' => (int) ($raw->perorangan ?? 0),
            'pemilik_usaha' => (int) ($raw->pemilik_usaha ?? 0),
            'rekomendasi_pihak_ketiga' => (int) ($raw->rekomendasi_pihak_ketiga ?? 0),
            'rekomendasi_perorangan' => (int) ($raw->rekomendasi_perorangan ?? 0),
            'tidak_rekomendasi_pihak_ketiga' => (int) ($raw->tidak_rekomendasi_pihak_ketiga ?? 0),
            'tidak_rekomendasi_perorangan' => (int) ($raw->tidak_rekomendasi_perorangan ?? 0),
        ];
    }

    public function render(): View
    {
        $pajakParkirs = PajakParkir::query();

        if ($this->search) {
            $pajakParkirs->where(function ($query) {
                $query->where('nama_objek', 'like', '%'.$this->search.'%')
                    ->orWhere('alamat_objek', 'like', '%'.$this->search.'%')
                    ->orWhere('npwpd', 'like', '%'.$this->search.'%')
                    ->orWhere('nama_pengelola', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->status_pengelolaan) {
            $pajakParkirs->where('status_pengelolaan', $this->status_pengelolaan);
        }

        if ($this->is_rekomendasi !== '') {
            $pajakParkirs->where('is_rekomendasi', $this->is_rekomendasi);
        }

        $pajakParkirs = $pajakParkirs->orderBy('nama_objek', 'asc')->paginate($this->perPage);

        return view('livewire.pajak-parkir.pajak-parkir-index', [
            'pajakParkirs' => $pajakParkirs,
            'stats' => $this->stats,
        ]);
    }

    public function delete($id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        PajakParkir::find($id)?->delete();
        $this->dispatch('notify', type: 'success', message: 'Data Pajak Parkir berhasil dihapus!');
        session()->flash('message', 'Data Pajak Parkir berhasil dihapus!');
    }
}
