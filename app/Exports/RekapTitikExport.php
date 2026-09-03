<?php

namespace App\Exports;

use App\Models\Lokasi;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RekapTitikExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public $bulan;

    public $tahun;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function headings(): array
    {
        return [
            'Tahun',
            'Bulan',
            'Titik Parkir',
            'Lokasi Parkir',
            'Kecamatan',
            'Korlap',
            'Jukir',
        ];
    }

    public function map($titik): array
    {
        return [
            Carbon::parse($titik->tgl_registrasi)->format('Y'),
            Carbon::parse($titik->tgl_registrasi)->format('M'),
            $titik->titik_parkir,
            $titik->lokasi_parkir,
            $titik->area->Kecamatan,
            $titik->korlap->nama,
            $titik->jukir->pluck('nama_jukir')->implode(', '),
        ];
    }

    /**
     * @return Collection
     */
    public function collection(): Enumerable
    {
        $titik = Lokasi::with('jukir')->whereRaw('YEAR(tgl_registrasi) = ?', [$this->tahun])
            ->when($this->bulan, function ($query) {
                return $query->whereRaw('MONTH(tgl_registrasi) = ?', [$this->bulan]);
            })
            ->orderBy('tgl_registrasi')
            ->get();

        return $titik;
    }
}
