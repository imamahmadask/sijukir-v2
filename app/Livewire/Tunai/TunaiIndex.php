<?php

namespace App\Livewire\Tunai;

use App\Events\TunaiDeleted;
use App\Models\Area;
use App\Models\Jukir;
use App\Models\ParkirBerlangganan;
use App\Models\SummaryArea;
use App\Models\SummaryAreaMonth;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use App\Models\SummaryMonth;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Transaksi Tunai')]
class TunaiIndex extends Component
{
    use WithPagination;

    public $transTunaiUpdate = false;

    public $transTunaiAdd = false;

    public $transTunaiDelete = false;

    public $transTunaiId;

    public $no_kwt;

    public $search = '';

    public $perPage = 10;

    public $start_date;

    public $finish_date;

    public $bulan;

    public $tahun;

    public $jukir_id;

    public $jenis_lokasi = '';

    public $kategori = '';

    protected $listeners = [
        'transTunaiAdded',
        'transTunaiEdited',
    ];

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

    public function updatingKategori()
    {
        $this->resetPage();
    }

    public function updatingJenisLokasi()
    {
        $this->resetPage();
    }

    public function transTunaiAdded() {}

    public function transTunaiEdited() {}

    public function createTransTunai()
    {
        $this->transTunaiUpdate = false;
        $this->transTunaiDelete = false;
        $this->transTunaiAdd = true;
    }

    public function getTransTunai($id)
    {
        $this->transTunaiAdd = false;
        $this->transTunaiDelete = false;
        $this->transTunaiUpdate = true;

        $trans_tunai = TransaksiTunai::find($id);
        $this->dispatch('getTransTunai', $trans_tunai);
    }

    public function deleteTransTunai($id)
    {
        $this->transTunaiUpdate = false;
        $this->transTunaiAdd = false;
        $this->transTunaiDelete = true;

        $this->transTunaiId = $id;

        $this->no_kwt = TransaksiTunai::where('id', $id)->value('no_kwitansi');
    }

    public function destroy($id)
    {
        $data = TransaksiTunai::find($id);

        if ($data) {
            $this->bulan = Carbon::parse($data->tgl_transaksi)->format('m');
            $this->tahun = Carbon::parse($data->tgl_transaksi)->format('Y');
            $this->jukir_id = $data->jukir_id;

            $data->delete();

            // // update Summary Area
            // $this->updateSummaryArea();

            // // update Summary Month
            // $this->updateSummaryMonth();

            // // update Summary Jukir
            // $this->updateSummaryJukir($this->jukir_id);

            // Emit event
            event(new TunaiDeleted($this->bulan, $this->tahun, $this->jukir_id));
        }

        $this->transTunaiDelete = false;

        $this->dispatch('transaksi-deleted');
        $this->dispatch('notify', type: 'success', message: 'Transaksi Setoran Tunai berhasil dihapus!');
        session()->flash('message', 'Transaksi Setoran Tunai berhasil dihapus!');
    }

    public function render()
    {
        $trans_tunais = TransaksiTunai::select('trans_tunai.id', 'trans_tunai.no_kwitansi', 'trans_tunai.tgl_transaksi', 'trans_tunai.jukir_id', 'jukirs.nama_jukir', 'jukirs.kode_jukir',
            'trans_tunai.jumlah_transaksi', 'trans_tunai.dokumen', 'lokasis.titik_parkir', 'lokasis.lokasi_parkir', 'lokasis.jenis_lokasi', 'lokasis.kategori')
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
        // dd($trans_tunais);
        $jenis_lokasis = DB::table('lokasis')->select('jenis_lokasi')->distinct()->pluck('jenis_lokasi');
        $kategoris = DB::table('lokasis')->select('kategori')->distinct()->pluck('kategori');

        return view('livewire.tunai.tunai-index', [
            'trans_tunais' => $trans_tunais,
            'jenis_lokasis' => $jenis_lokasis,
            'kategoris' => $kategoris,
        ]);
    }

    public function totalNilai()
    {
        $total_nilai = TransaksiTunai::sum('jumlah_transaksi');

        return $total_nilai;
    }

    public function countTransTunai()
    {
        return TransaksiTunai::count();
    }

    public function sumTransTunai()
    {
        return TransaksiTunai::sum('jumlah_transaksi');
    }

    public function sumSelisih()
    {
        return TransaksiTunai::sum('selisih');
    }

    public function mount()
    {
        $this->finish_date = Carbon::today()->toDateString();
        $this->start_date = Carbon::today()->subDays(14)->toDateString();
    }

    // Generate PDF
    public function printTransTunai($id)
    {

        $data = TransaksiTunai::find($id);
        view()->share('data', $data);

        // $pdf = Pdf::loadView('print_tunai');
        // return $pdf->download($data['no_kwitansi'].'.pdf');

        return view('print_tunai');
    }

    public function updateSummaryArea()
    {
        $areas = Area::all();

        $awal = Carbon::parse('2021-01')->startOfMonth();
        $akhir = Carbon::parse($this->tahun.'-'.$this->bulan)->endOfMonth();

        foreach ($areas as $area) {
            // summary Area Month Year
            $areaMonthSummary = SummaryAreaMonth::firstOrCreate([
                'area_id' => $area->id,
                'bulan' => $this->bulan,
                'tahun' => $this->tahun,
            ], [
                'potensi' => Jukir::where('area_id', $area->id)
                    ->whereBetween('tgl_perjanjian', [$awal, $akhir])
                    ->where('ket_jukir', '!=', 'Non Active')
                    ->sum(DB::raw('IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan)')),
                'non_tunai' => 0,
                'kurang_setor' => 0,
            ]);

            $tunaiAreaMonthYear = TransaksiTunai::where('area_id', $area->id)
                ->whereMonth('tgl_transaksi', $this->bulan)
                ->whereYear('tgl_transaksi', $this->tahun)
                ->sum('jumlah_transaksi');

            $nonTunaiAreaMonthYear = $areaMonthSummary->non_tunai;
            $totalAreaMonthYear = $tunaiAreaMonthYear + $nonTunaiAreaMonthYear;
            $areaMonthSummary->update([
                'tunai' => $tunaiAreaMonthYear,
                'total' => $totalAreaMonthYear,
            ]);

            // Summary Area Year
            $areaSummary = SummaryArea::firstOrCreate([
                'area_id' => $area->id,
                'tahun' => $this->tahun,
            ], [
                'area' => $area->Kecamatan,
                'potensi' => Jukir::where('area_id', $area->id)
                    ->whereYear('tgl_perjanjian', '<=', $this->tahun)
                    ->where('ket_jukir', '!=', 'Non Active')
                    ->sum(DB::raw('IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan)')),
                'non_tunai' => 0,
                'jukirs' => 0,
            ]);

            $tunaiAreaYear = SummaryAreaMonth::where('area_id', $area->id)->where('tahun', $this->tahun)->sum('tunai');
            $nontunaiAreaYear = SummaryAreaMonth::where('area_id', $area->id)->where('tahun', $this->tahun)->sum('non_tunai');
            $totalAreaYear = $tunaiAreaYear + $nontunaiAreaYear;

            $areaSummary->update([
                'tunai' => $tunaiAreaYear,
                'total' => $totalAreaYear,
            ]);
        }
    }

    public function updateSummaryMonth()
    {
        $tunai = TransaksiTunai::selectRaw('DATE_FORMAT(tgl_transaksi,"%m") as bulan,
                DATE_FORMAT(tgl_transaksi,"%Y") as tahun, sum(jumlah_transaksi) as tunai,
                max(tgl_transaksi) as createdAt')
            ->groupBy('bulan', 'tahun')
            ->orderBy('createdAt', 'ASC')
            ->get();

        foreach ($tunai as $data) {
            $cek = SummaryMonth::where('bulan', $data->bulan)
                ->where('tahun', $data->tahun)->first();

            $non_tunai = TransNonTunai::where('bulan', $data->bulan)
                ->where('tahun', $data->tahun)
                ->where('status', 'SUCCEED')
                ->sum('total_nilai');

            $berlangganan = ParkirBerlangganan::where(DB::raw('DATE_FORMAT(tgl_dikeluarkan,"%m")', $data->bulan))
                ->where(DB::raw('DATE_FORMAT(tgl_dikeluarkan,"%Y")', $data->tahun))
                ->sum('jumlah');

            $total = $non_tunai + $berlangganan + $data->tunai;

            if ($cek) {
                $cek->update([
                    'tunai' => $data->tunai,
                    'total' => $total,
                    'max_createdAt' => $data->createdAt,
                ]);
            } else {
                SummaryMonth::create([
                    'bulan' => $data->bulan,
                    'tahun' => $data->tahun,
                    'tunai' => $data->tunai,
                    'berlangganan' => $berlangganan,
                    'total' => $total,
                    'max_createdAt' => $data->createdAt,
                ]);
            }
        }
    }

    public function updateSummaryJukir($id)
    {
        $jukir = Jukir::find($id);

        $tunai = TransaksiTunai::where('jukir_id', $id)
            ->whereYear('tgl_transaksi', $this->tahun)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->sum('jumlah_transaksi');

        $potensi = $jukir->uji_petik > 0 && $jukir->tgl_pkh_upl ? $jukir->potensi_bulanan_upl : $jukir->potensi_bulanan;

        $summaryJukirMonth = SummaryJukirMonth::firstOrCreate([
            'jukir_id' => $id,
            'tahun' => $this->tahun,
            'bulan' => $this->bulan,
        ], [
            'potensi' => $potensi,
            'jml_trx' => 0,
            'tunai' => $tunai,
            'non_tunai' => 0,
            'total' => 0,
            'kurang_setor' => 0,
        ]);

        $summaryJukirMonth->update([
            'tunai' => $tunai,
        ]);

        $summaryJukir = SummaryJukir::firstOrCreate([
            'jukir_id' => $id,
        ], [
            'tunai' => $tunai,
            'non_tunai' => 0,
            'jml_transaksi' => 0,
            'total' => $tunai,
            'tahun' => $this->tahun,
        ]);

        $total_tunai = SummaryJukirMonth::where('jukir_id', $id)->sum('tunai');

        $summaryJukir->update([
            'tunai' => $total_tunai,
        ]);
    }
}
