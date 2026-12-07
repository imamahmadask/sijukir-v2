<?php

namespace App\Exports;

use App\Services\KorlapScoreService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AnalisaRekapKorlapTahunExport implements FromArray, ShouldAutoSize, WithEvents, WithStrictNullComparison, WithTitle
{
    /** @var array<int, int> */
    protected array $months;

    /**
     * @param  array<int, int>  $months
     * @param  array<int, string>  $monthShortNames
     * @param  array{kecamatan?: string, status?: string, search?: string, max_total_jukir?: int}  $filters
     */
    public function __construct(
        protected Collection $processedSummaries,
        protected int $tahun,
        array $months,
        protected string $periodeLabel,
        protected string $totalColLabel,
        protected array $monthShortNames,
        protected array $filters = []
    ) {
        $this->months = array_values($months);
    }

    public function title(): string
    {
        $monthCount = count($this->months);
        if ($monthCount === 12) {
            $title = "Rekap {$this->tahun}";
        } elseif ($monthCount === 1) {
            $monthShort = $this->monthShortNames[$this->months[0]] ?? $this->months[0];
            $title = "Rekap {$monthShort} {$this->tahun}";
        } elseif ($monthCount > 1) {
            $firstShort = $this->monthShortNames[$this->months[0]] ?? $this->months[0];
            $lastShort = $this->monthShortNames[$this->months[$monthCount - 1]] ?? $this->months[$monthCount - 1];
            $title = "Rekap {$firstShort}-{$lastShort} {$this->tahun}";
        } else {
            $title = "Rekap {$this->tahun}";
        }

        $sanitized = (string) preg_replace('/[\\\\\\/?*\\[\\]:]/', '', $title);

        return substr($sanitized, 0, 31);
    }

    /**
     * @return array<int, array<int, mixed>>
     */
    public function array(): array
    {
        $monthCount = count($this->months);
        $totalCols = 3 + ($monthCount * 7) + 4 + 3;

        $kecLabel = ! empty($this->filters['kecamatan']) ? $this->filters['kecamatan'] : 'Semua';
        $statusLabel = ! empty($this->filters['status']) ? $this->filters['status'] : 'Semua';
        $searchLabel = ! empty($this->filters['search']) ? $this->filters['search'] : '-';
        $maxJukirInfo = ! empty($this->filters['max_total_jukir'])
            ? " | Acuan Maks Jukir: {$this->filters['max_total_jukir']}"
            : '';

        $rows = [];
        $rows[] = array_pad(["Rekap Analisa Tahunan Korlap - {$this->periodeLabel}"], $totalCols, '');
        $rows[] = array_pad([
            "Periode: {$this->periodeLabel} ({$monthCount} Bulan) | Kecamatan: {$kecLabel} | Status: {$statusLabel} | Pencarian: {$searchLabel} | Formula: 90% Mutu : 10% Beban (Skala 0-9){$maxJukirInfo}",
        ], $totalCols, '');
        $rows[] = array_fill(0, $totalCols, '');

        $headerRow1 = ['No', 'Korlap', 'Status'];
        $headerRow2 = ['', '', ''];

        foreach ($this->months as $month) {
            $headerRow1 = array_merge($headerRow1, [$this->monthShortNames[$month] ?? $month, '', '', '', '', '', '']);
            $headerRow2 = array_merge($headerRow2, ['Jukir', 'H (%)', 'K (%)', 'M (%)', 'Mutu', 'Beban', 'Skor']);
        }

        $headerRow1 = array_merge($headerRow1, [$this->totalColLabel, '', '', '', 'Skor Mutu', 'Skor Beban', 'Skor Akhir']);
        $headerRow2 = array_merge($headerRow2, ['Jukir', 'H (%)', 'K (%)', 'M (%)', '', '', '']);

        $rows[] = $headerRow1;
        $rows[] = $headerRow2;

        if ($this->processedSummaries->isEmpty()) {
            $rows[] = array_pad(["Tidak ada data rekap untuk periode {$this->periodeLabel}."], $totalCols, '');

            return $rows;
        }

        $no = 0;
        foreach ($this->processedSummaries as $summary) {
            $no++;
            $row = [
                $no,
                $summary['korlap_nama'],
                $summary['korlap_status'],
            ];

            foreach ($this->months as $month) {
                $monthScore = $summary['monthly_scores'][$month] ?? null;
                if ($monthScore !== null) {
                    $roundedMonth = isset($monthScore['persen_hijau_bulat'], $monthScore['persen_kuning_bulat'], $monthScore['persen_merah_bulat'])
                        ? [
                            'hijau' => (int) $monthScore['persen_hijau_bulat'],
                            'kuning' => (int) $monthScore['persen_kuning_bulat'],
                            'merah' => (int) $monthScore['persen_merah_bulat'],
                        ]
                        : KorlapScoreService::roundPercentagesToWhole(
                            (float) ($monthScore['ach_hijau'] ?? 0),
                            (float) ($monthScore['ach_kuning'] ?? 0),
                            (float) ($monthScore['ach_merah'] ?? 0)
                        );

                    $row[] = (int) ($monthScore['jml_jukir'] ?? 0);
                    $row[] = $roundedMonth['hijau'] / 100;
                    $row[] = $roundedMonth['kuning'] / 100;
                    $row[] = $roundedMonth['merah'] / 100;
                    $row[] = round((float) ($monthScore['skor_mutu'] ?? 0), 2);
                    $row[] = round((float) ($monthScore['skor_beban'] ?? 0), 2);
                    $row[] = round((float) ($monthScore['skor_akhir'] ?? 0), 2);
                } else {
                    $monthData = isset($summary['data']) ? $summary['data']->firstWhere('bulan', $month) : null;
                    $roundedMonth = KorlapScoreService::roundPercentagesToWhole(
                        (float) ($monthData->ach_hijau ?? 0),
                        (float) ($monthData->ach_kuning ?? 0),
                        (float) ($monthData->ach_merah ?? 0)
                    );

                    $row[] = (int) ($monthData->jml_jukir ?? 0);
                    $row[] = $roundedMonth['hijau'] / 100;
                    $row[] = $roundedMonth['kuning'] / 100;
                    $row[] = $roundedMonth['merah'] / 100;
                    $row[] = 0.00;
                    $row[] = 0.00;
                    $row[] = 0.00;
                }
            }

            $roundedTotal = isset($summary['persen_hijau_bulat'], $summary['persen_kuning_bulat'], $summary['persen_merah_bulat'])
                ? [
                    'hijau' => (int) $summary['persen_hijau_bulat'],
                    'kuning' => (int) $summary['persen_kuning_bulat'],
                    'merah' => (int) $summary['persen_merah_bulat'],
                ]
                : KorlapScoreService::roundPercentagesToWhole(
                    (float) $summary['persen_hijau'],
                    (float) $summary['persen_kuning'],
                    (float) $summary['persen_merah']
                );

            $row[] = (int) $summary['total_jukir'];
            $row[] = $roundedTotal['hijau'] / 100;
            $row[] = $roundedTotal['kuning'] / 100;
            $row[] = $roundedTotal['merah'] / 100;
            $row[] = round((float) ($summary['skor_mutu'] ?? 0), 2);
            $row[] = round((float) ($summary['skor_beban'] ?? 0), 2);
            $row[] = round((float) $summary['skor_akhir'], 2);

            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * @return array<string, callable>
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $monthCount = count($this->months);
                $totalStartColIndex = 4 + ($monthCount * 7);
                $scoreStartColIndex = $totalStartColIndex + 4;
                $totalCols = 3 + ($monthCount * 7) + 4 + 3;
                $lastCol = Coordinate::stringFromColumnIndex($totalCols);
                $dataCount = $this->processedSummaries->count();
                $lastRow = $dataCount > 0 ? 5 + $dataCount : 6;

                $sheet->mergeCells("A1:{$lastCol}1");
                $sheet->mergeCells("A2:{$lastCol}2");

                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);
                $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10)->getColor()->setARGB('FF4B5563');

                $sheet->mergeCells('A4:A5');
                $sheet->mergeCells('B4:B5');
                $sheet->mergeCells('C4:C5');

                for ($m = 0; $m < $monthCount; $m++) {
                    $startCol = Coordinate::stringFromColumnIndex(4 + ($m * 7));
                    $endCol = Coordinate::stringFromColumnIndex(4 + ($m * 7) + 6);
                    $sheet->mergeCells("{$startCol}4:{$endCol}4");
                }

                $totalStartCol = Coordinate::stringFromColumnIndex($totalStartColIndex);
                $totalEndCol = Coordinate::stringFromColumnIndex($totalStartColIndex + 3);
                $sheet->mergeCells("{$totalStartCol}4:{$totalEndCol}4");

                for ($s = 0; $s < 3; $s++) {
                    $scoreCol = Coordinate::stringFromColumnIndex($scoreStartColIndex + $s);
                    $sheet->mergeCells("{$scoreCol}4:{$scoreCol}5");
                }

                $sheet->getStyle("A4:{$lastCol}5")->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle("A4:{$lastCol}4")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFE0E7FF');

                $sheet->getStyle("A5:{$lastCol}5")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFF3F4F6');

                $sheet->getStyle("{$totalStartCol}4:{$lastCol}4")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFC7D2FE');
                $sheet->getStyle("{$totalStartCol}5:{$lastCol}5")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFE0E7FF');

                $sheet->getStyle("A4:{$lastCol}{$lastRow}")->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN)
                    ->getColor()
                    ->setARGB('FFCBD5E1');

                if ($dataCount > 0) {
                    $sheet->getStyle("A6:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("B6:B{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle("C6:C{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D6:{$lastCol}{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    for ($m = 0; $m < $monthCount; $m++) {
                        $baseIndex = 4 + ($m * 7);
                        $hCol = Coordinate::stringFromColumnIndex($baseIndex + 1);
                        $mCol = Coordinate::stringFromColumnIndex($baseIndex + 3);
                        $sheet->getStyle("{$hCol}6:{$mCol}{$lastRow}")
                            ->getNumberFormat()
                            ->setFormatCode('0%');

                        $mutuCol = Coordinate::stringFromColumnIndex($baseIndex + 4);
                        $skorCol = Coordinate::stringFromColumnIndex($baseIndex + 6);
                        $sheet->getStyle("{$mutuCol}6:{$skorCol}{$lastRow}")
                            ->getNumberFormat()
                            ->setFormatCode('0.00');
                    }

                    $totalHCol = Coordinate::stringFromColumnIndex($totalStartColIndex + 1);
                    $totalMCol = Coordinate::stringFromColumnIndex($totalStartColIndex + 3);
                    $sheet->getStyle("{$totalHCol}6:{$totalMCol}{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('0%');

                    $scoreStartCol = Coordinate::stringFromColumnIndex($scoreStartColIndex);
                    $sheet->getStyle("{$scoreStartCol}6:{$lastCol}{$lastRow}")
                        ->getNumberFormat()
                        ->setFormatCode('0.00');

                    $sheet->getStyle("{$totalStartCol}6:{$lastCol}{$lastRow}")->getFont()->setBold(true);
                } else {
                    $sheet->mergeCells("A6:{$lastCol}6");
                    $sheet->getStyle('A6')->getFont()->setItalic(true);
                    $sheet->getStyle('A6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                $sheet->freezePane('D6');
                $sheet->getRowDimension(1)->setRowHeight(22);
                $sheet->getRowDimension(4)->setRowHeight(20);
                $sheet->getRowDimension(5)->setRowHeight(20);
            },
        ];
    }
}
