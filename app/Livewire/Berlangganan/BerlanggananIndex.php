<?php

namespace App\Livewire\Berlangganan;

use App\Models\ParkirBerlangganan;
use App\Models\SummaryKategori;
use App\Models\SummaryMonth;
use App\Support\AuditLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Parkir Berlangganan')]
class BerlanggananIndex extends Component
{
    use WithPagination;

    public $berlanggananUpdate = false;

    public $berlanggananAdd = false;

    public $berlanggananDetail = false;

    public $berlanggananDelete = false;

    public $berlanggananId;

    public ?int $editBerlanggananId = null;

    public int $editBerlanggananNonce = 0;

    public ?int $detailBerlanggananId = null;

    public int $detailBerlanggananNonce = 0;

    public $no_kwt;

    public $pecah_bulan;

    public $search = '';

    public $filter = '';

    public $bulan;

    public $tahun = '';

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

    public function render()
    {
        $this->pecah_bulan = explode('-', $this->bulan);

        $berlangganan = ParkirBerlangganan::where('jenis', 'like', '%'.$this->filter.'%')
            ->where(function ($query) {
                $query->where('nama', 'like', '%'.$this->search.'%')
                    ->orWhere('no_pol', 'like', '%'.$this->search.'%')
                    ->orWhere('nomor', 'like', '%'.$this->search.'%');
            })
            ->whereYear('tgl_dikeluarkan', $this->pecah_bulan[0])
            ->whereMonth('tgl_dikeluarkan', $this->pecah_bulan[1])
            ->orderBy('tgl_dikeluarkan', 'desc')
            ->paginate($this->perPage);

        $total = ParkirBerlangganan::whereYear('tgl_dikeluarkan', $this->pecah_bulan[0])->sum('jumlah');
        $Tmobil = ParkirBerlangganan::whereYear('tgl_dikeluarkan', $this->pecah_bulan[0])->where('jenis', 'Mobil')->sum('jumlah');
        $Ttruck = ParkirBerlangganan::whereYear('tgl_dikeluarkan', $this->pecah_bulan[0])->where('jenis', 'Truck')->sum('jumlah');

        return view('livewire.berlangganan.berlangganan-index', [
            'berlangganan' => $berlangganan,
            'total' => $total,
            'Tmobil' => $Tmobil,
            'Ttruck' => $Ttruck,
        ]);
    }

    protected $listeners = [
        'berlanggananAdded',
        'berlanggananEdited',
    ];

    public function berlanggananAdded() {}

    public function berlanggananEdited() {}

    public function createBerlangganan()
    {
        $this->berlanggananUpdate = false;
        $this->berlanggananDetail = false;
        $this->berlanggananDelete = false;

        $this->berlanggananAdd = true;
    }

    public function getBerlangganan($id)
    {
        $this->berlanggananDetail = false;
        $this->berlanggananAdd = false;
        $this->berlanggananDelete = false;

        $this->berlanggananUpdate = true;
        $this->editBerlanggananId = (int) $id;
        $this->editBerlanggananNonce++;
    }

    public function detailBerlangganan($id)
    {
        $this->berlanggananUpdate = false;
        $this->berlanggananAdd = false;
        $this->berlanggananDelete = false;

        $this->berlanggananDetail = true;
        $this->detailBerlanggananId = (int) $id;
        $this->detailBerlanggananNonce++;
    }

    // Generate PDF
    public function printBerlangganan($id)
    {
        $data = ParkirBerlangganan::findOrFail($id);

        AuditLogger::log(
            action: 'print',
            auditableType: 'ParkirBerlangganan',
            auditableId: $id,
            description: 'Mencetak Kartu Parkir Berlangganan'
        );

        view()->share('data', $data);

        $customPaper = [0, 0, 360, 360];
        $pdf = Pdf::loadView('print_berlangganan');
        // return $pdf->download($data['nomor'].'-KPB-'.$data['jenis'].'.pdf');

        return view('print_berlangganan');
    }

    public function mount()
    {
        $this->bulan = Carbon::now()->format('Y-m');
        // $this->AddToSummary();
    }

    public function AddToSummary()
    {
        $berlangganan = DB::table('parkir_berlangganans')
            ->selectRaw('DATE_FORMAT(tgl_dikeluarkan,"%M %Y") as bln, DATE_FORMAT(tgl_dikeluarkan,"%Y") as thn,
                            sum(jumlah) as jumlah, max(tgl_dikeluarkan) as createdAt')
            ->groupBy('bln', 'thn')
            ->orderBy('createdAt', 'ASC')->get();

        foreach ($berlangganan as $data) {
            $tunai = SummaryMonth::where('bulan', $data->bln)->value('tunai');
            $non_tunai = SummaryMonth::where('bulan', $data->bln)->value('non_tunai');

            if (SummaryMonth::where('bulan', $data->bln)->count() <= 0) {
                SummaryMonth::create([
                    'bulan' => $data->bln,
                    'tahun' => $data->tahun,
                    'berlangganan' => $data->jumlah,
                    'total' => $non_tunai + $tunai + $data->jumlah,
                    'max_createdAt' => $data->createdAt,
                ]);
            } else {
                SummaryMonth::where('bulan', $data->bln)
                    ->update([
                        'berlangganan' => $data->jumlah,
                        'total' => $non_tunai + $tunai + $data->jumlah,
                        'max_createdAt' => $data->createdAt,
                    ]);
            }
        }
    }

    public function deleteBerlangganan($id)
    {
        $this->berlanggananDetail = false;
        $this->berlanggananAdd = false;
        $this->berlanggananUpdate = false;
        $this->berlanggananDelete = true;

        $this->berlanggananId = $id;

        $this->no_kwt = ParkirBerlangganan::where('id', $id)->value('nomor');
    }

    public function destroy($id)
    {
        if ($id) {
            $data = ParkirBerlangganan::find($id);
            $tahun = Carbon::parse($data->tgl_dikeluarkan)->format('Y');
            $bulan = Carbon::parse($data->tgl_dikeluarkan)->format('m');

            $data->delete();

            // update
            $this->updateSummaryMonth();
            $this->updateKategori($bulan, $tahun);
        }

        $this->dispatch('berlangganan-deleted');
    }

    public function updateSummaryMonth()
    {
        $berlangganan = DB::table('parkir_berlangganans')
            ->selectRaw('DATE_FORMAT(tgl_dikeluarkan,"%m") as bln, DATE_FORMAT(tgl_dikeluarkan,"%Y") as thn,
                            sum(jumlah) as jumlah, max(tgl_dikeluarkan) as createdAt')
            ->groupBy('bln', 'thn')
            ->orderBy('createdAt', 'ASC')->get();

        foreach ($berlangganan as $data) {
            $tunai = SummaryMonth::where('bulan', $data->bln)->where('tahun', $data->thn)->value('tunai');
            $non_tunai = SummaryMonth::where('bulan', $data->bln)->where('tahun', $data->thn)->value('non_tunai');
            $total = $non_tunai + $tunai + $data->jumlah;

            if (SummaryMonth::where('bulan', $data->bln)->where('tahun', $data->thn)->count() <= 0) {
                SummaryMonth::create([
                    'bulan' => $data->bln,
                    'tahun' => $data->thn,
                    'berlangganan' => $data->jumlah,
                    'total' => $total,
                    'max_createdAt' => $data->createdAt,
                ]);
            } else {
                SummaryMonth::where('bulan', $data->bln)->where('tahun', $data->thn)
                    ->update([
                        'berlangganan' => $data->jumlah,
                        'total' => $total,
                        'max_createdAt' => $data->createdAt,
                    ]);
            }
        }
    }

    public function updateKategori($bulan, $tahun)
    {
        $totalBerlangganan = ParkirBerlangganan::whereYear('tgl_dikeluarkan', $tahun)
            ->whereMonth('tgl_dikeluarkan', $bulan)
            ->sum('jumlah');

        $summaryKategori = SummaryKategori::where('kategori', 'TJU')
            ->where('sub_kategori', 'Berlangganan')
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->first();

        if ($summaryKategori) {
            $summaryKategori->update([
                'berlangganan' => $totalBerlangganan,
                'total' => $totalBerlangganan,
            ]);
        } else {
            SummaryKategori::create([
                'tahun' => $tahun,
                'bulan' => $bulan,
                'kategori' => 'TJU',
                'sub_kategori' => 'Berlangganan',
                'tunai' => 0,
                'berlangganan' => $totalBerlangganan,
                'jml_trx' => 0,
                'non_tunai' => 0,
                'total' => $totalBerlangganan,
            ]);
        }
    }
}
