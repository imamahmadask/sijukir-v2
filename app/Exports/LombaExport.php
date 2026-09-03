<?php

namespace App\Exports;

use Illuminate\Support\Enumerable;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LombaExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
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
            $this->bulanAwal = 2;
            $this->bulanAkhir = 10;
        }
    }

    public function headings(): array
    {
        return [
            'Kategori',
            'Bulan',
            'Tahun',
            'Nama Jukir',
            'Merchant Name',
            'Titik Parkir',
            'Lokasi Parkir',
            'Korlap',
            'Potensi Harian',
            'Jumlah Tap',
            'Total',
        ];
    }

    public function map($jukirs): array
    {
        return [
            $jukirs->kategori,
            $this->bulanName,
            $jukirs->tahun,
            $jukirs->nama_jukir,
            $jukirs->merchant_name,
            $jukirs->titik_parkir,
            $jukirs->lokasi_parkir,
            $jukirs->nama,
            $jukirs->PotensiHarian,
            $jukirs->Trx,
            $jukirs->Non_Tunai,
        ];
    }

    public function collection(): Enumerable
    {
        $kat_1 = DB::table('jukirs')
            ->selectRaw('jukirs.nama_jukir, merchant.merchant_name, lokasis.titik_parkir, lokasis.lokasi_parkir, korlaps.nama,
                         IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian ) as PotensiHarian,
                         SUM(summary_jukir_month.jml_trx) as Trx, SUM(summary_jukir_month.non_tunai) as Non_Tunai,
                         summary_jukir_month.tahun,
                         CASE
                            WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) BETWEEN 100001 AND 400000 THEN "1"
                            WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) BETWEEN 35001 AND 100000 THEN "2"
                            ELSE "3"
                        END AS kategori'
            )
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->join('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->join('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
            ->join('summary_jukir_month', 'jukirs.id', '=', 'summary_jukir_month.jukir_id')
            ->where([
                ['summary_jukir_month.tahun', '=', $this->tahun],
                ['jukirs.status', '=', 'Non-Tunai'],
            ])
            ->whereBetween('summary_jukir_month.bulan', [$this->bulanAwal, $this->bulanAkhir])
            ->whereRaw('IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) BETWEEN ? AND ?', [100001, 400000])
            ->groupBy('jukirs.id', 'summary_jukir_month.tahun')
            ->orderByDesc('Trx')
            ->limit(6)
            ->get();

        $kat_2 = DB::table('jukirs')
            ->selectRaw('jukirs.nama_jukir, merchant.merchant_name, lokasis.titik_parkir, lokasis.lokasi_parkir, korlaps.nama,
                         IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian ) as PotensiHarian,
                         SUM(summary_jukir_month.jml_trx) as Trx, SUM(summary_jukir_month.non_tunai) as Non_Tunai,
                         summary_jukir_month.tahun,
                         CASE
                            WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) BETWEEN 100001 AND 400000 THEN "1"
                            WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) BETWEEN 35001 AND 100000 THEN "2"
                            ELSE "3"
                        END AS kategori'
            )
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->join('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->join('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
            ->join('summary_jukir_month', 'jukirs.id', '=', 'summary_jukir_month.jukir_id')
            ->where([
                ['summary_jukir_month.tahun', '=', $this->tahun],
                ['jukirs.status', '=', 'Non-Tunai'],
            ])
            ->whereBetween('summary_jukir_month.bulan', [$this->bulanAwal, $this->bulanAkhir])
            ->whereRaw('IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) BETWEEN ? AND ?', [35001, 100000])
            ->groupBy('jukirs.id', 'summary_jukir_month.tahun')
            ->orderByDesc('Trx')
            ->limit(6)
            ->get();

        $kat_3 = DB::table('jukirs')
            ->selectRaw('jukirs.nama_jukir, merchant.merchant_name, lokasis.titik_parkir, lokasis.lokasi_parkir, korlaps.nama,
                         IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian ) as PotensiHarian,
                         SUM(summary_jukir_month.jml_trx) as Trx, SUM(summary_jukir_month.non_tunai) as Non_Tunai,
                         summary_jukir_month.tahun,
                         CASE
                            WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) BETWEEN 100001 AND 400000 THEN "1"
                            WHEN IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) BETWEEN 35001 AND 100000 THEN "2"
                            ELSE "3"
                        END AS kategori'
            )
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->join('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->join('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
            ->join('summary_jukir_month', 'jukirs.id', '=', 'summary_jukir_month.jukir_id')
            ->where([
                ['summary_jukir_month.tahun', '=', $this->tahun],
                ['jukirs.status', '=', 'Non-Tunai'],
            ])
            ->whereBetween('summary_jukir_month.bulan', [$this->bulanAwal, $this->bulanAkhir])
            ->whereRaw('IF(jukirs.uji_petik > 0, jukirs.uji_petik, jukirs.potensi_harian) BETWEEN ? AND ?', [10000, 35000])
            ->groupBy('jukirs.id', 'summary_jukir_month.tahun')
            ->orderByDesc('Trx')
            ->limit(6)
            ->get();

        $jukirs = $kat_1->concat($kat_2)->concat($kat_3);

        return $jukirs;
    }
}
