<?php

namespace App\Livewire\Pengaduan;

use App\Models\Pengaduan;
use App\Support\PdpMasker;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Pengaduan Masyarakat')]
class PengaduanIndex extends Component
{
    use WithPagination;

    public $search = '';

    public $filterStatus = '';

    public $start_date;

    public $finish_date;

    public $perPage = 10;

    public $pengaduanDetail;

    public $pengaduanUpdate;

    public function getQueryString()
    {
        return [];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function resetFilter()
    {
        $this->reset(['search', 'filterStatus']);
        $this->resetPage();
    }

    protected $listeners = [
        'pengaduanEdited',
    ];

    public function pengaduanEdited() {}

    public function getPengaduan($id)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->pengaduanUpdate = true;
        $this->pengaduanDetail = false;

        $pengaduan = Pengaduan::find($id);
        $this->dispatch('getPengaduan', $pengaduan);
    }

    public function detailPengaduan($id)
    {
        $this->pengaduanDetail = true;
        $this->pengaduanUpdate = false;

        $pengaduan = Pengaduan::find($id);

        if ($pengaduan && ! in_array(auth()->user()?->role, ['admin', 'user'], true)) {
            $payload = $pengaduan->toArray();
            $payload['nama'] = PdpMasker::maskName($pengaduan->nama);
            $payload['telepon'] = PdpMasker::maskPhone($pengaduan->telepon);
            $this->dispatch('detailPengaduan', $payload);

            return;
        }

        $this->dispatch('detailPengaduan', $pengaduan);
    }

    public function render()
    {
        $query = Pengaduan::query();

        if (! empty($this->search)) {
            $query->where(function ($q) {
                $q->where('titik', 'like', '%'.$this->search.'%')
                    ->orWhere('lokasi', 'like', '%'.$this->search.'%')
                    ->orWhere('nama', 'like', '%'.$this->search.'%')
                    ->orWhere('pesan', 'like', '%'.$this->search.'%');
            });
        }

        if (! empty($this->filterStatus)) {
            $query->where('status', $this->filterStatus);
        }

        $pengaduans = $query->orderBy('created_at', 'Desc')
            ->paginate($this->perPage);

        $stats = [
            'total' => Pengaduan::count(),
            'belum' => Pengaduan::where('status', 'Belum Diproses')->count(),
            'proses' => Pengaduan::where('status', 'Sedang Diproses')->count(),
            'selesai' => Pengaduan::where('status', 'Selesai Diproses')->count(),
        ];

        return view('livewire.pengaduan.pengaduan-index', [
            'pengaduans' => $pengaduans,
            'stats' => $stats,
        ]);
    }

    public function mount()
    {
        // $this->finish_date = Carbon::today()->addDays(1)->toDateString();
        // $this->start_date =  Carbon::today()->subDays(14)->toDateString();
    }
}
