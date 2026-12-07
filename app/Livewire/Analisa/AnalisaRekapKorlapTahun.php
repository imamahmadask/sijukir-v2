<?php

namespace App\Livewire\Analisa;

use App\Exports\AnalisaRekapKorlapTahunExport;
use App\Models\Area;
use App\Models\SummaryKorlap;
use App\Services\KorlapScoreService;
use Illuminate\Support\Collection;
use Livewire\Attributes\Title;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

#[Title('Analisa Rekap Tahun')]
class AnalisaRekapKorlapTahun extends Component
{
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

    public $search = '';

    public $filterKecamatan;

    public $filterStatus;

    public $kecamatans;

    public $tahun;

    public $currentMonth;

    public int $bulanMulai = 1;

    public int $bulanAkhir = 12;

    /** @var array<int, int> */
    public array $years = [];

    public bool $showMonthlyColumns = true;

    protected function clampMonth(mixed $value, int $fallback = 1): int
    {
        $month = (int) ($value ?: $fallback);

        return max(1, min(12, $month));
    }

    public function updatedBulanMulai(mixed $value): void
    {
        $this->bulanMulai = $this->clampMonth($value, 1);
        $endMonth = $this->clampMonth($this->bulanAkhir, 12);

        if ($this->bulanMulai > $endMonth) {
            $this->bulanAkhir = $this->bulanMulai;
        }
    }

    public function updatedBulanAkhir(mixed $value): void
    {
        $this->bulanAkhir = $this->clampMonth($value, 12);
        $startMonth = $this->clampMonth($this->bulanMulai, 1);

        if ($this->bulanAkhir < $startMonth) {
            $this->bulanMulai = $this->bulanAkhir;
        }
    }

    public function setPeriod(string $period): void
    {
        [$start, $end] = match ($period) {
            'q1' => [1, 3],
            'q2' => [4, 6],
            'q3' => [7, 9],
            'q4' => [10, 12],
            's1' => [1, 6],
            's2' => [7, 12],
            default => [1, 12],
        };

        $this->bulanMulai = $start;
        $this->bulanAkhir = $end;
        $this->showMonthlyColumns = true;
    }

    public function toggleMonthlyColumns(): void
    {
        $this->showMonthlyColumns = ! $this->showMonthlyColumns;
    }

    public function resetBulanRange(): void
    {
        $this->bulanMulai = 1;
        $this->bulanAkhir = 12;
        $this->showMonthlyColumns = true;
    }

    /**
     * @return array{startMonth: int, endMonth: int, months: array<int, int>, isFullYear: bool, periodeLabel: string, totalColLabel: string, activePreset: string}
     */
    protected function resolvePeriod(): array
    {
        $startMonth = $this->clampMonth($this->bulanMulai, 1);
        $endMonth = $this->clampMonth($this->bulanAkhir, 12);

        if ($startMonth > $endMonth) {
            [$startMonth, $endMonth] = [$endMonth, $startMonth];
        }

        $selectedYear = ! empty($this->tahun) ? (int) $this->tahun : (int) date('Y');
        $months = range($startMonth, $endMonth);
        $isFullYear = ($startMonth === 1 && $endMonth === 12);

        if ($isFullYear) {
            $periodeLabel = "Januari - Desember {$selectedYear}";
            $totalColLabel = "Total {$selectedYear}";
        } elseif ($startMonth === $endMonth) {
            $periodeLabel = self::MONTH_NAMES[$startMonth]." {$selectedYear}";
            $totalColLabel = 'Total '.self::MONTH_SHORT_NAMES[$startMonth];
        } else {
            $periodeLabel = self::MONTH_NAMES[$startMonth].' - '.self::MONTH_NAMES[$endMonth]." {$selectedYear}";
            $totalColLabel = 'Total '.self::MONTH_SHORT_NAMES[$startMonth].'-'.self::MONTH_SHORT_NAMES[$endMonth];
        }

        $activePreset = match ([$startMonth, $endMonth]) {
            [1, 12] => 'all',
            [1, 3] => 'q1',
            [4, 6] => 'q2',
            [7, 9] => 'q3',
            [10, 12] => 'q4',
            [1, 6] => 's1',
            [7, 12] => 's2',
            default => 'custom',
        };

        return [
            'startMonth' => $startMonth,
            'endMonth' => $endMonth,
            'months' => $months,
            'isFullYear' => $isFullYear,
            'periodeLabel' => $periodeLabel,
            'totalColLabel' => $totalColLabel,
            'activePreset' => $activePreset,
        ];
    }

    /**
     * @return array{summaries: Collection, processedSummaries: Collection, maxTotalJukir: int, maxJukirPerMonth: array<int, int>}
     */
    protected function getProcessedSummaries(int $startMonth, int $endMonth): array
    {
        $selectedYear = ! empty($this->tahun) ? (int) $this->tahun : (int) date('Y');
        $benchmarks = KorlapScoreService::getPeriodBenchmarks($selectedYear, $startMonth, $endMonth);
        $maxJukirPerMonth = $benchmarks['max_jukir_per_month'];
        $maxTotalJukir = $benchmarks['max_total_jukir'];
        $months = range($startMonth, $endMonth);

        $summaries = SummaryKorlap::query()
            ->with(['korlap:id,nama,status', 'area:id,Kecamatan,kode'])
            ->where('tahun', $selectedYear)
            ->whereBetween('bulan', [$startMonth, $endMonth])
            ->when($this->search, function ($query): void {
                $query->whereHas('korlap', function ($query): void {
                    $query->where('nama', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterStatus, function ($query): void {
                $query->whereHas('korlap', function ($query): void {
                    $query->where('status', $this->filterStatus);
                });
            })
            ->when($this->filterKecamatan, function ($query): void {
                $query->whereHas('area', function ($query): void {
                    $query->where('kode', 'like', '%'.$this->filterKecamatan.'%');
                });
            })
            ->get()
            ->groupBy('korlap_id');

        $processedSummaries = $summaries->map(function ($korlapData) use ($months, $maxJukirPerMonth, $maxTotalJukir): array {
            $korlap = $korlapData->first()->korlap;
            $korlapNama = $korlap->nama ?? 'Unknown';
            $status = $korlap->status ?? '-';

            $monthlyScores = [];
            foreach ($months as $month) {
                $monthRow = $korlapData->firstWhere('bulan', $month);
                if ($monthRow) {
                    $monthJukir = (int) $monthRow->jml_jukir;
                    $monthScore = KorlapScoreService::calculateAll(
                        (int) $monthRow->hijau,
                        (int) $monthRow->kuning,
                        $monthJukir,
                        (int) ($maxJukirPerMonth[$month] ?? 0)
                    );

                    $monthRoundedPct = KorlapScoreService::roundPercentagesToWhole(
                        (float) $monthRow->ach_hijau,
                        (float) $monthRow->ach_kuning,
                        (float) $monthRow->ach_merah
                    );

                    $monthlyScores[$month] = [
                        'jml_jukir' => $monthJukir,
                        'hijau' => (int) $monthRow->hijau,
                        'kuning' => (int) $monthRow->kuning,
                        'merah' => (int) $monthRow->merah,
                        'ach_hijau' => (float) $monthRow->ach_hijau,
                        'ach_kuning' => (float) $monthRow->ach_kuning,
                        'ach_merah' => (float) $monthRow->ach_merah,
                        'persen_hijau_bulat' => $monthRoundedPct['hijau'],
                        'persen_kuning_bulat' => $monthRoundedPct['kuning'],
                        'persen_merah_bulat' => $monthRoundedPct['merah'],
                        'skor_mutu' => $monthScore['skor_mutu'],
                        'skor_beban' => $monthScore['skor_beban'],
                        'skor_akhir' => $monthScore['skor_akhir'],
                    ];
                } else {
                    $monthlyScores[$month] = [
                        'jml_jukir' => 0,
                        'hijau' => 0,
                        'kuning' => 0,
                        'merah' => 0,
                        'ach_hijau' => 0.0,
                        'ach_kuning' => 0.0,
                        'ach_merah' => 0.0,
                        'persen_hijau_bulat' => 0,
                        'persen_kuning_bulat' => 0,
                        'persen_merah_bulat' => 0,
                        'skor_mutu' => 0.0,
                        'skor_beban' => 0.0,
                        'skor_akhir' => 0.0,
                    ];
                }
            }

            $totalHijau = (int) $korlapData->sum('hijau');
            $totalKuning = (int) $korlapData->sum('kuning');
            $totalMerah = (int) $korlapData->sum('merah');
            $totalJukir = (int) $korlapData->sum('jml_jukir');

            $persenHijau = $totalJukir > 0 ? ($totalHijau / $totalJukir) * 100 : 0.0;
            $persenKuning = $totalJukir > 0 ? ($totalKuning / $totalJukir) * 100 : 0.0;
            $persenMerah = $totalJukir > 0 ? ($totalMerah / $totalJukir) * 100 : 0.0;

            $periodRoundedPct = KorlapScoreService::roundPercentagesToWhole(
                $persenHijau,
                $persenKuning,
                $persenMerah
            );

            $periodScores = KorlapScoreService::calculateAll(
                $totalHijau,
                $totalKuning,
                $totalJukir,
                $maxTotalJukir
            );

            return [
                'korlap_nama' => $korlapNama,
                'korlap_status' => $status,
                'total_jukir' => $totalJukir,
                'total_hijau' => $totalHijau,
                'total_kuning' => $totalKuning,
                'total_merah' => $totalMerah,
                'persen_hijau' => $persenHijau,
                'persen_kuning' => $persenKuning,
                'persen_merah' => $persenMerah,
                'persen_hijau_bulat' => $periodRoundedPct['hijau'],
                'persen_kuning_bulat' => $periodRoundedPct['kuning'],
                'persen_merah_bulat' => $periodRoundedPct['merah'],
                'skor_mutu' => $periodScores['skor_mutu'],
                'skor_beban' => $periodScores['skor_beban'],
                'skor_akhir' => $periodScores['skor_akhir'],
                'monthly_scores' => $monthlyScores,
                'data' => $korlapData,
            ];
        });

        $sortedSummaries = $processedSummaries->sort(function (array $a, array $b): int {
            return ($b['skor_akhir'] <=> $a['skor_akhir'])
                ?: ($b['skor_mutu'] <=> $a['skor_mutu'])
                ?: ($b['total_jukir'] <=> $a['total_jukir'])
                ?: strcmp($a['korlap_nama'], $b['korlap_nama']);
        });

        return [
            'summaries' => $summaries,
            'processedSummaries' => $sortedSummaries,
            'maxTotalJukir' => $maxTotalJukir,
            'maxJukirPerMonth' => $maxJukirPerMonth,
        ];
    }

    public function exportExcel(): BinaryFileResponse
    {
        $selectedYear = ! empty($this->tahun) ? (int) $this->tahun : (int) date('Y');
        $period = $this->resolvePeriod();
        $result = $this->getProcessedSummaries($period['startMonth'], $period['endMonth']);

        $kecamatanNama = 'Semua';
        if ($this->filterKecamatan) {
            $matchedArea = collect($this->kecamatans)->firstWhere('kode', $this->filterKecamatan);
            $kecamatanNama = $matchedArea->Kecamatan
                ?? Area::where('kode', $this->filterKecamatan)->value('Kecamatan')
                ?? $this->filterKecamatan;
        }

        $rangeSlug = $period['startMonth'] === $period['endMonth']
            ? self::MONTH_SHORT_NAMES[$period['startMonth']]
            : self::MONTH_SHORT_NAMES[$period['startMonth']].'-'.self::MONTH_SHORT_NAMES[$period['endMonth']];

        $filename = "analisa_tahunan_{$selectedYear}_{$rangeSlug}";

        if ($this->filterKecamatan) {
            $safeKec = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $this->filterKecamatan);
            if ($safeKec !== '' && $safeKec !== null) {
                $filename .= "_kec_{$safeKec}";
            }
        }

        if ($this->filterStatus) {
            $safeStatus = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $this->filterStatus);
            if ($safeStatus !== '' && $safeStatus !== null) {
                $filename .= "_{$safeStatus}";
            }
        }

        $filename .= '.xlsx';

        return Excel::download(
            new AnalisaRekapKorlapTahunExport(
                $result['processedSummaries'],
                $selectedYear,
                $period['months'],
                $period['periodeLabel'],
                $period['totalColLabel'],
                self::MONTH_SHORT_NAMES,
                [
                    'kecamatan' => $kecamatanNama,
                    'status' => $this->filterStatus ?: 'Semua',
                    'search' => $this->search ?: '-',
                    'max_total_jukir' => $result['maxTotalJukir'],
                ]
            ),
            $filename,
            \Maatwebsite\Excel\Excel::XLSX
        );
    }

    public function render()
    {
        $selectedYear = ! empty($this->tahun) ? (int) $this->tahun : (int) date('Y');
        $period = $this->resolvePeriod();
        $result = $this->getProcessedSummaries($period['startMonth'], $period['endMonth']);

        return view('livewire.analisa.analisa-rekap-korlap-tahun', [
            'summaries' => $result['summaries'],
            'processedSummaries' => $result['processedSummaries'],
            'maxTotalJukir' => $result['maxTotalJukir'],
            'months' => $period['months'],
            'startMonth' => $period['startMonth'],
            'endMonth' => $period['endMonth'],
            'isFullYear' => $period['isFullYear'],
            'periodeLabel' => $period['periodeLabel'],
            'totalColLabel' => $period['totalColLabel'],
            'activePreset' => $period['activePreset'],
            'monthOptions' => self::MONTH_NAMES,
            'monthShortNames' => self::MONTH_SHORT_NAMES,
            'tahun' => $selectedYear,
        ]);
    }

    public function mount(): void
    {
        $currentYear = (int) date('Y');
        $this->tahun = $currentYear;
        $this->currentMonth = (int) date('m');
        $this->bulanMulai = 1;
        $this->bulanAkhir = 12;

        $this->kecamatans = Area::orderBy('Kecamatan')->get();

        $dbYears = SummaryKorlap::select('tahun')
            ->distinct()
            ->pluck('tahun')
            ->map(fn ($year): int => (int) $year)
            ->all();

        $years = array_unique(array_merge($dbYears, [2024, 2025, $currentYear]));
        sort($years);
        $this->years = array_values($years);
    }
}
