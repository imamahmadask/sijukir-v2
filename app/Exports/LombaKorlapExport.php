<?php

namespace App\Exports;

use App\Models\SummaryLombaKorlap;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LombaKorlapExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public $bulan;

    public $tahun;

    public $bulanName;

    public $bulanAwal;

    public $bulanAkhir;

    public $nilaiAwal;

    public $nilaiAkhir;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;

        if ($this->bulan >= 2 && $this->bulan <= 10) {
            $this->bulanName = date('F', mktime(0, 0, 0, $this->bulan, 1));
            $this->bulanAwal = $this->bulan;
            $this->bulanAkhir = $this->bulan;
        } elseif ($this->bulan == 'all') {
            $this->bulanName = 'Feb-Okt';
            $this->bulanAwal = 13;
            $this->bulanAkhir = 13;
        }
    }

    public function headings(): array
    {
        return [
            'Bulan',
            'Tahun',
            'Korlap',
            'Kat.1',
            'Kat.2',
            'Kat.3',
            'Jumlah Jukir',
            'Potensi Tap',
            'Target Tap',
            'Perolehan Tap',
            'Perolehan Nominal',
            'Achievement',
        ];
    }

    public function map($korlap): array
    {
        return [
            $this->bulanName,
            $this->tahun,
            $korlap->korlap->nama,
            $korlap->kategori_1,
            $korlap->kategori_2,
            $korlap->kategori_3,
            $korlap->total_jukir,
            $korlap->potensi_tap,
            $korlap->target_tap,
            $korlap->perolehan_tap,
            $korlap->perolehan_nominal,
            $korlap->persentase.' %',
        ];
    }

    public function collection(): Enumerable
    {
        $korlap = SummaryLombaKorlap::with('korlap')
            ->selectRaw('korlap_id, sum(kategori_1) as kategori_1, sum(kategori_2) as kategori_2, sum(kategori_3) as kategori_3,
                sum(total_jukir) as total_jukir, sum(potensi_tap) as potensi_tap, sum(target_tap) as target_tap,
                sum(perolehan_tap) as perolehan_tap, sum(perolehan_nominal) as perolehan_nominal, sum(persentase) as persentase')
            ->where('tahun', $this->tahun)
            ->whereBetween('bulan', [$this->bulanAwal, $this->bulanAkhir])
            ->groupBy('korlap_id')
            ->orderBy('persentase', 'Desc')
            ->get();

        return $korlap;
    }
}
