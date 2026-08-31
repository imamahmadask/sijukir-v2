<?php

namespace App\Livewire\PajakParkir;

use App\Models\PajakParkir;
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

    public function render()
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

        $stats = [
            'total' => PajakParkir::count(),
            'pihak_ketiga' => PajakParkir::where('status_pengelolaan', 'Pihak Ketiga')->count(),
            'perorangan' => PajakParkir::where('status_pengelolaan', 'Perorangan')->count(),
            'pemilik_usaha' => PajakParkir::where('status_pengelolaan', 'Pemilik Usaha')->count(),
            'rekomendasi_pihak_ketiga' => PajakParkir::where('status_pengelolaan', 'Pihak Ketiga')->where('is_rekomendasi', 1)->count(),
            'rekomendasi_perorangan' => PajakParkir::where('status_pengelolaan', 'Perorangan')->where('is_rekomendasi', 1)->count(),
            'tidak_rekomendasi_pihak_ketiga' => PajakParkir::where('status_pengelolaan', 'Pihak Ketiga')->where('is_rekomendasi', 0)->count(),
            'tidak_rekomendasi_perorangan' => PajakParkir::where('status_pengelolaan', 'Perorangan')->where('is_rekomendasi', 0)->count(),
        ];

        return view('livewire.pajak-parkir.pajak-parkir-index', [
            'pajakParkirs' => $pajakParkirs,
            'stats' => $stats,
        ]);
    }

    public function delete($id)
    {
        PajakParkir::find($id)->delete();
        session()->flash('message', 'Pajak Parkir Deleted Successfully.');
    }
}
