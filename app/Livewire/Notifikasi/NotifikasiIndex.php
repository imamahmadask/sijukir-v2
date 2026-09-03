<?php

namespace App\Livewire\Notifikasi;

use App\Models\ReceiveNotifApi;
use Carbon\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Notifikasi Transaksi')]
class NotifikasiIndex extends Component
{
    use WithPagination;

    #[On('qris-notif-received')]
    public function refreshNotif(): void
    {
        $this->resetPage();
    }

    #[Url]
    public string $search = '';

    #[Url]
    public int $perPage = 50;

    #[Url]
    public string $start_date = '';

    #[Url]
    public string $finish_date = '';

    #[Url]
    public string $filterStatis = '';

    public function mount(): void
    {
        if (! $this->finish_date) {
            $this->finish_date = Carbon::today()->toDateString();
        }

        if (! $this->start_date) {
            $this->start_date = Carbon::today()->subDays(5)->toDateString();
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatis(): void
    {
        $this->resetPage();
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
    }

    public function updatedFinishDate(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function rekap(): array
    {
        $today = Carbon::today();
        $lastWeekStart = $today->copy()->subDays(7);

        $todayStats = $this->getTodayStats($today);
        $weeklyStats = $this->getWeeklyStats($lastWeekStart, $today);

        return [
            'jml_today' => (int) ($todayStats->jml_today ?? 0),
            'count_today' => (int) ($todayStats->count_today ?? 0),
            'count_jukir' => (int) ($todayStats->count_jukir ?? 0),
            'jml_lastweek' => (int) ($weeklyStats->jml_lastweek ?? 0),
        ];
    }

    private function getTodayStats(Carbon $date): ?object
    {
        return ReceiveNotifApi::selectRaw('
            SUM(jumlah) as jml_today,
            COUNT(*) as count_today,
            COUNT(DISTINCT merchant_id) as count_jukir
        ')
            ->whereBetween('tgl_transaksi', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
            ->first();
    }

    private function getWeeklyStats(Carbon $startDate, Carbon $endDate): ?object
    {
        return ReceiveNotifApi::selectRaw('
            SUM(jumlah) as jml_lastweek,
            COUNT(*) as count_lastweek,
            COUNT(DISTINCT merchant_id) as count_jukir_lastweek
        ')
            ->whereBetween('tgl_transaksi', [$startDate->copy()->startOfDay(), $endDate->copy()->endOfDay()])
            ->first();
    }

    public function render()
    {
        $start = Carbon::createFromFormat('Y-m-d', $this->start_date)->startOfDay();
        $finish = Carbon::createFromFormat('Y-m-d', $this->finish_date)->endOfDay();

        $notifikasis = ReceiveNotifApi::query()
            ->select([
                'jukirs.id as jukir_id',
                'jukirs.nama_jukir',
                'lokasis.titik_parkir',
                'lokasis.lokasi_parkir',
                'receive_notif_api.syslog',
                'receive_notif_api.merchant_name',
                'receive_notif_api.merchant_id',
                'receive_notif_api.tgl_transaksi',
                'receive_notif_api.jumlah',
                'receive_notif_api.issuer_name',
                'receive_notif_api.status',
                'receive_notif_api.sender_name',
            ])
            ->leftJoin('jukirs', 'receive_notif_api.merchant_id', '=', 'jukirs.merchant_id')
            ->leftJoin('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->whereBetween('receive_notif_api.tgl_transaksi', [$start, $finish])
            ->where(function ($query) {
                $query->where('receive_notif_api.merchant_name', 'like', "%{$this->search}%")
                    ->orWhere('jukirs.nama_jukir', 'like', "%{$this->search}%")
                    ->orWhere('lokasis.titik_parkir', 'like', "%{$this->search}%");
            })
            ->when($this->filterStatis, function ($query) {
                $query->where('receive_notif_api.jumlah', $this->filterStatis);
            })
            ->where('receive_notif_api.status', '0')
            ->latest('receive_notif_api.tgl_transaksi')
            ->paginate($this->perPage);

        return view('livewire.notifikasi.notifikasi-index', [
            'notifikasis' => $notifikasis,
            'rekap' => $this->rekap,
        ]);
    }
}
