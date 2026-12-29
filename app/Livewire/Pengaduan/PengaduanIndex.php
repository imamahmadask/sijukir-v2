<?php

namespace App\Livewire\Pengaduan;

use App\Models\Pengaduan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Pengaduan Masyarakat')]
class PengaduanIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterRead = 'all';

    public string $filterStatus = 'all';

    public string $start_date = '';

    public string $finish_date = '';

    public int $perPage = 10;

    public bool $pengaduanDetail = false;

    public bool $pengaduanUpdate = false;

    public ?int $editPengaduanId = null;

    public int $editPengaduanNonce = 0;

    public ?int $detailPengaduanId = null;

    public int $detailPengaduanNonce = 0;

    protected function isAdmin(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    protected function authorizeEdit(): void
    {
        abort_unless(Auth::check() && in_array(Auth::user()->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');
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

    public function updatingFilterRead(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingStartDate(): void
    {
        $this->resetPage();
    }

    public function updatingFinishDate(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function setFilterStatus(string $status): void
    {
        $allowed = ['all', 'Belum Diproses', 'Sedang Diproses', 'Selesai Diproses'];
        if (! in_array($status, $allowed, true)) {
            $status = 'all';
        }

        $this->filterStatus = ($this->filterStatus === $status && $status !== 'all') ? 'all' : $status;
        $this->resetPage();
    }

    public function setFilterRead(string $read): void
    {
        if (! $this->isAdmin()) {
            return;
        }

        $allowed = ['all', 'unread', 'read'];
        if (! in_array($read, $allowed, true)) {
            $read = 'all';
        }

        $this->filterRead = ($this->filterRead === $read && $read !== 'all') ? 'all' : $read;
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->resetFilters();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->start_date = '';
        $this->finish_date = '';
        $this->filterRead = 'all';
        $this->filterStatus = 'all';
        $this->resetPage();
    }

    #[On('pengaduanEdited')]
    public function pengaduanEdited(): void {}

    public function getPengaduan(int $id): void
    {
        $this->authorizeEdit();

        $this->pengaduanUpdate = true;
        $this->pengaduanDetail = false;
        $this->editPengaduanId = $id;
        $this->editPengaduanNonce++;

        $pengaduan = Pengaduan::find($id);
        if ($pengaduan && $this->isAdmin() && $pengaduan->isUnread()) {
            $pengaduan->markAsRead(Auth::user()->name);
            $this->dispatch('pengaduanRead');
        }
    }

    public function detailPengaduan(int $id): void
    {
        $this->pengaduanDetail = true;
        $this->pengaduanUpdate = false;
        $this->detailPengaduanId = $id;
        $this->detailPengaduanNonce++;

        $pengaduan = Pengaduan::find($id);
        if ($pengaduan && $this->isAdmin() && $pengaduan->isUnread()) {
            $pengaduan->markAsRead(Auth::user()->name);
            $this->dispatch('pengaduanRead');
        }
    }

    public function toggleReadStatus(int $id): void
    {
        abort_unless($this->isAdmin(), 403, 'Akses tidak diizinkan.');

        $pengaduan = Pengaduan::find($id);
        if (! $pengaduan) {
            return;
        }

        if ($pengaduan->isUnread()) {
            $pengaduan->markAsRead(Auth::user()->name);
        } else {
            $pengaduan->markAsUnread();
        }

        $this->dispatch('pengaduanRead');
    }

    public function markAllAsRead(): void
    {
        abort_unless($this->isAdmin(), 403, 'Akses tidak diizinkan.');

        Pengaduan::unread()->update([
            'read_at' => now(),
            'read_by' => Auth::user()->name,
        ]);

        $this->dispatch('pengaduanRead');
        $this->dispatch('notify', type: 'success', message: 'Semua pengaduan ditandai sudah dibaca.');
    }

    protected function applyBaseFilters(Builder $query): Builder
    {
        if (trim($this->search) !== '') {
            $search = '%'.trim($this->search).'%';
            $query->where(function (Builder $q) use ($search): void {
                $q->where('titik', 'like', $search)
                    ->orWhere('lokasi', 'like', $search)
                    ->orWhere('nama', 'like', $search)
                    ->orWhere('pesan', 'like', $search);
            });
        }

        if ($this->start_date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->start_date)) {
            $query->where('created_at', '>=', Carbon::parse($this->start_date)->startOfDay());
        }

        if ($this->finish_date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $this->finish_date)) {
            $query->where('created_at', '<=', Carbon::parse($this->finish_date)->endOfDay());
        }

        return $query;
    }

    public function render()
    {
        $isAdmin = $this->isAdmin();

        $recapRow = $this->applyBaseFilters(Pengaduan::query())
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Belum Diproses' THEN 1 ELSE 0 END) as belum,
                SUM(CASE WHEN status = 'Sedang Diproses' THEN 1 ELSE 0 END) as proses,
                SUM(CASE WHEN status = 'Selesai Diproses' THEN 1 ELSE 0 END) as selesai,
                SUM(CASE WHEN read_at IS NULL THEN 1 ELSE 0 END) as belum_dibaca
            ")
            ->first();

        $stats = [
            'total' => (int) ($recapRow->total ?? 0),
            'belum' => (int) ($recapRow->belum ?? 0),
            'proses' => (int) ($recapRow->proses ?? 0),
            'selesai' => (int) ($recapRow->selesai ?? 0),
            'belum_dibaca' => $isAdmin ? (int) ($recapRow->belum_dibaca ?? 0) : 0,
        ];

        $query = $this->applyBaseFilters(Pengaduan::query());

        if ($this->filterStatus !== 'all' && $this->filterStatus !== '') {
            $query->where('status', $this->filterStatus);
        }

        if ($isAdmin) {
            if ($this->filterRead === 'unread') {
                $query->unread();
            } elseif ($this->filterRead === 'read') {
                $query->read();
            }
        }

        $pengaduans = $query->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        $unreadCount = $isAdmin ? Pengaduan::unread()->count() : 0;

        $hasActiveFilter = trim($this->search) !== ''
            || $this->start_date !== ''
            || $this->finish_date !== ''
            || ($this->filterStatus !== 'all' && $this->filterStatus !== '')
            || ($isAdmin && $this->filterRead !== 'all');

        return view('livewire.pengaduan.pengaduan-index', [
            'pengaduans' => $pengaduans,
            'stats' => $stats,
            'isAdmin' => $isAdmin,
            'unreadCount' => $unreadCount,
            'hasActiveFilter' => $hasActiveFilter,
        ]);
    }
}
