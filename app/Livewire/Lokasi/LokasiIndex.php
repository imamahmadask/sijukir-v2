<?php

namespace App\Livewire\Lokasi;

use App\Models\Area;
use App\Models\Korlap;
use App\Models\Lokasi;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Titik Lokasi Parkir')]
class LokasiIndex extends Component
{
    use WithPagination;

    public bool $lokasiCreate = false;

    public bool $lokasiUpdate = false;

    public bool $lokasiDelete = false;

    public ?int $lokasiId = null;

    public ?int $editLokasiId = null;

    public int $editLokasiNonce = 0;

    public ?string $titik_parkir = null;

    #[Url]
    public string $search = '';

    #[Url]
    public string $filter = '';

    #[Url]
    public string $byArea = '';

    #[Url]
    public string $pendaftaran = '';

    #[Url]
    public string $byKorlap = '';

    #[Url]
    public string $is_active = '';

    #[Url]
    public int $perPage = 25;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedByArea(): void
    {
        $this->resetPage();
    }

    public function updatedByKorlap(): void
    {
        $this->resetPage();
    }

    public function updatedPendaftaran(): void
    {
        $this->resetPage();
    }

    public function updatedIsActive(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function korlaps(): Collection
    {
        return Korlap::select('id', 'nama')
            ->orderBy('nama', 'asc')
            ->get();
    }

    #[Computed]
    public function areas(): Collection
    {
        return Area::select('id', 'Kecamatan')->get();
    }

    #[Computed]
    public function count(): array
    {
        $stats = Lokasi::selectRaw('
            SUM(CASE WHEN pendaftaran = "Baru" THEN 1 ELSE 0 END) as baru,
            SUM(CASE WHEN pendaftaran = "Ulang" THEN 1 ELSE 0 END) as ulang,
            SUM(CASE WHEN is_jukir = 1 THEN 1 ELSE 0 END) as is_jukir,
            SUM(CASE WHEN is_jukir = 0 THEN 1 ELSE 0 END) as is_no_jukir
        ')->first();

        $baru = (int) ($stats->baru ?? 0);
        $ulang = (int) ($stats->ulang ?? 0);
        $isJukir = (int) ($stats->is_jukir ?? 0);
        $isNoJukir = (int) ($stats->is_no_jukir ?? 0);
        $total = $isJukir + $isNoJukir;

        $tkp = Lokasi::whereHas('jukir')->where('jenis_lokasi', 'TKP')->count();
        $tju = Lokasi::whereHas('jukir')->where('jenis_lokasi', 'TJU')->count();

        $active = Lokasi::whereHas('jukir', function ($query) {
            $query->where('ket_jukir', '!=', 'Non Active');
        })->count();

        $non_active = Lokasi::whereDoesntHave('jukir', function ($query) {
            $query->where('ket_jukir', '!=', 'Non Active');
        })->count();

        return [
            'baru' => $baru,
            'ulang' => $ulang,
            'tkp' => $tkp,
            'tju' => $tju,
            'isJukir' => $isJukir,
            'isNoJukir' => $isNoJukir,
            'total' => $total,
            'active' => $active,
            'non_active' => $non_active,
        ];
    }

    public function createLokasi(): void
    {
        $this->lokasiCreate = true;
        $this->lokasiUpdate = false;
        $this->lokasiDelete = false;
    }

    #[On('lokasiAdded')]
    public function lokasiAdded(): void
    {
        $this->lokasiCreate = false;
    }

    #[On('lokasiEdited')]
    public function lokasiEdited(): void
    {
        $this->lokasiUpdate = false;
    }

    public function getLokasi(int $id): void
    {
        $this->lokasiUpdate = true;
        $this->lokasiDelete = false;
        $this->editLokasiId = $id;
        $this->editLokasiNonce++;
    }

    public function deleteLokasi(int $id): void
    {
        $this->lokasiUpdate = false;
        $this->lokasiDelete = true;

        $this->lokasiId = $id;
        $this->titik_parkir = Lokasi::where('id', $id)->value('titik_parkir');
    }

    public function destroy(?int $id = null): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $targetId = $id ?: $this->lokasiId;
        if ($targetId) {
            $data = Lokasi::find($targetId);
            $data?->delete();
        }

        $this->lokasiDelete = false;
        $this->dispatch('lokasi-deleted');
        $this->dispatch('notify', type: 'success', message: 'Titik lokasi parkir berhasil dihapus!');
        session()->flash('message', 'Titik lokasi parkir berhasil dihapus!');
    }

    public function render(): View
    {
        $lokasis = Lokasi::with(['area', 'kelurahan', 'jukir'])
            ->when($this->byKorlap, function ($query) {
                $query->whereHas('korlap', fn ($q) => $q->where('nama', 'like', '%'.$this->byKorlap.'%'));
            })
            ->when($this->filter, function ($query) {
                $query->where(function ($q) {
                    $q->where('jenis_lokasi', $this->filter)
                        ->orWhere('status', $this->filter)
                        ->orWhere('is_jukir', $this->filter);
                });
            })
            ->when($this->is_active !== '', function ($query) {
                $query->where('is_active', $this->is_active);
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('lokasi_parkir', 'like', '%'.$this->search.'%')
                        ->orWhere('titik_parkir', 'like', '%'.$this->search.'%')
                        ->orWhere('kategori', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->byArea, function ($query) {
                $query->where('area_id', $this->byArea);
            })
            ->when($this->pendaftaran, function ($query) {
                $query->where('pendaftaran', $this->pendaftaran);
            })
            ->orderBy('titik_parkir', 'asc')
            ->paginate($this->perPage);

        return view('livewire.lokasi.lokasi-index', [
            'lokasis' => $lokasis,
            'count' => $this->count,
            'areas' => $this->areas,
            'korlaps' => $this->korlaps,
        ]);
    }
}
