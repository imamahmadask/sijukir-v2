<?php

namespace App\Livewire\Korlap;

use App\Models\Korlap;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Data Koordinator Lapangan')]
class KorlapIndex extends Component
{
    use WithPagination;

    public $search = '';

    public $korlapUpdate = false;

    public $korlapAdd = false;

    public $korlapDelete = false;

    public $korlapId;

    public $korlap_name;
    // public $korlapDetail = false;

    public function render()
    {
        $korlaps = Korlap::with('lokasi')
            ->select('id', 'nama', 'alamat', 'telepon', 'status')
            ->where('nama', 'like', '%'.$this->search.'%')
            ->orderBy('nama')
            ->get();

        $jml = Korlap::withCount('lokasi')->get();

        return view('livewire.korlap.korlap-index', [
            'korlaps' => $korlaps,
            'jml' => $jml->sum('lokasi_count'),
        ]);
    }

    public function getQueryString()
    {
        return [];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    protected $listeners = [
        'korlapAdded',
        'korlapEdited',
    ];

    public function korlapAdded() {}

    public function korlapEdited() {}

    public function createKorlap()
    {
        $this->korlapUpdate = false;
        $this->korlapAdd = true;
    }

    public function getKorlap($id)
    {
        $this->korlapAdd = false;
        $this->korlapUpdate = true;

        $korlap = Korlap::find($id);
        $this->dispatch('getKorlap', $korlap);
    }

    public function deleteKorlap($id)
    {
        $this->korlapAdd = false;
        $this->korlapUpdate = false;
        $this->korlapDelete = true;

        $this->korlapId = $id;

        $this->korlap_name = Korlap::where('id', $id)->value('nama');
    }

    public function destroy($id)
    {
        if ($id) {
            $data = Korlap::find($id);
            $data->delete();
        }

        $this->dispatch('korlap-deleted');
    }
}
