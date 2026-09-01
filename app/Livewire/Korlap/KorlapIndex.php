<?php

namespace App\Livewire\Korlap;

use App\Models\Korlap;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Data Koordinator Lapangan')]
class KorlapIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public bool $korlapUpdate = false;

    public bool $korlapAdd = false;

    public bool $korlapDelete = false;

    public ?int $korlapId = null;

    public ?string $korlap_name = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[On('korlapAdded')]
    public function korlapAdded(): void
    {
        $this->korlapAdd = false;
        session()->flash('message', 'Data Koordinator berhasil ditambahkan!');
    }

    #[On('korlapEdited')]
    public function korlapEdited(): void
    {
        $this->korlapUpdate = false;
    }

    public function createKorlap(): void
    {
        $this->korlapDelete = false;
        $this->korlapUpdate = false;
        $this->korlapAdd = true;
    }

    public function getKorlap(int $id): void
    {
        $this->korlapDelete = false;
        $this->korlapAdd = false;
        $this->korlapUpdate = true;

        $korlap = Korlap::find($id);
        $this->dispatch('getKorlap', $korlap);
    }

    public function deleteKorlap(int $id): void
    {
        $this->korlapAdd = false;
        $this->korlapUpdate = false;
        $this->korlapDelete = true;

        $this->korlapId = $id;
        $this->korlap_name = Korlap::where('id', $id)->value('nama');
    }

    public function destroy(?int $id = null): void
    {
        $targetId = $id ?: $this->korlapId;
        if ($targetId) {
            $data = Korlap::find($targetId);
            $data?->delete();
        }

        $this->korlapDelete = false;
        $this->dispatch('korlap-deleted');
    }

    #[Computed]
    public function totalTitik(): int
    {
        return (int) Korlap::withCount('lokasi')->get()->sum('lokasi_count');
    }

    public function render(): View
    {
        $korlaps = Korlap::with('lokasi')
            ->select('id', 'nama', 'alamat', 'telepon', 'status')
            ->when($this->search, function ($query) {
                $query->where('nama', 'like', '%'.$this->search.'%');
            })
            ->orderBy('nama')
            ->get();

        return view('livewire.korlap.korlap-index', [
            'korlaps' => $korlaps,
            'jml' => $this->totalTitik,
        ]);
    }
}
