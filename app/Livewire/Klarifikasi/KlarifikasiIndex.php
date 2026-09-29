<?php

namespace App\Livewire\Klarifikasi;

use App\Imports\importPeringatan;
use App\Models\Korlap;
use App\Models\SuratKlarifikasi;
use App\Models\SuratPeringatan;
use App\Support\AuditLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Surat Peringatan & Klarifikasi')]
class KlarifikasiIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $search = '';

    public $start_date;

    public $finish_date;

    public $perPage = 25;

    public $filterTipe = '';

    public $filterLunas = '';

    public $filterKorlap = '';

    public $filterConfirmed = '';

    public $klarifikasiAdd;

    public $peringatanDelete;

    public $klarifikasiPeringatanAdd;

    public $klarifikasiId;

    public $nama_jukir;

    public $korlaps;

    public $filePeringatan;

    public $peringatan_id;

    public $tahun_sp;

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

    public function render()
    {
        $peringatans = SuratPeringatan::select(
            'surat_peringatan.id as peringatan_id',
            'surat_peringatan.tipe',
            'surat_peringatan.no_sp',
            'surat_peringatan.tanggal_sp',
            'surat_peringatan.kurang_setor',
            'surat_peringatan.is_confirmed',
            'jukirs.id as jukir_id',
            'jukirs.nama_jukir',
            'merchant.merchant_name',
            'lokasis.titik_parkir',
            'lokasis.lokasi_parkir',
            'surat_klarifikasi.jml_kurang_setor',
            'surat_klarifikasi.id as klarifikasi_id',
            'korlaps.nama'
        )
            ->leftJoin('jukirs', 'jukirs.id', '=', 'surat_peringatan.jukir_id')
            ->leftJoin('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->leftJoin('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
            ->leftJoin('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->leftJoin('surat_klarifikasi', 'surat_peringatan.id', '=', 'surat_klarifikasi.surat_peringatan_id')
            ->where(function ($query) {
                $query->orWhere('jukirs.nama_jukir', 'like', '%'.$this->search.'%')
                    ->orWhere('merchant.merchant_name', 'like', '%'.$this->search.'%')
                    ->orWhere('lokasis.titik_parkir', 'like', '%'.$this->search.'%')
                    ->orWhere('surat_peringatan.no_sp', 'like', '%'.$this->search.'%');
            })
            ->where(function ($query) {
                $query->orWhere(DB::raw("CONCAT(korlaps.id, '', korlaps.nama)"), 'like', '%'.$this->filterKorlap.'%');
            })
            ->where('surat_peringatan.tipe', 'like', '%'.$this->filterTipe.'%')
            ->where('surat_peringatan.is_confirmed', 'like', '%'.$this->filterConfirmed.'%')
            ->whereYear('surat_peringatan.tanggal_sp', 'like', '%'.$this->tahun_sp.'%')
            ->orderBy('surat_peringatan.tanggal_sp', 'Desc')
            ->orderBy('surat_peringatan.tipe', 'Asc')
            ->orderBy('surat_peringatan.no_sp', 'Asc')
            ->paginate($this->perPage);

        $stats = [
            'total' => SuratPeringatan::count(),
            'belum' => SuratPeringatan::where('is_confirmed', 0)->count(),
            'sudah' => SuratPeringatan::where('is_confirmed', 1)->count(),
            'kurang_setor' => (int) SuratPeringatan::sum('kurang_setor'),
        ];

        return view('livewire.klarifikasi.klarifikasi-index', [
            'peringatans' => $peringatans,
            'stats' => $stats,
        ]);
    }

    public function mount()
    {
        $this->finish_date = Carbon::today()->toDateString();
        $this->start_date = Carbon::today()->subDays(30)->toDateString();
        $this->korlaps = Korlap::select('id', 'nama')->orderBy('nama', 'asc')->get();
    }

    protected $listeners = [
        'peringatanDeleted',
        'klarifikasiAdded',
        'klarifikasiPeringatanAdded',
    ];

    public function klarifikasiAdded() {}

    public function klarifikasiPeringatanAdded() {}

    public function peringatanDeleted() {}

    public function createKlarifikasi($id)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->klarifikasiAdd = true;
        $this->peringatanDelete = false;
        $this->klarifikasiPeringatanAdd = false;

        $peringatan = SuratPeringatan::find($id);
        $this->dispatch('getPeringatan', $peringatan);
    }

    public function createKlarifikasiPeringatan()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->klarifikasiAdd = false;
        $this->peringatanDelete = false;
        $this->klarifikasiPeringatanAdd = true;

    }

    public function deletePeringatan($id)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->peringatanDelete = true;
        $this->klarifikasiAdd = false;
        $this->klarifikasiPeringatanAdd = false;

        $this->peringatan_id = $id;

        $jukir = SuratPeringatan::find($id);

        $this->nama_jukir = $jukir->jukir->nama_jukir;
    }

    public function destroy($id)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        if ($id) {
            // Temukan peringatan yang akan dihapus
            $peringatan = SuratPeringatan::find($id);

            // Periksa apakah peringatan ditemukan
            if ($peringatan) {
                // Jika ditemukan, hapus klarifikasi yang terkait (jika ada)
                $klarifikasi = $peringatan->surat_klarifikasi;
                if ($klarifikasi) {
                    $klarifikasi->delete();
                }

                // Setelah itu, hapus peringatan itu sendiri
                $peringatan->delete();
            }
        }

        $this->dispatch('peringatan-deleted');
    }

    // Generate PDF
    public function printKlarifikasi($id)
    {
        $data = SuratKlarifikasi::findOrFail($id);

        AuditLogger::log(
            action: 'print',
            auditableType: 'SuratKlarifikasi',
            auditableId: $id,
            description: 'Mencetak PDF Surat Klarifikasi'
        );

        view()->share('data', $data);

        $pdf = Pdf::loadView('print_klarifikasi');

        return $pdf->download('Surat-Klarifikasi-'.$data['jukir']['nama_jukir'].'.pdf');

        // return view('print_peringatan');
    }

    public function injectPeringatan()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->validate([
            'filePeringatan' => 'required|mimes:xlsx,xls,csv|max:5000',
        ]);

        Excel::import(new importPeringatan, $this->filePeringatan);

        $this->dispatch('peringatanAdded');

        session()->flash('message', 'Data Peringatan Berhasil Diinject!');

        return redirect()->route('peringatan.index');
    }
}
