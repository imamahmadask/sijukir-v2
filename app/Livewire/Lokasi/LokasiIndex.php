<?php

namespace App\Livewire\Lokasi;

use App\Models\Area;
use App\Models\Korlap;
use App\Models\Lokasi;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Titik Lokasi Parkir')]
class LokasiIndex extends Component
{
    use WithPagination;

    public $lokasiUpdate = false;

    public $lokasiDelete = false;

    public $lokasiId;

    public $titik_parkir;

    public $jml_no_jukir;

    public $jml_jukir;

    public $lokasi;

    public $jukir;

    public $korlaps;

    public $areas;

    public $search = '';

    public $filter = '';

    public $byArea = '';

    public $pendaftaran = '';

    public $byKorlap = '';

    public $is_active = '';

    public $perPage = 25;

    public function getQueryString()
    {
        return [];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilter()
    {
        $this->resetPage();
    }

    public function updatingByArea()
    {
        $this->resetPage();
    }

    public function updatingByKorlap()
    {
        $this->resetPage();
    }

    public function updatingPendaftaran()
    {
        $this->resetPage();
    }

    public function createLokasi()
    {
        return redirect()->route('registrasi-lokasi');
    }

    public function render()
    {
        $lokasis = Lokasi::with(['area', 'kelurahan', 'jukir'])
            ->withWhereHas('korlap', function ($query) {
                $query->where('nama', 'like', '%'.$this->byKorlap.'%');
            })
            ->where(function ($query) {
                $query->where('jenis_lokasi', 'like', '%'.$this->filter.'%')
                    ->orWhere('status', '=', $this->filter)
                    ->orWhere('is_jukir', '=', $this->filter);
            })
            ->where(function ($query) {
                $query->orWhere('is_active', 'like', '%'.$this->is_active.'%');
            })
            ->where(function ($query) {
                $query->where('lokasi_parkir', 'like', '%'.$this->search.'%')
                    ->orWhere('titik_parkir', 'like', '%'.$this->search.'%')
                    ->orWhere('kategori', 'like', '%'.$this->search.'%');
            })
            ->where(function ($query) {
                $query->where('area_id', 'like', '%'.$this->byArea.'%');
            })
            ->where(function ($query) {
                $query->orWhere('pendaftaran', 'like', '%'.$this->pendaftaran.'%');
            })
            ->orderBy('titik_parkir', 'asc')
            ->paginate($this->perPage);

        $lokasi = Lokasi::all();

        $baru = $lokasi->where('pendaftaran', 'Baru')->count();
        $ulang = $lokasi->where('pendaftaran', 'Ulang')->count();
        $tkp = Lokasi::whereHas('jukir')->where('jenis_lokasi', 'TKP')->count();
        $tju = Lokasi::whereHas('jukir')->where('jenis_lokasi', 'TJU')->count();
        $isJukir = $lokasi->where('is_jukir', 1)->count();
        $isNoJukir = $lokasi->where('is_jukir', 0)->count();
        $total = $isJukir + $isNoJukir;
        $active = Lokasi::whereHas('jukir', function ($query) {
            $query->where('ket_jukir', '!=', 'Non Active');
        })->count();
        $non_active = Lokasi::whereDoesntHave('jukir', function ($query) {
            $query->where('ket_jukir', '!=', 'Non Active');
        })->count();

        $count = [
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

        return view('livewire.lokasi.lokasi-index', [
            'lokasis' => $lokasis,
            'count' => $count,
        ]);
    }

    protected $listeners = [
        'lokasiEdited',
    ];

    public function lokasiEdited() {}

    public function getLokasi($id)
    {
        $this->lokasiUpdate = true;

        $lokasi = Lokasi::find($id);
        $this->dispatch('getLokasi', $lokasi);
    }

    public function mount()
    {
        $this->korlaps = Korlap::select('id', 'nama')
            ->orderBy('nama', 'asc')->get();
        $this->areas = Area::all();
    }

    public function deleteLokasi($id)
    {
        $this->lokasiUpdate = false;
        $this->lokasiDelete = true;

        $this->lokasiId = $id;

        $this->titik_parkir = Lokasi::where('id', $id)->value('titik_parkir');
    }

    public function destroy($id)
    {
        if ($id) {
            $data = Lokasi::find($id);
            $data->delete();
        }

        $this->dispatch('lokasi-deleted');
    }

    // public function countJukirs(){
    //     return Lokasi::with('jukir')->count();
    // }
}
