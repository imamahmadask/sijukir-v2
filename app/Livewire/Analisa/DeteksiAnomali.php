<?php

namespace App\Livewire\Analisa;

use App\Exports\AnomaliExport;
use App\Models\Area;
use App\Models\Korlap;
use App\Services\AnomalyDetectionService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

#[Title('Deteksi Anomali Setoran')]
class DeteksiAnomali extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $filterRule = '';

    #[Url]
    public string $filterKorlap = '';

    #[Url]
    public string $filterArea = '';

    public int $perPage = 25;

    public string $sortField = 'severity';

    public string $sortDirection = 'desc';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterRule(): void
    {
        $this->resetPage();
    }

    public function updatedFilterKorlap(): void
    {
        $this->resetPage();
    }

    public function updatedFilterArea(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'desc';
        }
        $this->resetPage();
    }

    public function refreshData(): void
    {
        Cache::forget('jukir_anomalies_latest');
        $this->resetPage();
    }

    public function exportExcel(AnomalyDetectionService $service): BinaryFileResponse
    {
        $filtered = $this->getFilteredAnomalies($service);

        return Excel::download(
            new AnomaliExport(collect($filtered)),
            'deteksi_anomali_jukir_'.date('Ymd_His').'.xlsx'
        );
    }

    protected function getFilteredAnomalies(AnomalyDetectionService $service): array
    {
        $data = $service->getAnomalies();
        $items = $data['anomalies'] ?? [];

        return array_values(array_filter($items, function ($row) {
            if ($this->filterRule && ($row['rule'] ?? '') !== $this->filterRule) {
                return false;
            }

            if ($this->filterKorlap && (string) ($row['korlap_id'] ?? '') !== (string) $this->filterKorlap) {
                return false;
            }

            if ($this->filterArea && (string) ($row['area_id'] ?? '') !== (string) $this->filterArea) {
                return false;
            }

            if ($this->search) {
                $q = strtolower(trim($this->search));
                $haystack = strtolower(
                    ($row['nama_jukir'] ?? '').' '.
                    ($row['kode_jukir'] ?? '').' '.
                    ($row['merchant_name'] ?? '').' '.
                    ($row['titik_parkir'] ?? '').' '.
                    ($row['lokasi_parkir'] ?? '').' '.
                    ($row['korlap_nama'] ?? '')
                );

                if (! str_contains($haystack, $q)) {
                    return false;
                }
            }

            return true;
        }));
    }

    public function render(AnomalyDetectionService $service)
    {
        $raw = $service->getAnomalies();
        $filtered = $this->getFilteredAnomalies($service);

        // Sorting
        $col = collect($filtered);
        $sorted = match ($this->sortField) {
            'nama_jukir' => $this->sortDirection === 'asc'
                ? $col->sortBy('nama_jukir')
                : $col->sortByDesc('nama_jukir'),
            'w_total' => $this->sortDirection === 'asc'
                ? $col->sortBy('w_total')
                : $col->sortByDesc('w_total'),
            'b_weekly_avg' => $this->sortDirection === 'asc'
                ? $col->sortBy('b_weekly_avg')
                : $col->sortByDesc('b_weekly_avg'),
            'pct_change' => $this->sortDirection === 'asc'
                ? $col->sortBy('pct_change')
                : $col->sortByDesc('pct_change'),
            'severity' => $this->sortDirection === 'asc'
                ? $col->sortBy(fn ($r) => match ($r['severity'] ?? '') {
                    'critical' => 1,
                    'danger' => 2,
                    'warning' => 3,
                    default => 4,
                })
                : $col->sortByDesc(fn ($r) => match ($r['severity'] ?? '') {
                    'critical' => 1,
                    'danger' => 2,
                    'warning' => 3,
                    default => 4,
                }),
            default => $col,
        };

        // Manual Pagination for collection
        $currentPage = $this->getPage();
        $totalItems = $sorted->count();
        $pagedItems = $sorted->slice(($currentPage - 1) * $this->perPage, $this->perPage)->values();

        $paginator = new LengthAwarePaginator(
            $pagedItems,
            $totalItems,
            $this->perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('livewire.analisa.deteksi-anomali', [
            'anomalies' => $paginator,
            'summary' => $raw['counts'] ?? [
                'total' => 0,
                'stop_paying' => 0,
                'chronic' => 0,
                'drop_50' => 0,
                'total_weekly_risk' => 0,
            ],
            'window' => $raw['window'] ?? null,
            'korlaps' => Korlap::orderBy('nama')->get(),
            'areas' => Area::orderBy('Kecamatan')->get(),
        ]);
    }
}
