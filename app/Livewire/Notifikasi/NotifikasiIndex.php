<?php

namespace App\Livewire\Notifikasi;

use App\Models\ReceiveNotifApi;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Notifikasi Transaksi')]
class NotifikasiIndex extends Component
{
    use WithPagination;

    public $search;

    public $filter = '';

    public $perPage = 50;

    public $start_date;

    public $finish_date;

    public $rekap = [];

    public $filterStatis = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getQueryString()
    {
        return [];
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
            ->join('jukirs', 'receive_notif_api.merchant_id', '=', 'jukirs.merchant_id')
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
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
            'rekap' => $this->rekap(),
        ]);
    }

    public function mount()
    {
        $this->finish_date = Carbon::today()->toDateString();
        $this->start_date = Carbon::today()->subDays(5)->toDateString();
    }

    public function rekap()
    {
        $today = Carbon::today();
        $lastWeekStart = $today->copy()->subDays(7);

        $todayStats = $this->getTodayStats($today);
        $weeklyStats = $this->getWeeklyStats($lastWeekStart, $today);

        return $this->rekap = [
            'jml_today' => $todayStats->jml_today,
            'count_today' => $todayStats->count_today,
            'count_jukir' => $todayStats->count_jukir,
            'jml_lastweek' => $weeklyStats->jml_lastweek,
        ];
    }

    private function getTodayStats($date)
    {
        return ReceiveNotifApi::selectRaw('
            SUM(jumlah) as jml_today,
            COUNT(*) as count_today,
            COUNT(DISTINCT merchant_id) as count_jukir
        ')
            ->whereDate('tgl_transaksi', $date)
            ->first();
    }

    private function getWeeklyStats($startDate, $endDate)
    {
        return ReceiveNotifApi::selectRaw('
            SUM(jumlah) as jml_lastweek,
            COUNT(*) as count_lastweek,
            COUNT(DISTINCT merchant_id) as count_jukir_lastweek
        ')
            ->whereBetween('tgl_transaksi', [$startDate, $endDate])
            ->first();
    }
}
