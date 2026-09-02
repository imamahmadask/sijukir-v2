<?php

namespace App\Livewire\Potensi;

use App\Models\Area;
use App\Models\Korlap;
use App\Models\PotensiTitik;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Potensi Titik Baru')]
class PotensiIndex extends Component
{
    use WithPagination;

    public $areas;

    public $korlaps;

    public $potensiUpdate = false;

    public $potensiAdd = false;

    public $potensiDelete = false;

    public $potensi_id;

    public $search = '';

    public $byArea = '';

    public $byKorlap = '';

    public $perPage = 25;

    protected $listeners = [
        'potensiAdded',
        'potensiEdited',
    ];

    public function getQueryString()
    {
        return [];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function potensiAdded() {}

    public function potensiEdited() {}

    public function render()
    {
        $potensi = PotensiTitik::with('korlap', 'area')
            ->where('titik', 'like', '%'.$this->search.'%')
            ->withWhereHas('korlap', function ($query) {
                $query->where('nama', 'like', '%'.$this->byKorlap.'%');
            })
            ->where(function ($query) {
                $query->where('area_id', 'like', '%'.$this->byArea.'%');
            })
            ->simplePaginate($this->perPage);

        return view('livewire.potensi.potensi-index', [
            'potensi' => $potensi,
        ]);
    }

    public function mount()
    {
        $this->korlaps = Korlap::select('id', 'nama')
            ->orderBy('nama', 'asc')->get();
        $this->areas = Area::all();
    }

    public function createPotensi()
    {
        $this->potensiUpdate = false;
        $this->potensiDelete = false;
        $this->potensiAdd = true;
    }

    public function getPotensi($id)
    {
        $this->potensiAdd = false;
        $this->potensiDelete = false;
        $this->potensiUpdate = true;

        $potensi = PotensiTitik::find($id);
        $this->dispatch('getPotensi', $potensi);
    }

    public function deletePotensi($id)
    {
        $this->potensiUpdate = false;
        $this->potensiAdd = false;
        $this->potensiDelete = true;

        $this->potensi_id = $id;
    }

    public function destroy($id)
    {
        if ($id) {
            $data = PotensiTitik::find($id);

            if ($data) {
                // Pastikan disk yang digunakan sesuai
                $fileExists = Storage::disk('public')->exists($data->gambar);

                // Hapus file jika ditemukan
                if ($fileExists) {
                    Storage::disk('public')->delete($data->gambar);
                } else {
                    // Gunakan file_exists jika Storage tidak mendeteksi
                    $filePath = storage_path('app/public/'.$data->gambar);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }

                // Hapus data utama
                $data->delete();
            }
        }

        $this->dispatch('potensi-deleted');
        $this->dispatch('notify', type: 'success', message: 'Data Potensi Titik Baru berhasil dihapus!');
        session()->flash('message', 'Data Potensi Titik Baru berhasil dihapus!');
    }
}
