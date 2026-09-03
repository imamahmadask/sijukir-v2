<?php

namespace App\Livewire\NonTunai;

use App\Exports\NonTunaiExport;
use App\Models\Area;
use App\Models\SummaryArea;
use App\Models\TransNonTunai;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Transaksi Non-Tunai')]
class NonTunaiIndex extends Component
{
    use WithPagination;

    #[On('transaksi-non-tunai-updated')]
    public function refreshData(): void
    {
        $this->resetPage();
    }

    public $search;

    public $filter = '';

    public $perPage = 10;

    public $tglTransaksi = '';

    public $start_date;

    public $finish_date;

    protected $rules = [
        'start_date' => 'date|before_or_equal:finish_date',
        'finish_date' => 'date|after_or_equal:start_date|before_or_equal:today',
    ];

    // pesan error khusus
    protected $messages = [
        'start_date.before_or_equal' => 'Tgl harus sebelum finish date',
        'finish_date.after_or_equal' => 'Tgl harus setelah start date',
        'finish_date.before_or_equal' => 'Tgl tidak boleh setelah hari ini',
    ];

    // realtime validation form
    public function updated($field)
    {
        $this->validateOnly($field);
    }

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

    public function render()
    {
        $start = Carbon::createFromFormat('Y-m-d', $this->start_date)->startOfDay();
        $finish = Carbon::createFromFormat('Y-m-d', $this->finish_date)->endOfDay();

        $non_tunais = TransNonTunai::selectRaw('merchant_name, merchant_id, count(*) as jumlah, sum(total_nilai) as total, info')
            ->whereBetween('tgl_transaksi', [$start, $finish])
            ->where(function ($query) {
                $query->where('merchant_name', 'like', '%'.$this->search.'%');
                // ->orWhere('merchant_id', 'like', '%'.$this->search.'%');
            })
            ->where('info', 'like', '%'.$this->filter.'%')
            ->where('status', 'SUCCEED')
            ->orderBy('info', 'Desc')
            ->orderBy('merchant_name', 'Asc')
            ->groupBy('merchant_name', 'merchant_id', 'info')
            ->paginate($this->perPage);

        return view('livewire.non-tunai.non-tunai-index', [
            'non_tunais' => $non_tunais,
        ]);
    }

    public function exportNonTunai()
    {
        return Excel::download(new NonTunaiExport($this->start_date, $this->finish_date, $this->search, $this->filter), 'nontunai.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }

    public function totalNilai()
    {
        $total_nilai = TransNonTunai::where('status', 'SUCCEED')->sum('total_nilai');

        return $total_nilai;
    }

    public function jmlTransNonTunai()
    {
        $jmlTransaksi = TransNonTunai::where('status', 'SUCCEED')->count();

        return $jmlTransaksi;
    }

    public function mount()
    {
        $this->finish_date = Carbon::today()->toDateString();
        $this->start_date = Carbon::today()->subDays(14)->toDateString();

        // $this->updateSummaryArea();
    }

    // public function updateSummaryArea(){
    //     $area = Area::all();

    //     foreach ($area as $data) {
    //         $nontunai = TransNonTunai::where('area_id', $data->id)->where('status', 'SUCCEED')->where('tahun', 2023)->sum('total_nilai');
    //         $tunai = SummaryArea::where('area_id', $data->id)->value('tunai');
    //         $total = $tunai + $nontunai;

    //         SummaryArea::where('area_id', $data->id)->where('tahun', 2023)
    //                 ->update([
    //                     'non_tunai' => $nontunai,
    //                     'total' => $total
    //         ]);
    //     }
    // }
}
