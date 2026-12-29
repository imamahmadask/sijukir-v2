<?php

namespace App\Livewire\Analisa;

use App\Jobs\UpdateSummaryKorlap2;
use App\Models\Area;
use App\Models\SummaryKorlap2;
use Illuminate\Support\Collection;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Analisa Korlap & Potensi')]
class AnalisaKorlapWithPotensi extends Component
{
    /** @var array<int, string> */
    public const MONTH_NAMES = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /** @var array<int, string> */
    public const MONTH_SHORT_NAMES = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agt',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /** @var string[] */
    public const ALLOWED_SORTS = [
        'ach',
        'korlap',
        'jml_jukir',
        'potensi_harian',
        'potensi_bulanan',
        'kompensasi',
        'pencapaian',
        'total_realisasi',
        'selisih',
    ];

    /** @var string[] */
    public const ALLOWED_CAPAIAN = [
        'tercapai',
        'baik',
        'sedang',
        'rendah',
    ];

    public string $search = '';

    public string $filterKecamatan = '';

    public string $filterStatus = '';

    public string $filterCapaian = '';

    public $kecamatans;

    /** @var int[] */
    public array $years = [];

    public int $tahun;

    public string $bulan;

    public int $bulanMulai = 1;

    public int $bulanAkhir;

    public string $sortBy = 'ach';

    public string $sortDir = 'desc';

    public $currentMonth;

    public function mount(): void
    {
        $availableYears = SummaryKorlap2::query()
            ->selectRaw('DISTINCT tahun')
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->map(fn ($y): int => (int) $y)
            ->filter()
            ->values()
            ->toArray();

        $currentYear = (int) date('Y');
        if (! in_array($currentYear, $availableYears, true)) {
            array_unshift($availableYears, $currentYear);
            rsort($availableYears);
        }

        $this->years = $availableYears;
        $this->tahun = $currentYear;
        $this->bulan = (string) (int) date('m');
        $this->bulanMulai = 1;
        $this->bulanAkhir = (int) date('m');

        $this->kecamatans = Area::orderBy('Kecamatan')->get();
    }

    public function updatedBulan($value): void
    {
        if ($value === 'all' || $value === 'range') {
            $this->bulan = (string) $value;

            if ($value === 'range') {
                $this->bulanMulai = $this->clampMonth($this->bulanMulai, 1);
                $this->bulanAkhir = $this->clampMonth($this->bulanAkhir, 12);
                if ($this->bulanMulai > $this->bulanAkhir) {
                    $this->bulanAkhir = $this->bulanMulai;
                }
            }

            return;
        }

        $this->bulan = (string) $this->clampMonth($value, (int) date('m'));
    }

    public function updatedBulanMulai($value): void
    {
        $this->bulanMulai = $this->clampMonth($value, 1);
        $end = $this->clampMonth($this->bulanAkhir, 12);

        if ($this->bulanMulai > $end) {
            $this->bulanAkhir = $this->bulanMulai;
        }
    }

    public function updatedBulanAkhir($value): void
    {
        $this->bulanAkhir = $this->clampMonth($value, 12);
        $start = $this->clampMonth($this->bulanMulai, 1);

        if ($this->bulanAkhir < $start) {
            $this->bulanMulai = $this->bulanAkhir;
        }
    }

    public function updatedTahun($value): void
    {
        $year = (int) $value;
        $this->tahun = in_array($year, $this->years, true) ? $year : ($this->years[0] ?? (int) date('Y'));
    }

    public function updatedSortBy($value): void
    {
        $this->sortBy = in_array($value, self::ALLOWED_SORTS, true) ? (string) $value : 'ach';
    }

    public function updatedSortDir($value): void
    {
        $this->sortDir = $value === 'asc' ? 'asc' : 'desc';
    }

    public function updatedFilterStatus($value): void
    {
        $this->filterStatus = in_array($value, ['ASN', 'Non-ASN'], true) ? (string) $value : '';
    }

    public function updatedFilterCapaian($value): void
    {
        $this->filterCapaian = in_array($value, self::ALLOWED_CAPAIAN, true) ? (string) $value : '';
    }

    public function sortByColumn(string $column): void
    {
        if (! in_array($column, self::ALLOWED_SORTS, true)) {
            return;
        }

        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDir = $column === 'korlap' ? 'asc' : 'desc';
        }
    }

    public function toggleSortDir(): void
    {
        $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
    }

    public function setCapaianFilter(string $tier): void
    {
        if ($tier === '') {
            $this->filterCapaian = '';

            return;
        }

        if (! in_array($tier, self::ALLOWED_CAPAIAN, true)) {
            return;
        }

        $this->filterCapaian = $this->filterCapaian === $tier ? '' : $tier;
    }

    public function clearSearch(): void
    {
        $this->search = '';
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->filterKecamatan = '';
        $this->filterStatus = '';
        $this->filterCapaian = '';
        $this->sortBy = 'ach';
        $this->sortDir = 'desc';
    }

    protected function clampMonth(mixed $value, int $fallback = 1): int
    {
        $month = (int) ($value ?: $fallback);

        return max(1, min(12, $month));
    }

    protected function resolveTier(float $ach): string
    {
        if ($ach >= 100.0) {
            return 'tercapai';
        }
        if ($ach >= 80.0) {
            return 'baik';
        }
        if ($ach >= 50.0) {
            return 'sedang';
        }

        return 'rendah';
    }

    /**
     * @return array{mode: string, isMultiMonth: bool, startMonth: int, endMonth: int, label: string}
     */
    protected function resolvePeriod(): array
    {
        $year = $this->tahun;

        if ($this->bulan === 'all') {
            return [
                'mode' => 'all',
                'isMultiMonth' => true,
                'startMonth' => 1,
                'endMonth' => 12,
                'label' => 'Semua Bulan · '.$year,
            ];
        }

        if ($this->bulan === 'range') {
            $start = $this->clampMonth($this->bulanMulai, 1);
            $end = $this->clampMonth($this->bulanAkhir, 12);
            if ($start > $end) {
                [$start, $end] = [$end, $start];
            }

            if ($start === $end) {
                return [
                    'mode' => 'single',
                    'isMultiMonth' => false,
                    'startMonth' => $start,
                    'endMonth' => $end,
                    'label' => self::MONTH_NAMES[$start].' '.$year,
                ];
            }

            return [
                'mode' => 'range',
                'isMultiMonth' => true,
                'startMonth' => $start,
                'endMonth' => $end,
                'label' => self::MONTH_SHORT_NAMES[$start].' – '.self::MONTH_SHORT_NAMES[$end].' '.$year,
            ];
        }

        $month = $this->clampMonth($this->bulan, (int) date('m'));

        return [
            'mode' => 'single',
            'isMultiMonth' => false,
            'startMonth' => $month,
            'endMonth' => $month,
            'label' => self::MONTH_NAMES[$month].' '.$year,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function getSortOptions(bool $isMultiMonth): array
    {
        return [
            'ach' => '% Capaian (Ach)',
            'korlap' => 'Nama Korlap',
            'jml_jukir' => $isMultiMonth ? 'Rata² Jukir' : 'Jumlah Jukir',
            'potensi_harian' => $isMultiMonth ? 'Rata² Pot. Harian' : 'Potensi Harian',
            'potensi_bulanan' => $isMultiMonth ? 'Total Potensi' : 'Potensi Bulanan',
            'kompensasi' => 'Kompensasi',
            'pencapaian' => 'Pendapatan Non-Tunai',
            'total_realisasi' => 'Total Realisasi',
            'selisih' => 'Selisih Target',
        ];
    }

    public function render()
    {
        $period = $this->resolvePeriod();
        $isMultiMonth = $period['isMultiMonth'];
        $this->currentMonth = $this->bulan;

        $searchTerm = trim($this->search);
        $query = SummaryKorlap2::with(['korlap.lokasi.area'])
            ->where('tahun', $this->tahun);

        if ($period['mode'] === 'single') {
            $query->where('bulan', $period['startMonth']);
        } elseif ($period['mode'] === 'range') {
            $query->whereBetween('bulan', [$period['startMonth'], $period['endMonth']]);
        }

        if ($this->filterKecamatan !== '') {
            $query->whereHas('korlap.lokasi.area', function ($q): void {
                $q->where('kode', $this->filterKecamatan);
            });
        }

        if ($this->filterStatus !== '') {
            $query->whereHas('korlap', function ($q): void {
                $q->where('status', $this->filterStatus);
            });
        }

        if ($searchTerm !== '') {
            $query->whereHas('korlap', function ($q) use ($searchTerm): void {
                $q->where('nama', 'like', '%'.$searchTerm.'%');
            });
        }

        if ($isMultiMonth) {
            $rawRows = $query
                ->selectRaw(
                    'korlap_id,
                    COUNT(DISTINCT bulan) as bulan_count,
                    AVG(jml_jukir) as jml_jukir,
                    AVG(potensi_harian) as potensi_harian,
                    SUM(potensi_bulanan) as potensi_bulanan,
                    SUM(kompensasi) as kompensasi,
                    SUM(pencapaian) as pencapaian,
                    MAX(updated_at) as last_updated_at'
                )
                ->groupBy('korlap_id')
                ->get();
        } else {
            $rawRows = $query->get();
        }

        $baseRows = $rawRows->map(function ($row) use ($isMultiMonth): object {
            $potensiHarian = (float) $row->potensi_harian;
            $potensiBulanan = (int) $row->potensi_bulanan;
            $kompensasi = (int) $row->kompensasi;
            $pencapaian = (int) $row->pencapaian;
            $totalRealisasi = $pencapaian + $kompensasi;
            $selisih = $totalRealisasi - $potensiBulanan;
            $ach = $potensiBulanan > 0 ? ($totalRealisasi / $potensiBulanan) * 100 : 0.0;

            $korlapModel = $row->korlap;
            $kecamatanNames = $korlapModel
                ? $korlapModel->lokasi
                    ->pluck('area.Kecamatan')
                    ->filter()
                    ->unique()
                    ->values()
                    ->implode(', ')
                : '';

            $updatedRaw = $isMultiMonth ? $row->last_updated_at : $row->updated_at;

            return (object) [
                'korlap_id' => (int) $row->korlap_id,
                'korlap_nama' => $korlapModel ? $korlapModel->nama : '-',
                'korlap_status' => $korlapModel ? ($korlapModel->status ?: '-') : '-',
                'kecamatan_label' => $kecamatanNames !== '' ? $kecamatanNames : '-',
                'bulan_count' => $isMultiMonth ? (int) $row->bulan_count : 1,
                'jml_jukir' => (float) $row->jml_jukir,
                'potensi_harian' => $potensiHarian,
                'potensi_bulanan' => $potensiBulanan,
                'kompensasi' => $kompensasi,
                'pencapaian' => $pencapaian,
                'total_realisasi' => $totalRealisasi,
                'selisih' => $selisih,
                'ach' => $ach,
                'tier' => $this->resolveTier($ach),
                'updated_at' => $updatedRaw,
            ];
        });

        $capaianCounts = [
            'all' => $baseRows->count(),
            'tercapai' => $baseRows->where('tier', 'tercapai')->count(),
            'baik' => $baseRows->where('tier', 'baik')->count(),
            'sedang' => $baseRows->where('tier', 'sedang')->count(),
            'rendah' => $baseRows->where('tier', 'rendah')->count(),
        ];

        $filteredRows = $this->filterCapaian !== ''
            ? $baseRows->where('tier', $this->filterCapaian)->values()
            : $baseRows->values();

        $korlaps = $this->sortRows($filteredRows);

        $totalPotensiHarian = (float) $korlaps->sum('potensi_harian');
        $totalPotensiBulanan = (int) $korlaps->sum('potensi_bulanan');
        $totalKompensasi = (int) $korlaps->sum('kompensasi');
        $totalPencapaian = (int) $korlaps->sum('pencapaian');
        $totalRealisasi = $totalPencapaian + $totalKompensasi;
        $totalSelisih = $totalRealisasi - $totalPotensiBulanan;
        $totalJukir = (float) $korlaps->sum('jml_jukir');
        $weightedAch = $totalPotensiBulanan > 0
            ? ($totalRealisasi / $totalPotensiBulanan) * 100
            : 0.0;
        $avgAch = $korlaps->count() > 0 ? (float) $korlaps->avg('ach') : 0.0;

        $lastUpdated = $baseRows
            ->pluck('updated_at')
            ->filter()
            ->max();

        $activeFilterCount = 0;
        if ($this->filterKecamatan !== '') {
            $activeFilterCount++;
        }
        if ($this->filterStatus !== '') {
            $activeFilterCount++;
        }
        if ($this->filterCapaian !== '') {
            $activeFilterCount++;
        }

        $hasCustomState = $searchTerm !== ''
            || $activeFilterCount > 0
            || $this->sortBy !== 'ach'
            || $this->sortDir !== 'desc';

        $sortOptions = $this->getSortOptions($isMultiMonth);

        return view('livewire.analisa.analisa-korlap-with-potensi', [
            'korlaps' => $korlaps,
            'period' => $period,
            'isMultiMonth' => $isMultiMonth,
            'monthOptions' => self::MONTH_NAMES,
            'sortOptions' => $sortOptions,
            'activeSortLabel' => $sortOptions[$this->sortBy] ?? '% Capaian (Ach)',
            'capaianCounts' => $capaianCounts,
            'activeFilterCount' => $activeFilterCount,
            'hasCustomState' => $hasCustomState,
            'lastUpdated' => $lastUpdated,
            'summary' => [
                'count_korlap' => $korlaps->count(),
                'total_jukir' => $totalJukir,
                'potensi_harian' => $totalPotensiHarian,
                'potensi_bulanan' => $totalPotensiBulanan,
                'kompensasi' => $totalKompensasi,
                'pencapaian' => $totalPencapaian,
                'total_realisasi' => $totalRealisasi,
                'selisih' => $totalSelisih,
                'weighted_ach' => $weightedAch,
                'avg_ach' => $avgAch,
                'overall_tier' => $this->resolveTier($weightedAch),
            ],
        ]);
    }

    protected function sortRows(Collection $rows): Collection
    {
        $sortBy = in_array($this->sortBy, self::ALLOWED_SORTS, true) ? $this->sortBy : 'ach';
        $isAsc = $this->sortDir === 'asc';

        return $rows->sort(function ($a, $b) use ($sortBy, $isAsc): int {
            if ($sortBy === 'korlap') {
                $cmp = strcasecmp((string) $a->korlap_nama, (string) $b->korlap_nama);
            } else {
                $cmp = $a->{$sortBy} <=> $b->{$sortBy};
            }

            if ($cmp === 0) {
                return ($b->ach <=> $a->ach) ?: strcasecmp((string) $a->korlap_nama, (string) $b->korlap_nama);
            }

            return $isAsc ? $cmp : -$cmp;
        })->values();
    }

    public function inputdatakorlap($limitBulan = null, $limitTahun = null): void
    {
        $startMonth = $limitBulan ? (int) $limitBulan : 1;
        $endMonth = $limitBulan
            ? (int) $limitBulan
            : ($this->bulan === 'all' ? 12 : ($this->bulan === 'range' ? $this->clampMonth($this->bulanAkhir, 12) : $this->clampMonth($this->bulan, (int) date('m'))));
        $year = $limitTahun ? (int) $limitTahun : $this->tahun;

        for ($i = $startMonth; $i <= $endMonth; $i++) {
            (new UpdateSummaryKorlap2($i, $year))->handle();
        }
    }
}
