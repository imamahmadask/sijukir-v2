<?php

namespace App\Livewire\Jukir;

use App\Exports\JukirExport;
use App\Models\Jukir;
use App\Models\Korlap;
use App\Services\JukirComplianceScoreService;
use App\Support\AuditLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

#[Title('Data Juru Parkir')]
class JukirIndex extends Component
{
    use WithPagination;

    public bool $jukirUpdate = false;

    public bool $jukirAdd = false;

    public ?int $editJukirId = null;

    public int $editNonce = 0;

    public ?string $nama_jukir = null;

    #[Url]
    public string $search = '';

    #[Url]
    public string $filter = '';

    #[Url]
    public string $filterArea = '';

    #[Url]
    public string $filterKorlap = '';

    #[Url]
    public string $active = '';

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

    public function updatedFilterArea(): void
    {
        $this->resetPage();
    }

    public function updatedFilterKorlap(): void
    {
        $this->resetPage();
    }

    public function updatedActive(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    #[On('jukirAdded')]
    public function jukirAdded(): void
    {
        $this->jukirAdd = false;
        $this->dispatch('notify', type: 'success', message: 'Data Jukir berhasil ditambahkan!');
        session()->flash('message', 'Data Jukir berhasil ditambahkan!');
    }

    #[On('jukirEdited')]
    public function jukirEdited(): void
    {
        $this->jukirUpdate = false;
        $this->dispatch('notify', type: 'success', message: 'Data Jukir berhasil diperbarui!');
        session()->flash('message', 'Data Jukir berhasil diperbarui!');
    }

    #[Computed]
    public function korlaps(): Collection
    {
        return Korlap::select('id', 'nama')
            ->orderBy('nama', 'asc')
            ->get();
    }

    #[Computed]
    public function count(): array
    {
        $stats = Jukir::selectRaw('
            SUM(CASE WHEN status = "Tunai" THEN 1 ELSE 0 END) as tunai,
            SUM(CASE WHEN status = "Non-Tunai" THEN 1 ELSE 0 END) as non_tunai,
            SUM(CASE WHEN ket_jukir = "Active" THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN ket_jukir = "Non Active" THEN 1 ELSE 0 END) as non_active,
            SUM(CASE WHEN ket_jukir = "Pending" THEN 1 ELSE 0 END) as pending
        ')->first();

        $tunai = (int) ($stats->tunai ?? 0);
        $non_tunai = (int) ($stats->non_tunai ?? 0);
        $active = (int) ($stats->active ?? 0);
        $non_active = (int) ($stats->non_active ?? 0);
        $pending = (int) ($stats->pending ?? 0);
        $total = $tunai + $non_tunai;

        $qren = Jukir::whereHas('merchant', function ($query) {
            $query->where('vendor', 'QR PTEN');
        })->count();

        $bntbs = Jukir::whereHas('merchant', function ($query) {
            $query->where('vendor', 'BNTBS');
        })->count();

        return [
            'tunai' => $tunai,
            'non_tunai' => $non_tunai,
            'active' => $active,
            'non_active' => $non_active,
            'pending' => $pending,
            'total' => $total,
            'qren' => $qren,
            'bntbs' => $bntbs,
        ];
    }

    public function createJukir(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->jukirUpdate = false;
        $this->jukirAdd = true;
    }

    public function getJukir(int $id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->jukirAdd = false;
        $this->jukirUpdate = true;
        $this->editJukirId = $id;
        $this->editNonce++;
    }

    public function exportJukir(): BinaryFileResponse
    {
        AuditLogger::log(
            action: 'export',
            auditableType: 'Jukir',
            description: 'Mengekspor data Jukir ke Excel',
            metadata: ['search' => $this->search, 'filter' => $this->filter, 'active' => $this->active]
        );

        return Excel::download(new JukirExport($this->search, $this->filter, $this->active), 'jukirs.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }

    public function render(): View
    {
        $jukirs = DB::table('jukirs')
            ->select(
                'jukirs.id',
                'jukirs.nama_jukir',
                'jukirs.status',
                'jukirs.kode_jukir',
                'jukirs.ket_jukir',
                'lokasis.titik_parkir',
                'lokasis.lokasi_parkir',
                'areas.Kecamatan',
                'korlaps.nama',
                'merchant.merchant_name'
            )
            ->leftJoin('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->leftJoin('areas', 'areas.id', '=', 'lokasis.area_id')
            ->leftJoin('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->leftJoin('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('jukirs.nama_jukir', 'like', '%'.$this->search.'%')
                        ->orWhere('jukirs.kode_jukir', 'like', '%'.$this->search.'%')
                        ->orWhere('merchant.merchant_name', 'like', '%'.$this->search.'%')
                        ->orWhere('lokasis.lokasi_parkir', 'like', '%'.$this->search.'%')
                        ->orWhere('lokasis.titik_parkir', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filter, function ($query) {
                $query->where(function ($q) {
                    $q->where('jukirs.status', 'like', $this->filter.'%')
                        ->orWhere('merchant.vendor', 'like', $this->filter.'%');
                });
            })
            ->when($this->active, function ($query) {
                $query->where('jukirs.ket_jukir', $this->active);
            })
            ->when($this->filterArea, function ($query) {
                $query->where('areas.kode', 'like', '%'.$this->filterArea.'%');
            })
            ->when($this->filterKorlap, function ($query) {
                $query->where('korlaps.nama', 'like', '%'.$this->filterKorlap.'%');
            })
            ->orderBy('jukirs.ket_jukir', 'asc')
            ->orderBy('merchant.merchant_name', 'asc')
            ->paginate($this->perPage);

        $jukirIds = $jukirs->pluck('id')->toArray();
        $complianceScores = app(JukirComplianceScoreService::class)->getScoresForJukirIds($jukirIds, (int) date('Y'));

        return view('livewire.jukir.jukir-index', [
            'jukirs' => $jukirs,
            'count' => $this->count,
            'korlaps' => $this->korlaps,
            'complianceScores' => $complianceScores,
        ]);
    }
}
