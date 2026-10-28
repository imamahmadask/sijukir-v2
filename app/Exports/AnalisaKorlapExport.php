<?php

namespace App\Exports;

use Illuminate\Support\Enumerable;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AnalisaKorlapExport implements FromCollection, WithHeadings, WithMapping
{
    public $tahun;

    public $korlap;

    public function __construct($tahun, $korlap)
    {
        $this->tahun = $tahun;
        $this->korlap = $korlap;
    }

    public function headings(): array
    {
        return [
            'Korlap',
            'Nama Jukir',
            'Merchant',
            'Titik',
            'Lokasi',
            'Bulan',
            'Tahun',
            'Potensi Harian',
            'Potensi Bulanan',
            'Potensi Tahunan',
            'Non Tunai',
            'Kurang Setor',
        ];
    }

    public function map($analisa): array
    {
        return [
            $analisa->nama,
            $analisa->nama_jukir,
            $analisa->merchant_name,
            $analisa->titik_parkir,
            $analisa->lokasi_parkir,
            date('M', mktime(0, 0, 0, $analisa->bulan, 1)),
            $this->tahun,
            $analisa->PotensiHarian,
            $analisa->PotensiBulanan,
            $analisa->potensi,
            $analisa->Total,
            $analisa->kurang_setor,
        ];
    }

    public function collection(): Enumerable
    {
        $analisa = DB::table('jukirs')
            ->select(
                DB::raw('jukirs.id, jukirs.nama_jukir, jukirs.status, jukirs.kode_jukir,
                                lokasis.titik_parkir, lokasis.lokasi_parkir, korlaps.nama, merchant.merchant_name,
                                summary_jukir_month.bulan AS bulan,
                                summary_jukir_month.potensi as potensi,
                                summary_jukir_month.non_tunai as Total,
                                summary_jukir_month.kurang_setor as kurang_setor,
                                IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) as PotensiHarian,
                                IF(jukirs.uji_petik > 0, jukirs.potensi_bulanan_upl, jukirs.potensi_bulanan) as PotensiBulanan')
            )
            ->leftJoin('lokasis', 'jukirs.lokasi_id', 'lokasis.id')
            ->leftJoin('merchant', 'jukirs.merchant_id', 'merchant.id')
            ->leftJoin('korlaps', 'korlaps.id', 'lokasis.korlap_id')
            ->leftJoin('summary_jukir_month', 'jukirs.id', 'summary_jukir_month.jukir_id')
            ->where('summary_jukir_month.tahun', $this->tahun)
            ->where(function ($query) {
                $query->where('korlaps.id', $this->korlap);
            })
            ->where('summary_jukir_month.ket_jukir', 'Active')
            ->where('jukirs.status', 'Non-Tunai')
                    // ->orderBy('Total', 'Desc')
            ->orderBy('jukirs.nama_jukir', 'Asc')
            ->orderBy('summary_jukir_month.bulan', 'Asc')
                    // ->groupBy('jukirs.id')
            ->get();

        // dd($analisa);
        return $analisa;
    }
}
