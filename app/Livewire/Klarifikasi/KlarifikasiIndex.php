<?php

namespace App\Livewire\Klarifikasi;

use App\Imports\importPeringatan;
use App\Models\Korlap;
use App\Models\SuratKlarifikasi;
use App\Models\SuratPeringatan;
use App\Services\SuratWordService;
use App\Support\AuditLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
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

    public $selectedPeringatanId = null;

    public $nama_jukir;

    public $korlaps;

    public $filePeringatan;

    public $peringatan_id;

    public $tahun_sp;

    public $showInject = false;

    public $initialTipePeringatan = 'SP 1';

    public $initialJukirPeringatan = '';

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
            'surat_klarifikasi.is_lunas',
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

        // Kumpulkan daftar surat yang sudah dimiliki masing-masing jukir pada halaman ini
        $jukirIds = collect($peringatans->items())->pluck('jukir_id')->filter()->unique()->values()->toArray();
        $riwayatTipePerJukir = [];
        $riwayatDetailPerJukir = [];
        if (! empty($jukirIds)) {
            $existingSps = SuratPeringatan::whereIn('jukir_id', $jukirIds)
                ->select('id', 'jukir_id', 'tipe', 'tanggal_sp')
                ->orderBy('tanggal_sp', 'asc')
                ->orderBy('id', 'asc')
                ->get();
            foreach ($existingSps as $item) {
                $riwayatTipePerJukir[$item->jukir_id][] = $item->tipe;
                $riwayatDetailPerJukir[$item->jukir_id][] = [
                    'id' => $item->id,
                    'tipe' => $item->tipe,
                    'tanggal_sp' => $item->tanggal_sp ? $item->tanggal_sp->format('Y-m-d') : '',
                ];
            }
        }

        $stats = [
            'total' => SuratPeringatan::count(),
            'belum' => SuratPeringatan::where('is_confirmed', 0)->count(),
            'sudah' => SuratPeringatan::where('is_confirmed', 1)->count(),
            'kurang_setor' => (int) SuratPeringatan::sum('kurang_setor'),
        ];

        return view('livewire.klarifikasi.klarifikasi-index', [
            'peringatans' => $peringatans,
            'stats' => $stats,
            'riwayatTipePerJukir' => $riwayatTipePerJukir,
            'riwayatDetailPerJukir' => $riwayatDetailPerJukir,
        ]);
    }

    public function mount()
    {
        $this->finish_date = Carbon::today()->toDateString();
        $this->start_date = Carbon::today()->subDays(30)->toDateString();
        $this->korlaps = Korlap::select('id', 'nama')->orderBy('nama', 'asc')->get();
    }

    public function closeModal(): void
    {
        $this->klarifikasiAdd = false;
        $this->klarifikasiPeringatanAdd = false;
        $this->peringatanDelete = false;
        $this->selectedPeringatanId = null;
    }

    #[On('closeModal')]
    public function handleCloseModal(): void
    {
        $this->closeModal();
    }

    #[On('klarifikasiAdded')]
    #[On('klarifikasi-added')]
    public function klarifikasiAdded(): void
    {
        $this->closeModal();
        $this->resetPage();
    }

    #[On('klarifikasiPeringatanAdded')]
    #[On('peringatanAdded')]
    #[On('peringatan-added')]
    public function peringatanAdded(): void
    {
        $this->closeModal();
        $this->resetPage();
    }

    #[On('peringatanDeleted')]
    #[On('peringatan-deleted')]
    public function peringatanDeleted(): void
    {
        $this->closeModal();
        $this->resetPage();
    }

    public function createKlarifikasi($id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->selectedPeringatanId = $id;
        $this->klarifikasiAdd = true;
        $this->peringatanDelete = false;
        $this->klarifikasiPeringatanAdd = false;

        $peringatan = SuratPeringatan::with(['jukir.summaryJukirMonth', 'jukir.lokasi'])->find($id);
        if ($peringatan) {
            $this->dispatch('getPeringatan', $peringatan->toArray());
        }
    }

    public function createKlarifikasiPeringatan($tipe = 'SP 1', $jukirId = ''): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->initialTipePeringatan = $tipe ?: 'SP 1';
        $this->initialJukirPeringatan = $jukirId ?: '';

        $this->selectedPeringatanId = null;
        $this->klarifikasiAdd = false;
        $this->peringatanDelete = false;
        $this->klarifikasiPeringatanAdd = true;

        $this->dispatch('presetPeringatan', $this->initialTipePeringatan, $this->initialJukirPeringatan);
    }

    public function deletePeringatan($id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->peringatanDelete = true;
        $this->klarifikasiAdd = false;
        $this->klarifikasiPeringatanAdd = false;

        $this->peringatan_id = $id;

        $sp = SuratPeringatan::with('jukir')->find($id);

        $this->nama_jukir = $sp?->jukir?->nama_jukir ?? 'Juru Parkir';
    }

    public function destroy($id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        if ($id) {
            $peringatan = SuratPeringatan::find($id);
            if ($peringatan) {
                $peringatan->surat_klarifikasi?->delete();
                $peringatan->delete();
            }
        }

        $this->closeModal();
        $this->dispatch('peringatan-deleted');
        $this->dispatch('notify', type: 'success', message: 'Surat Peringatan berhasil dihapus.');
        session()->flash('message', 'Surat Peringatan berhasil dihapus.');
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

    // Download Dokumen Word (.docx) Hasil Mail Merge
    public function downloadPeringatanDocx($id)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $sp = SuratPeringatan::findOrFail($id);

        return SuratWordService::downloadDocx($sp);
    }

    // Download Master Template Word (.docx)
    public function downloadTemplate($tipe = 'sp1')
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $path = SuratWordService::getTemplatePath($tipe);
        if (! file_exists($path)) {
            abort(404, 'File template tidak ditemukan.');
        }

        return response()->download($path, basename($path));
    }

    public function toggleInject(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->showInject = ! $this->showInject;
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
