<?php

namespace App\Livewire\Analisa;

use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Analisa QRIS')]
class WidgetChartQrisMasyarakat extends Component
{
    public $periode = '7_hari'; // '7_hari', '1_bulan', '1_tahun', 'kustom'

    public $filterSender = 'semua'; // 'semua', 'disensor'

    public $chartType = 'bar';  // 'bar' atau 'line'

    public $referenceDate;

    public $tahun;

    public $maxAvailableDate;

    public $availableYears = [];

    public $startDate;

    public $endDate;

    public $isComparing = false;

    public $tahunPembanding;

    protected $cachedCalculatedData = null;

    #[On('refreshQrisWidget')]
    public function refreshWidget(): void
    {
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function mount($tahun = null): void
    {
        // Temukan tanggal transaksi terakhir dari semua transaksi SUCCEED
        $latestRecord = TransNonTunai::where('status', 'SUCCEED')
            ->max('tgl_transaksi');

        $this->maxAvailableDate = $latestRecord ? Carbon::parse($latestRecord)->format('Y-m-d') : Carbon::today()->format('Y-m-d');

        // Cek apakah ada data dalam 7 hari terakhir dari hari ini
        $hasRecentData = TransNonTunai::where('status', 'SUCCEED')
            ->where('tgl_transaksi', '>=', Carbon::today()->subDays(7)->startOfDay())
            ->exists();

        if ($hasRecentData) {
            $this->referenceDate = Carbon::today()->format('Y-m-d');
        } else {
            $this->referenceDate = $this->maxAvailableDate;
        }

        $this->tahun = $tahun ?: Carbon::parse($this->referenceDate)->year;

        // Ambil daftar tahun yang memiliki transaksi
        $years = TransNonTunai::where('status', 'SUCCEED')
            ->selectRaw('DISTINCT YEAR(tgl_transaksi) as yr')
            ->orderBy('yr', 'desc')
            ->pluck('yr')
            ->toArray();

        $this->availableYears = ! empty($years) ? $years : [Carbon::today()->year];

        // Inisialisasi tanggal untuk filter kustom (default 30 hari ke belakang)
        $this->endDate = $this->maxAvailableDate;
        $this->startDate = Carbon::parse($this->endDate)->subDays(29)->format('Y-m-d');

        // Inisialisasi tahun pembanding (default: tahun sebelumnya jika ada)
        $this->tahunPembanding = ! empty($years[1]) ? (int) $years[1] : (int) $this->tahun - 1;
    }

    public function setPeriode(string $periode): void
    {
        $this->periode = $periode;
        if ($periode === '1_tahun') {
            $this->tahun = (int) Carbon::parse($this->referenceDate)->year;
        } elseif ($periode !== '1_tahun') {
            $this->isComparing = false;
        }
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function setFilterSender(string $filter): void
    {
        $this->filterSender = $filter;
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function setChartType(string $type): void
    {
        $this->chartType = $type;
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function updatedReferenceDate(): void
    {
        $this->tahun = (int) Carbon::parse($this->referenceDate)->year;
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function updatedTahun(): void
    {
        $selectedYear = (int) $this->tahun;
        $currentYear = (int) Carbon::today()->year;

        if ($selectedYear === $currentYear) {
            $this->referenceDate = min(Carbon::today()->format('Y-m-d'), $this->maxAvailableDate);
        } else {
            $this->referenceDate = Carbon::createFromDate($selectedYear, 12, 31)->format('Y-m-d');
        }

        if ((int) $this->tahunPembanding === $selectedYear) {
            foreach ($this->availableYears as $ay) {
                if ((int) $ay !== $selectedYear) {
                    $this->tahunPembanding = (int) $ay;
                    break;
                }
            }
        }

        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function updatedTahunPembanding(): void
    {
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function updatedStartDate(): void
    {
        if ($this->startDate && $this->endDate && $this->startDate > $this->endDate) {
            $this->endDate = $this->startDate;
        }
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function updatedEndDate(): void
    {
        if ($this->startDate && $this->endDate && $this->endDate < $this->startDate) {
            $this->startDate = $this->endDate;
        }
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function toggleComparing(): void
    {
        $this->isComparing = ! $this->isComparing;
        $this->cachedCalculatedData = null;
        $this->emitChartUpdate();
    }

    public function emitChartUpdate(): void
    {
        $data = $this->calculateData();
        $this->dispatch('updateQrisMasyarakatChart', [
            'chartData' => $data['chartData'],
            'chartType' => $this->chartType,
            'periode' => $this->periode,
            'filterSender' => $this->filterSender,
            'isComparing' => $this->isComparing,
        ]);
    }

    public function calculateData(): array
    {
        if ($this->cachedCalculatedData !== null) {
            return $this->cachedCalculatedData;
        }

        $labels = [];
        $motorTrx = [];
        $mobilTrx = [];
        $dinamisTrx = [];
        $motorRp = [];
        $mobilRp = [];
        $dinamisRp = [];

        $notice = null;
        $applySenderFilter = function ($q, $targetYear = null) use (&$notice) {
            if ($this->filterSender === 'disensor') {
                // Untuk tahun 2024 ke bawah, nama pengirim belum dicatat oleh perbankan
                if ($targetYear !== null && (int) $targetYear <= 2024) {
                    $notice = 'Catatan: Data identitas pengirim dari perbankan belum tersedia untuk tahun 2024 ke bawah. Menampilkan seluruh data transaksi.';

                    return;
                }
                $q->where(function ($sub) {
                    $sub->where('sender_name', 'LIKE', '%*%')
                        ->orWhere('sender_name', 'LIKE', '%XXX%')
                        ->orWhere('sender_name', 'LIKE', '%xxx%');
                });
            }
        };

        // ═════════════════════════════════════════════════════════════════════
        // MODE 1: KOMPARASI ANTAR TAHUN (YEAR-OVER-YEAR)
        // ═════════════════════════════════════════════════════════════════════
        if ($this->isComparing && $this->periode === '1_tahun') {
            $year1 = (int) ($this->tahun ?: Carbon::parse($this->referenceDate)->year);
            $year2 = (int) ($this->tahunPembanding ?: ($year1 - 1));

            $start1 = "$year1-01-01 00:00:00";
            $end1 = "$year1-12-31 23:59:59";
            $start2 = "$year2-01-01 00:00:00";
            $end2 = "$year2-12-31 23:59:59";

            // Query Tahun 1
            $q1 = DB::table('trans_non_tunai')
                ->selectRaw('
                    MONTH(tgl_transaksi) as m_key,
                    SUM(CASE WHEN total_nilai = 1000 THEN 1 ELSE 0 END) as motor_cnt,
                    SUM(CASE WHEN total_nilai = 1000 THEN total_nilai ELSE 0 END) as motor_rp,
                    SUM(CASE WHEN total_nilai = 2000 THEN 1 ELSE 0 END) as mobil_cnt,
                    SUM(CASE WHEN total_nilai = 2000 THEN total_nilai ELSE 0 END) as mobil_rp,
                    SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN 1 ELSE 0 END) as dinamis_cnt,
                    SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN total_nilai ELSE 0 END) as dinamis_rp,
                    COUNT(*) as total_cnt,
                    SUM(total_nilai) as total_rp
                ')
                ->where('status', 'SUCCEED')
                ->whereBetween('tgl_transaksi', [$start1, $end1]);
            $applySenderFilter($q1, $year1);
            $rows1 = $q1->groupBy('m_key')->get()->keyBy('m_key');

            // Query Tahun 2
            $q2 = DB::table('trans_non_tunai')
                ->selectRaw('
                    MONTH(tgl_transaksi) as m_key,
                    SUM(CASE WHEN total_nilai = 1000 THEN 1 ELSE 0 END) as motor_cnt,
                    SUM(CASE WHEN total_nilai = 1000 THEN total_nilai ELSE 0 END) as motor_rp,
                    SUM(CASE WHEN total_nilai = 2000 THEN 1 ELSE 0 END) as mobil_cnt,
                    SUM(CASE WHEN total_nilai = 2000 THEN total_nilai ELSE 0 END) as mobil_rp,
                    SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN 1 ELSE 0 END) as dinamis_cnt,
                    SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN total_nilai ELSE 0 END) as dinamis_rp,
                    COUNT(*) as total_cnt,
                    SUM(total_nilai) as total_rp
                ')
                ->where('status', 'SUCCEED')
                ->whereBetween('tgl_transaksi', [$start2, $end2]);
            $applySenderFilter($q2, $year2);
            $rows2 = $q2->groupBy('m_key')->get()->keyBy('m_key');

            $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $y1Trx = [];
            $y1Rp = [];
            $y2Trx = [];
            $y2Rp = [];
            $y1MotorTrx = [];
            $y1MotorRp = [];
            $y1MobilTrx = [];
            $y1MobilRp = [];
            $y1DinamisTrx = [];
            $y1DinamisRp = [];
            $y2MotorTrx = [];
            $y2MotorRp = [];
            $y2MobilTrx = [];
            $y2MobilRp = [];
            $y2DinamisTrx = [];
            $y2DinamisRp = [];
            $comparisonMonthly = [];

            for ($m = 1; $m <= 12; $m++) {
                $labels[] = $monthNames[$m - 1];

                $r1 = $rows1[$m] ?? null;
                $m1Trx = (int) ($r1->motor_cnt ?? 0);
                $m1Rp = (int) ($r1->motor_rp ?? 0);
                $c1Trx = (int) ($r1->mobil_cnt ?? 0);
                $c1Rp = (int) ($r1->mobil_rp ?? 0);
                $d1Trx = (int) ($r1->dinamis_cnt ?? 0);
                $d1Rp = (int) ($r1->dinamis_rp ?? 0);
                $tot1MTrx = $m1Trx + $c1Trx + $d1Trx;
                $tot1MRp = $m1Rp + $c1Rp + $d1Rp;

                $r2 = $rows2[$m] ?? null;
                $m2Trx = (int) ($r2->motor_cnt ?? 0);
                $m2Rp = (int) ($r2->motor_rp ?? 0);
                $c2Trx = (int) ($r2->mobil_cnt ?? 0);
                $c2Rp = (int) ($r2->mobil_rp ?? 0);
                $d2Trx = (int) ($r2->dinamis_cnt ?? 0);
                $d2Rp = (int) ($r2->dinamis_rp ?? 0);
                $tot2MTrx = $m2Trx + $c2Trx + $d2Trx;
                $tot2MRp = $m2Rp + $c2Rp + $d2Rp;

                $y1Trx[] = $tot1MTrx;
                $y1Rp[] = $tot1MRp;
                $y2Trx[] = $tot2MTrx;
                $y2Rp[] = $tot2MRp;

                $y1MotorTrx[] = $m1Trx;
                $y1MotorRp[] = $m1Rp;
                $y1MobilTrx[] = $c1Trx;
                $y1MobilRp[] = $c1Rp;
                $y1DinamisTrx[] = $d1Trx;
                $y1DinamisRp[] = $d1Rp;

                $y2MotorTrx[] = $m2Trx;
                $y2MotorRp[] = $m2Rp;
                $y2MobilTrx[] = $c2Trx;
                $y2MobilRp[] = $c2Rp;
                $y2DinamisTrx[] = $d2Trx;
                $y2DinamisRp[] = $d2Rp;

                $diffMTrx = $tot1MTrx - $tot2MTrx;
                $growthMTrx = $tot2MTrx > 0 ? round(($diffMTrx / $tot2MTrx) * 100, 1) : ($tot1MTrx > 0 ? 100 : 0);

                $diffMRp = $tot1MRp - $tot2MRp;
                $growthMRp = $tot2MRp > 0 ? round(($diffMRp / $tot2MRp) * 100, 1) : ($tot1MRp > 0 ? 100 : 0);

                $comparisonMonthly[] = [
                    'bulan' => $monthNames[$m - 1],
                    'y1Trx' => $tot1MTrx,
                    'y1Rp' => $tot1MRp,
                    'y2Trx' => $tot2MTrx,
                    'y2Rp' => $tot2MRp,
                    'diffTrx' => $diffMTrx,
                    'growthTrx' => $growthMTrx,
                    'diffRp' => $diffMRp,
                    'growthRp' => $growthMRp,
                    'y1MotorTrx' => $m1Trx,
                    'y1MotorRp' => $m1Rp,
                    'y1MobilTrx' => $c1Trx,
                    'y1MobilRp' => $c1Rp,
                    'y1DinamisTrx' => $d1Trx,
                    'y1DinamisRp' => $d1Rp,
                    'y2MotorTrx' => $m2Trx,
                    'y2MotorRp' => $m2Rp,
                    'y2MobilTrx' => $c2Trx,
                    'y2MobilRp' => $c2Rp,
                    'y2DinamisTrx' => $d2Trx,
                    'y2DinamisRp' => $d2Rp,
                ];
            }

            $tot1Trx = array_sum($y1Trx);
            $tot1Rp = array_sum($y1Rp);
            $tot2Trx = array_sum($y2Trx);
            $tot2Rp = array_sum($y2Rp);

            $diffTotalTrx = $tot1Trx - $tot2Trx;
            $growthTotalTrx = $tot2Trx > 0 ? round(($diffTotalTrx / $tot2Trx) * 100, 1) : ($tot1Trx > 0 ? 100 : 0);

            $diffTotalRp = $tot1Rp - $tot2Rp;
            $growthTotalRp = $tot2Rp > 0 ? round(($diffTotalRp / $tot2Rp) * 100, 1) : ($tot1Rp > 0 ? 100 : 0);

            $tot1MotorTrx = array_sum($y1MotorTrx);
            $tot1MotorRp = array_sum($y1MotorRp);
            $tot1MobilTrx = array_sum($y1MobilTrx);
            $tot1MobilRp = array_sum($y1MobilRp);
            $tot1DinamisTrx = array_sum($y1DinamisTrx);
            $tot1DinamisRp = array_sum($y1DinamisRp);

            $tot2MotorTrx = array_sum($y2MotorTrx);
            $tot2MotorRp = array_sum($y2MotorRp);
            $tot2MobilTrx = array_sum($y2MobilTrx);
            $tot2MobilRp = array_sum($y2MobilRp);
            $tot2DinamisTrx = array_sum($y2DinamisTrx);
            $tot2DinamisRp = array_sum($y2DinamisRp);

            $diffMotorTrx = $tot1MotorTrx - $tot2MotorTrx;
            $growthMotorTrx = $tot2MotorTrx > 0 ? round(($diffMotorTrx / $tot2MotorTrx) * 100, 1) : ($tot1MotorTrx > 0 ? 100 : 0);

            $diffMobilTrx = $tot1MobilTrx - $tot2MobilTrx;
            $growthMobilTrx = $tot2MobilTrx > 0 ? round(($diffMobilTrx / $tot2MobilTrx) * 100, 1) : ($tot1MobilTrx > 0 ? 100 : 0);

            $diffDinamisTrx = $tot1DinamisTrx - $tot2DinamisTrx;
            $growthDinamisTrx = $tot2DinamisTrx > 0 ? round(($diffDinamisTrx / $tot2DinamisTrx) * 100, 1) : ($tot1DinamisTrx > 0 ? 100 : 0);

            // Total All non-tunai di masing-masing tahun
            $totAll1Rp = (int) DB::table('trans_non_tunai')->where('status', 'SUCCEED')->whereBetween('tgl_transaksi', [$start1, $end1])->sum('total_nilai');
            $totAll1Trx = (int) DB::table('trans_non_tunai')->where('status', 'SUCCEED')->whereBetween('tgl_transaksi', [$start1, $end1])->count();
            $totAll2Rp = (int) DB::table('trans_non_tunai')->where('status', 'SUCCEED')->whereBetween('tgl_transaksi', [$start2, $end2])->sum('total_nilai');
            $totAll2Trx = (int) DB::table('trans_non_tunai')->where('status', 'SUCCEED')->whereBetween('tgl_transaksi', [$start2, $end2])->count();

            $pct1KontribusiRp = $totAll1Rp > 0 ? round(($tot1Rp / $totAll1Rp) * 100, 2) : 0;
            $pct1KontribusiTrx = $totAll1Trx > 0 ? round(($tot1Trx / $totAll1Trx) * 100, 2) : 0;
            $pct2KontribusiRp = $totAll2Rp > 0 ? round(($tot2Rp / $totAll2Rp) * 100, 2) : 0;
            $pct2KontribusiTrx = $totAll2Trx > 0 ? round(($tot2Trx / $totAll2Trx) * 100, 2) : 0;

            $summary = [
                'isComparing' => true,
                'year1' => $year1,
                'year2' => $year2,
                'tot1Trx' => $tot1Trx,
                'tot1Rp' => $tot1Rp,
                'tot2Trx' => $tot2Trx,
                'tot2Rp' => $tot2Rp,
                'diffTotalTrx' => $diffTotalTrx,
                'growthTotalTrx' => $growthTotalTrx,
                'diffTotalRp' => $diffTotalRp,
                'growthTotalRp' => $growthTotalRp,
                'tot1MotorTrx' => $tot1MotorTrx,
                'tot1MotorRp' => $tot1MotorRp,
                'tot1MobilTrx' => $tot1MobilTrx,
                'tot1MobilRp' => $tot1MobilRp,
                'tot1DinamisTrx' => $tot1DinamisTrx,
                'tot1DinamisRp' => $tot1DinamisRp,
                'tot2MotorTrx' => $tot2MotorTrx,
                'tot2MotorRp' => $tot2MotorRp,
                'tot2MobilTrx' => $tot2MobilTrx,
                'tot2MobilRp' => $tot2MobilRp,
                'tot2DinamisTrx' => $tot2DinamisTrx,
                'tot2DinamisRp' => $tot2DinamisRp,
                'diffMotorTrx' => $diffMotorTrx,
                'growthMotorTrx' => $growthMotorTrx,
                'diffMobilTrx' => $diffMobilTrx,
                'growthMobilTrx' => $growthMobilTrx,
                'diffDinamisTrx' => $diffDinamisTrx,
                'growthDinamisTrx' => $growthDinamisTrx,
                'totAll1Rp' => $totAll1Rp,
                'totAll1Trx' => $totAll1Trx,
                'totAll2Rp' => $totAll2Rp,
                'totAll2Trx' => $totAll2Trx,
                'pct1KontribusiRp' => $pct1KontribusiRp,
                'pct1KontribusiTrx' => $pct1KontribusiTrx,
                'pct2KontribusiRp' => $pct2KontribusiRp,
                'pct2KontribusiTrx' => $pct2KontribusiTrx,
                'comparisonMonthly' => $comparisonMonthly,
                'notice' => $notice,
                'periodeLabel' => "Perbandingan Tahun {$year1} vs {$year2}",

                // Kunci fallback
                'totTrx' => $tot1Trx,
                'totRp' => $tot1Rp,
                'totMotor' => $tot1MotorTrx,
                'totMobil' => $tot1MobilTrx,
                'totDinamis' => $tot1DinamisTrx,
                'totMotorRp' => $tot1MotorRp,
                'totMobilRp' => $tot1MobilRp,
                'totDinamisRp' => $tot1DinamisRp,
                'pctMotor' => $tot1Trx > 0 ? round(($tot1MotorTrx / $tot1Trx) * 100, 1) : 0,
                'pctMobil' => $tot1Trx > 0 ? round(($tot1MobilTrx / $tot1Trx) * 100, 1) : 0,
                'pctDinamis' => $tot1Trx > 0 ? round(($tot1DinamisTrx / $tot1Trx) * 100, 1) : 0,
                'totAllRp' => $totAll1Rp,
                'totAllTrx' => $totAll1Trx,
                'pctKontribusiRp' => $pct1KontribusiRp,
                'pctKontribusiTrx' => $pct1KontribusiTrx,
                'pctMotorKontribusiRp' => $totAll1Rp > 0 ? round(($tot1MotorRp / $totAll1Rp) * 100, 2) : 0,
                'pctMotorKontribusiTrx' => $totAll1Trx > 0 ? round(($tot1MotorTrx / $totAll1Trx) * 100, 2) : 0,
                'pctMobilKontribusiRp' => $totAll1Rp > 0 ? round(($tot1MobilRp / $totAll1Rp) * 100, 2) : 0,
                'pctMobilKontribusiTrx' => $totAll1Trx > 0 ? round(($tot1MobilTrx / $totAll1Trx) * 100, 2) : 0,
                'pctDinamisKontribusiRp' => $totAll1Rp > 0 ? round(($tot1DinamisRp / $totAll1Rp) * 100, 2) : 0,
                'pctDinamisKontribusiTrx' => $totAll1Trx > 0 ? round(($tot1DinamisTrx / $totAll1Trx) * 100, 2) : 0,
            ];

            $chartData = [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => "Tahun {$year1}",
                        'data' => $y1Trx,
                        'rupiahData' => $y1Rp,
                        'borderColor' => '#8b5cf6', // Purple-500
                        'backgroundColor' => $this->chartType === 'line' ? 'rgba(139, 92, 246, 0.15)' : '#8b5cf6',
                        'borderWidth' => 2,
                        'tension' => 0.35,
                        'fill' => $this->chartType === 'line',
                        'pointRadius' => 3,
                        'pointHoverRadius' => 5,
                        'pointBackgroundColor' => '#8b5cf6',
                    ],
                    [
                        'label' => "Tahun {$year2}",
                        'data' => $y2Trx,
                        'rupiahData' => $y2Rp,
                        'borderColor' => '#f59e0b', // Amber-500
                        'backgroundColor' => $this->chartType === 'line' ? 'rgba(245, 158, 11, 0.15)' : '#f59e0b',
                        'borderWidth' => 2,
                        'tension' => 0.35,
                        'fill' => $this->chartType === 'line',
                        'pointRadius' => 3,
                        'pointHoverRadius' => 5,
                        'pointBackgroundColor' => '#f59e0b',
                    ],
                ],
            ];

            $this->cachedCalculatedData = [
                'summary' => $summary,
                'chartData' => $chartData,
            ];

            return $this->cachedCalculatedData;
        }

        // ═════════════════════════════════════════════════════════════════════
        // MODE 2: RENTANG TANGGAL BEBAS (KUSTOM)
        // ═════════════════════════════════════════════════════════════════════
        if ($this->periode === 'kustom') {
            $start = Carbon::parse($this->startDate ?: $this->referenceDate)->startOfDay();
            $end = Carbon::parse($this->endDate ?: $this->referenceDate)->endOfDay();
            if ($start > $end) {
                $temp = $start->copy();
                $start = $end->copy()->startOfDay();
                $end = $temp->copy()->endOfDay();
            }

            $diffDays = $start->diffInDays($end) + 1;
            $targetYear = $start->year;

            if ($diffDays <= 60) {
                // Pengelompokan harian
                $query = DB::table('trans_non_tunai')
                    ->selectRaw('
                        DATE(tgl_transaksi) as d_key,
                        SUM(CASE WHEN total_nilai = 1000 THEN 1 ELSE 0 END) as motor_cnt,
                        SUM(CASE WHEN total_nilai = 1000 THEN total_nilai ELSE 0 END) as motor_rp,
                        SUM(CASE WHEN total_nilai = 2000 THEN 1 ELSE 0 END) as mobil_cnt,
                        SUM(CASE WHEN total_nilai = 2000 THEN total_nilai ELSE 0 END) as mobil_rp,
                        SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN 1 ELSE 0 END) as dinamis_cnt,
                        SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN total_nilai ELSE 0 END) as dinamis_rp,
                        COUNT(*) as total_cnt,
                        SUM(total_nilai) as total_rp
                    ')
                    ->where('status', 'SUCCEED')
                    ->whereBetween('tgl_transaksi', [$start, $end]);

                $applySenderFilter($query, $targetYear);
                $rows = $query->groupBy('d_key')->get()->keyBy('d_key');

                $curr = $start->copy();
                while ($curr <= $end) {
                    $key = $curr->format('Y-m-d');
                    $labels[] = $curr->isoFormat('D MMM');

                    $r = $rows[$key] ?? null;
                    $motorTrx[] = (int) ($r->motor_cnt ?? 0);
                    $motorRp[] = (int) ($r->motor_rp ?? 0);
                    $mobilTrx[] = (int) ($r->mobil_cnt ?? 0);
                    $mobilRp[] = (int) ($r->mobil_rp ?? 0);
                    $dinamisTrx[] = (int) ($r->dinamis_cnt ?? 0);
                    $dinamisRp[] = (int) ($r->dinamis_rp ?? 0);

                    $curr->addDay();
                }
            } else {
                // Pengelompokan bulanan jika rentang > 60 hari
                $query = DB::table('trans_non_tunai')
                    ->selectRaw("
                        DATE_FORMAT(tgl_transaksi, '%Y-%m') as m_key,
                        SUM(CASE WHEN total_nilai = 1000 THEN 1 ELSE 0 END) as motor_cnt,
                        SUM(CASE WHEN total_nilai = 1000 THEN total_nilai ELSE 0 END) as motor_rp,
                        SUM(CASE WHEN total_nilai = 2000 THEN 1 ELSE 0 END) as mobil_cnt,
                        SUM(CASE WHEN total_nilai = 2000 THEN total_nilai ELSE 0 END) as mobil_rp,
                        SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN 1 ELSE 0 END) as dinamis_cnt,
                        SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN total_nilai ELSE 0 END) as dinamis_rp,
                        COUNT(*) as total_cnt,
                        SUM(total_nilai) as total_rp
                    ")
                    ->where('status', 'SUCCEED')
                    ->whereBetween('tgl_transaksi', [$start, $end]);

                $applySenderFilter($query, $targetYear);
                $rows = $query->groupBy('m_key')->get()->keyBy('m_key');

                $curr = $start->copy()->startOfMonth();
                $endMonth = $end->copy()->startOfMonth();
                while ($curr <= $endMonth) {
                    $key = $curr->format('Y-m');
                    $labels[] = $curr->isoFormat('MMM YYYY');

                    $r = $rows[$key] ?? null;
                    $motorTrx[] = (int) ($r->motor_cnt ?? 0);
                    $motorRp[] = (int) ($r->motor_rp ?? 0);
                    $mobilTrx[] = (int) ($r->mobil_cnt ?? 0);
                    $mobilRp[] = (int) ($r->mobil_rp ?? 0);
                    $dinamisTrx[] = (int) ($r->dinamis_cnt ?? 0);
                    $dinamisRp[] = (int) ($r->dinamis_rp ?? 0);

                    $curr->addMonth();
                }
            }

            $periodeLabel = $start->isoFormat('D MMM YYYY').' - '.$end->isoFormat('D MMM YYYY');

            // ═════════════════════════════════════════════════════════════════════
            // MODE 3: PRESET 7 HARI
            // ═════════════════════════════════════════════════════════════════════
        } elseif ($this->periode === '7_hari') {
            $end = Carbon::parse($this->referenceDate)->endOfDay();
            $start = Carbon::parse($this->referenceDate)->subDays(6)->startOfDay();
            $targetYear = Carbon::parse($this->referenceDate)->year;

            $query = DB::table('trans_non_tunai')
                ->selectRaw('
                    DATE(tgl_transaksi) as d_key,
                    SUM(CASE WHEN total_nilai = 1000 THEN 1 ELSE 0 END) as motor_cnt,
                    SUM(CASE WHEN total_nilai = 1000 THEN total_nilai ELSE 0 END) as motor_rp,
                    SUM(CASE WHEN total_nilai = 2000 THEN 1 ELSE 0 END) as mobil_cnt,
                    SUM(CASE WHEN total_nilai = 2000 THEN total_nilai ELSE 0 END) as mobil_rp,
                    SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN 1 ELSE 0 END) as dinamis_cnt,
                    SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN total_nilai ELSE 0 END) as dinamis_rp,
                    COUNT(*) as total_cnt,
                    SUM(total_nilai) as total_rp
                ')
                ->where('status', 'SUCCEED')
                ->whereBetween('tgl_transaksi', [$start, $end]);

            $applySenderFilter($query, $targetYear);
            $rows = $query->groupBy('d_key')->get()->keyBy('d_key');

            $curr = $start->copy();
            while ($curr <= $end) {
                $key = $curr->format('Y-m-d');
                $labels[] = $curr->isoFormat('D MMM');

                $r = $rows[$key] ?? null;
                $motorTrx[] = (int) ($r->motor_cnt ?? 0);
                $motorRp[] = (int) ($r->motor_rp ?? 0);
                $mobilTrx[] = (int) ($r->mobil_cnt ?? 0);
                $mobilRp[] = (int) ($r->mobil_rp ?? 0);
                $dinamisTrx[] = (int) ($r->dinamis_cnt ?? 0);
                $dinamisRp[] = (int) ($r->dinamis_rp ?? 0);

                $curr->addDay();
            }

            $periodeLabel = $start->isoFormat('D MMM YYYY').' - '.$end->isoFormat('D MMM YYYY');

            // ═════════════════════════════════════════════════════════════════════
            // MODE 4: PRESET 1 BULAN
            // ═════════════════════════════════════════════════════════════════════
        } elseif ($this->periode === '1_bulan') {
            $end = Carbon::parse($this->referenceDate)->endOfDay();
            $start = Carbon::parse($this->referenceDate)->subDays(29)->startOfDay();
            $targetYear = Carbon::parse($this->referenceDate)->year;

            $query = DB::table('trans_non_tunai')
                ->selectRaw('
                    DATE(tgl_transaksi) as d_key,
                    SUM(CASE WHEN total_nilai = 1000 THEN 1 ELSE 0 END) as motor_cnt,
                    SUM(CASE WHEN total_nilai = 1000 THEN total_nilai ELSE 0 END) as motor_rp,
                    SUM(CASE WHEN total_nilai = 2000 THEN 1 ELSE 0 END) as mobil_cnt,
                    SUM(CASE WHEN total_nilai = 2000 THEN total_nilai ELSE 0 END) as mobil_rp,
                    SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN 1 ELSE 0 END) as dinamis_cnt,
                    SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN total_nilai ELSE 0 END) as dinamis_rp,
                    COUNT(*) as total_cnt,
                    SUM(total_nilai) as total_rp
                ')
                ->where('status', 'SUCCEED')
                ->whereBetween('tgl_transaksi', [$start, $end]);

            $applySenderFilter($query, $targetYear);
            $rows = $query->groupBy('d_key')->get()->keyBy('d_key');

            $curr = $start->copy();
            while ($curr <= $end) {
                $key = $curr->format('Y-m-d');
                $labels[] = $curr->format('d/m');

                $r = $rows[$key] ?? null;
                $motorTrx[] = (int) ($r->motor_cnt ?? 0);
                $motorRp[] = (int) ($r->motor_rp ?? 0);
                $mobilTrx[] = (int) ($r->mobil_cnt ?? 0);
                $mobilRp[] = (int) ($r->mobil_rp ?? 0);
                $dinamisTrx[] = (int) ($r->dinamis_cnt ?? 0);
                $dinamisRp[] = (int) ($r->dinamis_rp ?? 0);

                $curr->addDay();
            }

            $periodeLabel = $start->isoFormat('D MMM YYYY').' - '.$end->isoFormat('D MMM YYYY');

            // ═════════════════════════════════════════════════════════════════════
            // MODE 5: PRESET 1 TAHUN (STANDAR)
            // ═════════════════════════════════════════════════════════════════════
        } else {
            $year = (int) ($this->tahun ?: Carbon::parse($this->referenceDate)->year);
            $start = "$year-01-01 00:00:00";
            $end = "$year-12-31 23:59:59";

            $query = DB::table('trans_non_tunai')
                ->selectRaw('
                    MONTH(tgl_transaksi) as m_key,
                    SUM(CASE WHEN total_nilai = 1000 THEN 1 ELSE 0 END) as motor_cnt,
                    SUM(CASE WHEN total_nilai = 1000 THEN total_nilai ELSE 0 END) as motor_rp,
                    SUM(CASE WHEN total_nilai = 2000 THEN 1 ELSE 0 END) as mobil_cnt,
                    SUM(CASE WHEN total_nilai = 2000 THEN total_nilai ELSE 0 END) as mobil_rp,
                    SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN 1 ELSE 0 END) as dinamis_cnt,
                    SUM(CASE WHEN total_nilai NOT IN (1000, 2000) THEN total_nilai ELSE 0 END) as dinamis_rp,
                    COUNT(*) as total_cnt,
                    SUM(total_nilai) as total_rp
                ')
                ->where('status', 'SUCCEED')
                ->whereBetween('tgl_transaksi', [$start, $end]);

            $applySenderFilter($query, $year);
            $rows = $query->groupBy('m_key')->get()->keyBy('m_key');

            $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            for ($m = 1; $m <= 12; $m++) {
                $labels[] = $monthNames[$m - 1];

                $r = $rows[$m] ?? null;
                $motorTrx[] = (int) ($r->motor_cnt ?? 0);
                $motorRp[] = (int) ($r->motor_rp ?? 0);
                $mobilTrx[] = (int) ($r->mobil_cnt ?? 0);
                $mobilRp[] = (int) ($r->mobil_rp ?? 0);
                $dinamisTrx[] = (int) ($r->dinamis_cnt ?? 0);
                $dinamisRp[] = (int) ($r->dinamis_rp ?? 0);
            }

            $periodeLabel = 'Tahun '.$year;
        }

        $totMotor = array_sum($motorTrx);
        $totMobil = array_sum($mobilTrx);
        $totDinamis = array_sum($dinamisTrx);
        $totTrx = $totMotor + $totMobil + $totDinamis;

        $totMotorRp = array_sum($motorRp);
        $totMobilRp = array_sum($mobilRp);
        $totDinamisRp = array_sum($dinamisRp);
        $totRp = $totMotorRp + $totMobilRp + $totDinamisRp;

        $pctMotor = $totTrx > 0 ? round(($totMotor / $totTrx) * 100, 1) : 0;
        $pctMobil = $totTrx > 0 ? round(($totMobil / $totTrx) * 100, 1) : 0;
        $pctDinamis = $totTrx > 0 ? round(($totDinamis / $totTrx) * 100, 1) : 0;

        $pctMotorRp = $totRp > 0 ? round(($totMotorRp / $totRp) * 100, 1) : 0;
        $pctMobilRp = $totRp > 0 ? round(($totMobilRp / $totRp) * 100, 1) : 0;
        $pctDinamisRp = $totRp > 0 ? round(($totDinamisRp / $totRp) * 100, 1) : 0;

        // ── Query total pendapatan semua transaksi non-tunai di periode yang sama ────────
        $totAllRp = (int) DB::table('trans_non_tunai')
            ->where('status', 'SUCCEED')
            ->whereBetween('tgl_transaksi', [$start, $end])
            ->sum('total_nilai');

        $totAllTrx = (int) DB::table('trans_non_tunai')
            ->where('status', 'SUCCEED')
            ->whereBetween('tgl_transaksi', [$start, $end])
            ->count();

        // Kontribusi gabungan
        $pctKontribusiRp = $totAllRp > 0 ? round(($totRp / $totAllRp) * 100, 2) : 0;
        $pctKontribusiTrx = $totAllTrx > 0 ? round(($totTrx / $totAllTrx) * 100, 2) : 0;

        // Kontribusi terpisah
        $pctMotorKontribusiRp = $totAllRp > 0 ? round(($totMotorRp / $totAllRp) * 100, 2) : 0;
        $pctMotorKontribusiTrx = $totAllTrx > 0 ? round(($totMotor / $totAllTrx) * 100, 2) : 0;
        $pctMobilKontribusiRp = $totAllRp > 0 ? round(($totMobilRp / $totAllRp) * 100, 2) : 0;
        $pctMobilKontribusiTrx = $totAllTrx > 0 ? round(($totMobil / $totAllTrx) * 100, 2) : 0;
        $pctDinamisKontribusiRp = $totAllRp > 0 ? round(($totDinamisRp / $totAllRp) * 100, 2) : 0;
        $pctDinamisKontribusiTrx = $totAllTrx > 0 ? round(($totDinamis / $totAllTrx) * 100, 2) : 0;

        $summary = [
            'isComparing' => false,
            'totMotor' => $totMotor,
            'totMobil' => $totMobil,
            'totDinamis' => $totDinamis,
            'totTrx' => $totTrx,
            'totMotorRp' => $totMotorRp,
            'totMobilRp' => $totMobilRp,
            'totDinamisRp' => $totDinamisRp,
            'totRp' => $totRp,
            'pctMotor' => $pctMotor,
            'pctMobil' => $pctMobil,
            'pctDinamis' => $pctDinamis,
            'pctMotorRp' => $pctMotorRp,
            'pctMobilRp' => $pctMobilRp,
            'pctDinamisRp' => $pctDinamisRp,
            'periodeLabel' => $periodeLabel,
            'totAllRp' => $totAllRp,
            'totAllTrx' => $totAllTrx,
            'pctKontribusiRp' => $pctKontribusiRp,
            'pctKontribusiTrx' => $pctKontribusiTrx,
            'pctMotorKontribusiRp' => $pctMotorKontribusiRp,
            'pctMotorKontribusiTrx' => $pctMotorKontribusiTrx,
            'pctMobilKontribusiRp' => $pctMobilKontribusiRp,
            'pctMobilKontribusiTrx' => $pctMobilKontribusiTrx,
            'pctDinamisKontribusiRp' => $pctDinamisKontribusiRp,
            'pctDinamisKontribusiTrx' => $pctDinamisKontribusiTrx,
            'notice' => $notice,
        ];

        $chartData = [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Motor (Rp 1.000)',
                    'data' => $motorTrx,
                    'rupiahData' => $motorRp,
                    'borderColor' => '#06b6d4', // Cyan-500
                    'backgroundColor' => $this->chartType === 'line' ? 'rgba(6, 182, 212, 0.15)' : '#06b6d4',
                    'borderWidth' => 2,
                    'tension' => 0.35,
                    'fill' => $this->chartType === 'line',
                    'pointRadius' => 3,
                    'pointHoverRadius' => 5,
                    'pointBackgroundColor' => '#06b6d4',
                ],
                [
                    'label' => 'Mobil (Rp 2.000)',
                    'data' => $mobilTrx,
                    'rupiahData' => $mobilRp,
                    'borderColor' => '#8b5cf6', // Purple-500
                    'backgroundColor' => $this->chartType === 'line' ? 'rgba(139, 92, 246, 0.15)' : '#8b5cf6',
                    'borderWidth' => 2,
                    'tension' => 0.35,
                    'fill' => $this->chartType === 'line',
                    'pointRadius' => 3,
                    'pointHoverRadius' => 5,
                    'pointBackgroundColor' => '#8b5cf6',
                ],
                [
                    'label' => 'QRIS Dinamis',
                    'data' => $dinamisTrx,
                    'rupiahData' => $dinamisRp,
                    'borderColor' => '#f59e0b', // Amber-500
                    'backgroundColor' => $this->chartType === 'line' ? 'rgba(245, 158, 11, 0.15)' : '#f59e0b',
                    'borderWidth' => 2,
                    'tension' => 0.35,
                    'fill' => $this->chartType === 'line',
                    'pointRadius' => 3,
                    'pointHoverRadius' => 5,
                    'pointBackgroundColor' => '#f59e0b',
                ],
            ],
        ];

        $this->cachedCalculatedData = [
            'summary' => $summary,
            'chartData' => $chartData,
        ];

        return $this->cachedCalculatedData;
    }

    public function render()
    {
        $calculated = $this->calculateData();

        return view('livewire.analisa.widget-chart-qris-masyarakat', [
            'summary' => $calculated['summary'],
            'chartData' => $calculated['chartData'],
            'periode' => $this->periode,
            'filterSender' => $this->filterSender,
            'chartType' => $this->chartType,
            'availableYears' => $this->availableYears,
            'maxAvailableDate' => $this->maxAvailableDate,
            'referenceDate' => $this->referenceDate,
            'tahun' => $this->tahun,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'isComparing' => $this->isComparing,
            'tahunPembanding' => $this->tahunPembanding,
        ]);
    }
}
