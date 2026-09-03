<?php

namespace App\Exports;

use App\Models\SummaryMonth;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PerolehanPerBulanExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public $tahun;

    public $tahunAkhir;

    public function __construct($tahun, $tahunAkhir)
    {
        $this->tahun = $tahun;
        $this->tahunAkhir = $tahunAkhir;
    }

    public function headings(): array
    {
        return [
            'Bulan',
            'Tahun',
            'Berlangganan',
            'Tunai',
            'Jumlah Transaksi',
            'Non Tunai',
            'Total',
        ];
    }

    public function map($dataByBulan): array
    {
        return [
            date('F', mktime(0, 0, 0, (int) $dataByBulan->bulan, 1)),
            $dataByBulan->tahun,
            $dataByBulan->berlangganan,
            $dataByBulan->tunai,
            $dataByBulan->jml_trx,
            $dataByBulan->non_tunai,
            $dataByBulan->total,
        ];
    }

    public function collection(): Enumerable
    {
        $dataByBulan = SummaryMonth::whereBetween('tahun', [$this->tahun, $this->tahunAkhir])
            ->orderBy('bulan', 'Asc')
            ->orderBy('tahun', 'Asc')
            ->get();

        return $dataByBulan;
    }
}
