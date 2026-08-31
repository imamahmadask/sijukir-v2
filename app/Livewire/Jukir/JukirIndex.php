<?php

namespace App\Livewire\Jukir;

use App\Exports\JukirExport;
use App\Models\HistoriJukir;
use App\Models\Jukir;
use App\Models\Korlap;
use App\Models\SummaryJukirMonth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Data Juru Parkir')]
class JukirIndex extends Component
{
    use WithPagination;

    public $jukirUpdate = false;

    public $jukirAdd = false;

    public $nama_jukir;

    public $korlaps;

    public $search;

    public $filter;

    public $filterArea;

    public $filterKorlap = '';

    public $active = '';

    public $perPage = 25;

    public $jukir;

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

    public function updatingFilterKorlap()
    {
        $this->resetPage();
    }

    protected $listeners = [
        'jukirAdded',
        'jukirEdited',
    ];

    public function jukirAdded()
    {
        session()->flash('message', 'Data Jukir berhasil ditambahkan!');
    }

    public function jukirEdited() {}

    public function render()
    {
        $jukirs = DB::table('jukirs')
            ->select('jukirs.id', 'jukirs.nama_jukir', 'jukirs.status', 'jukirs.kode_jukir', 'jukirs.ket_jukir', 'lokasis.titik_parkir', 'lokasis.lokasi_parkir',
                'areas.Kecamatan', 'korlaps.nama', 'merchant.merchant_name')
            ->leftjoin('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->leftjoin('areas', 'areas.id', '=', 'lokasis.area_id')
            ->leftjoin('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->leftJoin('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
            ->where(function ($query) {
                $query->orWhere('jukirs.nama_jukir', 'like', '%'.$this->search.'%')
                    ->orWhere('jukirs.kode_jukir', 'like', '%'.$this->search.'%')
                    ->orWhere('merchant.merchant_name', 'like', '%'.$this->search.'%')
                    ->orWhere('lokasis.lokasi_parkir', 'like', '%'.$this->search.'%')
                    ->orWhere('lokasis.titik_parkir', 'like', '%'.$this->search.'%');
            })
            ->where(function ($query) {
                $query->orWhere('jukirs.status', 'like', $this->filter.'%');
                $query->orWhere('merchant.vendor', 'like', $this->filter.'%');
                // $query->orWhere('jukirs.ket_jukir', 'like', $this->active.'%');
            })
            ->where(function ($query) {
                $query->orWhere('jukirs.ket_jukir', 'like', $this->active.'%');
            })
            ->where(function ($query) {
                $query->orWhere('areas.kode', 'like', '%'.$this->filterArea.'%');
            })
            ->where(function ($query) {
                $query->orWhere('korlaps.nama', 'like', '%'.$this->filterKorlap.'%');
            })
            ->orderBy('jukirs.ket_jukir', 'Asc')
            ->orderBy('merchant.merchant_name', 'asc')
            ->paginate($this->perPage);

        $counts = Jukir::select('status', 'ket_jukir')->get();

        $tunai = $counts->where('status', 'Tunai')->count();
        $non_tunai = $counts->where('status', 'Non-Tunai')->count();
        $active = $counts->where('ket_jukir', 'Active')->count();
        $non_active = $counts->where('ket_jukir', 'Non Active')->count();
        $pending = $counts->where('ket_jukir', 'Pending')->count();
        $total = $tunai + $non_tunai;

        $qren = Jukir::withWhereHas('merchant', function ($query) {
            $query->where('vendor', 'QR PTEN');
        })->count();

        $bntbs = Jukir::withWhereHas('merchant', function ($query) {
            $query->where('vendor', 'BNTBS');
        })->count();

        $count = [
            'tunai' => $tunai,
            'non_tunai' => $non_tunai,
            'active' => $active,
            'non_active' => $non_active,
            'pending' => $pending,
            'total' => $total,
            'qren' => $qren,
            'bntbs' => $bntbs,
        ];

        return view('livewire.jukir.jukir-index', [
            'jukirs' => $jukirs,
            'count' => $count,
        ]);
    }

    public function createJukir()
    {
        $this->jukirUpdate = false;
        $this->jukirAdd = true;
    }

    public function getJukir($id)
    {
        $this->jukirAdd = false;
        $this->jukirUpdate = true;

        $jukir = Jukir::find($id);
        $this->dispatch('getJukir', $jukir);
    }

    public function exportJukir()
    {
        return Excel::download(new JukirExport($this->search, $this->filter, $this->active), 'jukirs.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }

    public function mount()
    {
        $this->korlaps = Korlap::select('id', 'nama')
            ->orderBy('nama', 'asc')->get();
        // $jukirs = Jukir::where('ket_jukir', '!=', 'Non Active')->get('id');
        // for($i = 1; $i <= 4; $i++)
        // {
        //     foreach($jukirs as $data){
        //         $this->updateKompensasi($data->id, $i, 2025);
        //     }
        // }
    }

    // public function updateKompensasi($jukir_id, $bulan, $tahun){
    //     $summaryJukirMonth = SummaryJukirMonth::where('jukir_id', $jukir_id)
    //         ->where('bulan', $bulan)
    //         ->where('tahun', $tahun)
    //         ->first();

    //     if($summaryJukirMonth)
    //     {
    //         $totalKompensasi = HistoriJukir::where('jukir_id', $jukir_id)
    //             ->where('bulan_libur', $bulan)
    //             ->where('tahun_libur', $tahun)
    //             ->sum('kompensasi');

    //         $summaryJukirMonth->update([
    //             'kompensasi' => $totalKompensasi,
    //             'kurang_setor' => ($summaryJukirMonth->non_tunai + $totalKompensasi) - $summaryJukirMonth->potensi,
    //             'total' => $summaryJukirMonth->non_tunai + $summaryJukirMonth->tunai
    //         ]);
    //     }
    // }

    // public function updateJukirsByArea(){
    //     $lokasi = Lokasi::selectRaw('COUNT(jukirs.id) as jukir, areas.Kecamatan')
    //     ->join('jukirs', 'lokasis.id', '=', 'jukirs.lokasi_id')
    //     ->join('areas', 'areas.id', '=', 'lokasis.area_id')
    //     ->groupBy('lokasis.area_id')
    //     ->get();

    //     dd($lokasi);
    //     foreach($lokasi as $data){
    //         SummaryArea::where('area', $data->Kecamatan)
    //                 ->update([
    //                     'jukirs' => $data->jukir
    //         ]);
    //     }
    // }
}
