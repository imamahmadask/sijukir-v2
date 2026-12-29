<?php

namespace App\Livewire\Tunai;

use App\Jobs\SyncTunaiPeriodSummary;
use App\Models\TransaksiTunai;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Transaksi Tunai')]
class TunaiIndex extends Component
{
    use WithPagination;

    public bool $transTunaiUpdate = false;

    public bool $transTunaiAdd = false;

    public bool $transTunaiDelete = false;

    public $transTunaiId;

    public $no_kwt;

    public string $search = '';

    public int $perPage = 10;

    public $start_date;

    public $finish_date;

    public $bulan;

    public $tahun;

    public $jukir_id;

    public string $jenis_lokasi = '';

    public string $kategori = '';

    /** @var array<int, string> */
    protected $listeners = [
        'transTunaiAdded',
        'transTunaiEdited',
    ];

    /** @var array<string, string> */
    protected $rules = [
        'start_date' => 'date|before_or_equal:finish_date',
        'finish_date' => 'date|after_or_equal:start_date|before_or_equal:today',
    ];

    /** @var array<string, string> */
    protected $messages = [
        'start_date.before_or_equal' => 'Tgl harus sebelum finish date',
        'finish_date.after_or_equal' => 'Tgl harus setelah start date',
        'finish_date.before_or_equal' => 'Tgl tidak boleh setelah hari ini',
    ];

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    /**
     * @return array<int, string>
     */
    public function getQueryString(): array
    {
        return [];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingKategori(): void
    {
        $this->resetPage();
    }

    public function updatingJenisLokasi(): void
    {
        $this->resetPage();
    }

    public function transTunaiAdded(): void {}

    public function transTunaiEdited(): void {}

    public function createTransTunai(): void
    {
        $this->transTunaiUpdate = false;
        $this->transTunaiDelete = false;
        $this->transTunaiAdd = true;
    }

    public function getTransTunai($id): void
    {
        $this->transTunaiAdd = false;
        $this->transTunaiDelete = false;
        $this->transTunaiUpdate = true;

        $transTunai = TransaksiTunai::find($id);
        $this->dispatch('getTransTunai', $transTunai);
    }

    public function deleteTransTunai($id): void
    {
        $this->transTunaiUpdate = false;
        $this->transTunaiAdd = false;
        $this->transTunaiDelete = true;

        $this->transTunaiId = $id;

        $this->no_kwt = TransaksiTunai::where('id', $id)->value('no_kwitansi');
    }

    public function destroy($id): void
    {
        $data = TransaksiTunai::find($id);

        if ($data) {
            $parsedDate = Carbon::parse($data->tgl_transaksi);
            $this->bulan = (int) $parsedDate->format('n');
            $this->tahun = (int) $parsedDate->format('Y');
            $this->jukir_id = (int) $data->jukir_id;

            $data->delete();

            SyncTunaiPeriodSummary::dispatch($this->tahun, $this->bulan, [$this->jukir_id]);
        }

        $this->transTunaiDelete = false;

        $this->dispatch('transaksi-deleted');
        $this->dispatch('notify', type: 'success', message: 'Transaksi Setoran Tunai berhasil dihapus!');
        session()->flash('message', 'Transaksi Setoran Tunai berhasil dihapus!');
    }

    public function render()
    {
        $transTunais = TransaksiTunai::select(
            'trans_tunai.id',
            'trans_tunai.no_kwitansi',
            'trans_tunai.tgl_transaksi',
            'trans_tunai.jukir_id',
            'jukirs.nama_jukir',
            'jukirs.kode_jukir',
            'trans_tunai.jumlah_transaksi',
            'trans_tunai.dokumen',
            'lokasis.titik_parkir',
            'lokasis.lokasi_parkir',
            'lokasis.jenis_lokasi',
            'lokasis.kategori'
        )
            ->whereBetween('trans_tunai.tgl_transaksi', [$this->start_date, $this->finish_date])
            ->where(function ($query) {
                $query->where('trans_tunai.no_kwitansi', 'like', '%'.$this->search.'%')
                    ->orWhere('jukirs.nama_jukir', 'like', '%'.$this->search.'%');
            })
            ->when($this->jenis_lokasi, function ($query) {
                $query->where('lokasis.jenis_lokasi', $this->jenis_lokasi);
            })
            ->when($this->kategori, function ($query) {
                $query->where('lokasis.kategori', $this->kategori);
            })
            ->join('jukirs', 'jukirs.id', '=', 'trans_tunai.jukir_id')
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->orderBy('trans_tunai.tgl_transaksi', 'Desc')
            ->paginate($this->perPage);

        $jenisLokasis = DB::table('lokasis')->select('jenis_lokasi')->distinct()->pluck('jenis_lokasi');
        $kategoris = DB::table('lokasis')->select('kategori')->distinct()->pluck('kategori');

        return view('livewire.tunai.tunai-index', [
            'trans_tunais' => $transTunais,
            'jenis_lokasis' => $jenisLokasis,
            'kategoris' => $kategoris,
        ]);
    }

    public function totalNilai(): int|float|string
    {
        return TransaksiTunai::sum('jumlah_transaksi');
    }

    public function countTransTunai(): int
    {
        return TransaksiTunai::count();
    }

    public function sumTransTunai(): int|float|string
    {
        return TransaksiTunai::sum('jumlah_transaksi');
    }

    public function sumSelisih(): int|float|string
    {
        return TransaksiTunai::sum('selisih');
    }

    public function mount(): void
    {
        $this->finish_date = Carbon::today()->toDateString();
        $this->start_date = Carbon::today()->subDays(14)->toDateString();
    }

    public function printTransTunai($id)
    {
        $data = TransaksiTunai::find($id);
        view()->share('data', $data);

        return view('print_tunai');
    }
}
