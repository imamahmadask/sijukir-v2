<?php

namespace App\Livewire\Notifikasi;

use App\Models\ReceiveNotifApi;
use Carbon\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Notifikasi Transaksi')]
class NotifikasiIndex extends Component
{
    use WithPagination;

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

    public function toggleFilterStatis(int|string $nominal): void
    {
        $this->filterStatis = ($this->filterStatis === (string) $nominal) ? '' : (string) $nominal;
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    #[Computed]
    public function rekap(?Carbon $start = null, ?Carbon $finish = null): array
    {
        $today = Carbon::today();
        $lastWeekStart = $today->copy()->subDays(7);

        $startDate = $start ?? ($this->start_date ? Carbon::parse($this->start_date)->startOfDay() : $today->copy()->subDays(5)->startOfDay());
        $finishDate = $finish ?? ($this->finish_date ? Carbon::parse($this->finish_date)->endOfDay() : $today->copy()->endOfDay());

        $todayStats = $this->getTodayStats($today);
        $weeklyStats = $this->getWeeklyStats($lastWeekStart, $today);
        $filterStats = $this->getFilterStats($startDate, $finishDate);

        $jmlTju = (int) ($filterStats->jml_tju ?? 0);
        $countTju = (int) ($filterStats->count_tju ?? 0);
        $jmlTkp = (int) ($filterStats->jml_tkp ?? 0);
        $countTkp = (int) ($filterStats->count_tkp ?? 0);

        return [
            'jml_today' => (int) ($todayStats->jml_today ?? 0),
            'count_today' => (int) ($todayStats->count_today ?? 0),
            'count_jukir' => (int) ($todayStats->count_jukir ?? 0),
            'count_today_1000' => (int) ($todayStats->count_1000_today ?? 0),
            'jml_today_1000' => (int) ($todayStats->jml_1000_today ?? 0),
            'count_today_2000' => (int) ($todayStats->count_2000_today ?? 0),
            'jml_today_2000' => (int) ($todayStats->jml_2000_today ?? 0),
            'count_r2' => (int) ($filterStats->count_r2 ?? 0),
            'count_r4' => (int) ($filterStats->count_r4 ?? 0),
            'jml_lastweek' => (int) ($weeklyStats->jml_lastweek ?? 0),
            'jml_tju' => $jmlTju,
            'count_tju' => $countTju,
            'jml_tkp' => $jmlTkp,
            'count_tkp' => $countTkp,
            'jml_total' => $jmlTju + $jmlTkp,
            'count_total' => $countTju + $countTkp,
            'count_period_1000' => (int) ($filterStats->count_r2 ?? 0),
            'jml_period_1000' => (int) ($filterStats->jml_r2 ?? 0),
            'count_period_2000' => (int) ($filterStats->count_r4 ?? 0),
            'jml_period_2000' => (int) ($filterStats->jml_r4 ?? 0),
        ];
    }

    private function getTodayStats(Carbon $date): ?object
    {
        return ReceiveNotifApi::selectRaw('
            SUM(jumlah) as jml_today,
            COUNT(*) as count_today,
            COUNT(DISTINCT merchant_id) as count_jukir,
            COUNT(CASE WHEN jumlah = 1000 THEN 1 END) as count_1000_today,
            SUM(CASE WHEN jumlah = 1000 THEN jumlah ELSE 0 END) as jml_1000_today,
            COUNT(CASE WHEN jumlah = 2000 THEN 1 END) as count_2000_today,
            SUM(CASE WHEN jumlah = 2000 THEN jumlah ELSE 0 END) as jml_2000_today
        ')
            ->whereBetween('tgl_transaksi', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
            ->where('status', '0')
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
            ->where('status', '0')
            ->first();
    }

    private function getFilterStats(Carbon $start, Carbon $finish): ?object
    {
        return ReceiveNotifApi::query()
            ->leftJoin('jukirs', 'receive_notif_api.merchant_id', '=', 'jukirs.merchant_id')
            ->leftJoin('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->whereBetween('receive_notif_api.tgl_transaksi', [$start, $finish])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('receive_notif_api.merchant_name', 'like', "%{$this->search}%")
                        ->orWhere('jukirs.nama_jukir', 'like', "%{$this->search}%")
                        ->orWhere('lokasis.titik_parkir', 'like', "%{$this->search}%");
                });
            })
            ->when($this->filterStatis, function ($query) {
                $query->where('receive_notif_api.jumlah', $this->filterStatis);
            })
            ->where('receive_notif_api.status', '0')
            ->selectRaw('
                COUNT(CASE WHEN receive_notif_api.jumlah = 1000 THEN 1 END) as count_r2,
                SUM(CASE WHEN receive_notif_api.jumlah = 1000 THEN receive_notif_api.jumlah ELSE 0 END) as jml_r2,
                COUNT(CASE WHEN receive_notif_api.jumlah = 2000 THEN 1 END) as count_r4,
                SUM(CASE WHEN receive_notif_api.jumlah = 2000 THEN receive_notif_api.jumlah ELSE 0 END) as jml_r4,
                COALESCE(SUM(CASE WHEN lokasis.jenis_lokasi = "TJU" THEN receive_notif_api.jumlah ELSE 0 END), 0) as jml_tju,
                COUNT(CASE WHEN lokasis.jenis_lokasi = "TJU" THEN 1 END) as count_tju,
                COALESCE(SUM(CASE WHEN lokasis.jenis_lokasi = "TKP" THEN receive_notif_api.jumlah ELSE 0 END), 0) as jml_tkp,
                COUNT(CASE WHEN lokasis.jenis_lokasi = "TKP" THEN 1 END) as count_tkp,
                COALESCE(SUM(CASE WHEN lokasis.jenis_lokasi IN ("TJU", "TKP") THEN receive_notif_api.jumlah ELSE 0 END), 0) as jml_total,
                COUNT(CASE WHEN lokasis.jenis_lokasi IN ("TJU", "TKP") THEN 1 END) as count_total
            ')
            ->first();
    }

    public function render()
    {
        $start = $this->start_date ? Carbon::parse($this->start_date)->startOfDay() : Carbon::today()->subDays(5)->startOfDay();
        $finish = $this->finish_date ? Carbon::parse($this->finish_date)->endOfDay() : Carbon::today()->endOfDay();

        $notifikasis = ReceiveNotifApi::query()
            ->select([
                'jukirs.id as jukir_id',
                'jukirs.nama_jukir',
                'lokasis.titik_parkir',
                'lokasis.lokasi_parkir',
                'lokasis.jenis_lokasi',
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
