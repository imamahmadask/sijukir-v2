<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Enumerable;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AnalisaRekapKategoriExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public $tahun;

    public $bulan;

    public $selectedJenis;

    public $selectedKategori;

    public function __construct($tahun, $bulan, $selectedJenis, $selectedKategori)
    {
        $this->tahun = $tahun;
        $this->bulan = $bulan;
        $this->selectedJenis = $selectedJenis;
        $this->selectedKategori = $selectedKategori;
    }

    public function title(): string
    {
        $label = $this->selectedJenis ?? 'Semua';
        if ($this->selectedKategori) {
            $label .= ' - '.$this->selectedKategori;
        }

        return substr($label, 0, 31); // Sheet title max 31 chars
    }

    public function headings(): array
    {
        return [
            'No.',
            'Jenis Lokasi',
            'Kategori',
            'Titik Parkir',
            'Lokasi Parkir',
            'Nama Jukir',
            'Ket. Jukir',
            'Korlap',
            'Merchant / QRIS',
            'Area / Kecamatan',
            'Potensi (Rp)',
            'Pendapatan (Rp)',
            'Kompensasi (Rp)',
            'Kurang Setor (Rp)',
            '% Achievement',
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        $ach = $row->potensi > 0
            ? round(($row->pendapatan + $row->kompensasi) / $row->potensi * 100, 2)
            : 0;

        return [
            $no,
            $row->jenis_lokasi,
            $row->custom_kategori,
            $row->titik_parkir,
            $row->lokasi_parkir,
            $row->nama_jukir,
            $row->ket_jukir,
            $row->korlap,
            $row->merchant_name,
            $row->area,
            $row->potensi,
            $row->pendapatan,
            $row->kompensasi,
            $row->kurang_setor,
            $ach.'%',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function collection(): Enumerable
    {
        $targetBulan = $this->bulan;
        if ($targetBulan === 'ALL') {
            $targetBulan = DB::table('summary_kategori_2')
                ->where('tahun', $this->tahun)
                ->max('bulan') ?? date('m');
        }

        $tanggalAkhirBulan = Carbon::createFromDate($this->tahun, $targetBulan, 1)
            ->endOfMonth()
            ->format('Y-m-d');

        $kategoriCase = $this->kategoriCaseSql();

        $query = DB::table('jukirs')
            ->join('lokasis', 'jukirs.lokasi_id', '=', 'lokasis.id')
            ->leftJoinSub(
                DB::table('summary_jukir_month')
                    ->select(
                        'jukir_id',
                        DB::raw('SUM(potensi) as potensi'),
                        DB::raw('SUM(total) as total'),
                        DB::raw('SUM(kurang_setor) as kurang_setor'),
                        DB::raw('SUM(kompensasi) as kompensasi')
                    )
                    ->where('tahun', $this->tahun)
                    ->when($this->bulan !== 'ALL', fn ($q) => $q->where('bulan', $this->bulan))
                    ->groupBy('jukir_id'),
                'sjm_summary',
                fn ($join) => $join->on('sjm_summary.jukir_id', '=', 'jukirs.id')
            )
            ->leftJoin('merchant', 'jukirs.merchant_id', '=', 'merchant.id')
            ->leftJoin('areas', 'lokasis.area_id', '=', 'areas.id')
            ->leftJoin('korlaps', 'lokasis.korlap_id', '=', 'korlaps.id')
            ->where('jukirs.tgl_perjanjian', '<=', $tanggalAkhirBulan)
            ->where('jukirs.ket_jukir', '<>', 'Non Active')
            ->when($this->selectedJenis, fn ($q) => $q->where('lokasis.jenis_lokasi', $this->selectedJenis))
            ->when($this->selectedKategori, fn ($q) => $this->applyKategoriFilter($q, $this->selectedKategori))
            ->select(
                'lokasis.jenis_lokasi',
                'lokasis.titik_parkir',
                'lokasis.lokasi_parkir',
                'jukirs.nama_jukir',
                'jukirs.ket_jukir',
                DB::raw("COALESCE(areas.Kecamatan, '-') as area"),
                DB::raw("COALESCE(korlaps.nama, '-') as korlap"),
                DB::raw("COALESCE(merchant.merchant_name, '-') as merchant_name"),
                DB::raw("{$kategoriCase} as custom_kategori"),
                DB::raw('COALESCE(sjm_summary.potensi, 0) as potensi'),
                DB::raw('COALESCE(sjm_summary.total, 0) as pendapatan'),
                DB::raw('COALESCE(sjm_summary.kurang_setor, 0) as kurang_setor'),
                DB::raw('COALESCE(sjm_summary.kompensasi, 0) as kompensasi')
            )
            ->orderBy('areas.Kecamatan', 'asc')
            ->orderBy('lokasis.titik_parkir', 'asc')
            ->orderBy('jukirs.nama_jukir', 'asc')
            ->get();

        return $query;
    }

    private function kategoriCaseSql(): string
    {
        return "CASE
            WHEN lokasis.jenis_lokasi = 'TKP' AND lokasis.kategori LIKE '%Pasar-TKP%' THEN 'Pasar-TKP'
            WHEN lokasis.jenis_lokasi = 'TKP' AND lokasis.kategori LIKE '%Taman-TKP%' THEN 'Taman-TKP'
            WHEN lokasis.jenis_lokasi = 'TKP' THEN 'Pelataran Toko/Bangunan'
            WHEN lokasis.jenis_lokasi = 'TJU' THEN 'TJU'
            ELSE 'Pelataran Toko/Bangunan'
        END";
    }

    private function applyKategoriFilter($query, string $kategori): void
    {
        if ($kategori === 'Pasar-TKP') {
            $query->where('lokasis.kategori', 'like', '%Pasar-TKP%');
        } elseif ($kategori === 'Taman-TKP') {
            $query->where('lokasis.kategori', 'like', '%Taman-TKP%');
        } elseif ($kategori === 'Pelataran Toko/Bangunan') {
            $query->where('lokasis.jenis_lokasi', 'TKP')
                ->where('lokasis.kategori', 'not like', '%Pasar-TKP%')
                ->where('lokasis.kategori', 'not like', '%Taman-TKP%');
        } elseif ($kategori === 'TJU') {
            $query->where('lokasis.jenis_lokasi', 'TJU');
        }
    }
}
