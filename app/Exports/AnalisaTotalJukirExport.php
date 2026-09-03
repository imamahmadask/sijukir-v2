<?php

namespace App\Exports;

use Illuminate\Support\Enumerable;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AnalisaTotalJukirExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $search;

    protected $sortField;

    protected $sortDirection;

    public function __construct($search = '', $sortField = 'nama_jukir', $sortDirection = 'asc')
    {
        $this->search = $search;
        $this->sortField = $sortField;
        $this->sortDirection = $sortDirection;
    }

    public function title(): string
    {
        return 'Total Jukir Aktif';
    }

    public function headings(): array
    {
        return [
            'No.',
            'Kode Jukir',
            'Nama Jukir',
            'Status',
            'Titik Parkir',
            'Lokasi Parkir',
            'Korlap',
            'Merchant',
            'Kecamatan',
            'Total Potensi (Rp)',
            'Total Non-Tunai (Rp)',
            'Kompensasi (Rp)',
            'Kurang Setor All (Rp)',
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $row->kode_jukir,
            $row->nama_jukir,
            $row->ket_jukir,
            $row->titik_parkir,
            $row->lokasi_parkir,
            $row->korlap,
            $row->merchant_name,
            $row->kecamatan,
            $row->total_potensi,
            $row->total_non_tunai,
            $row->kompensasi_all,
            $row->kurang_setor_all,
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
        // Subquery 1: Agregasi dari summary_jukir_month
        $sjmSub = DB::table('summary_jukir_month')
            ->select(
                'jukir_id',
                DB::raw('SUM(potensi) as total_potensi'),
                DB::raw('SUM(non_tunai) as total_non_tunai'),
                DB::raw('SUM(CASE WHEN tahun < 2025 THEN kurang_setor ELSE 0 END) as kurang_setor_before_2025'),
                DB::raw('SUM(CASE WHEN tahun >= 2025 THEN kurang_setor ELSE 0 END) as kurang_setor_from_2025')
            )
            ->groupBy('jukir_id');

        // Subquery 2: Kompensasi dari histori_jukir
        $historiSub = DB::table('histori_jukir')
            ->select(
                'jukir_id',
                DB::raw('SUM(COALESCE(kompensasi, 0)) as total_kompensasi_histori'),
                DB::raw('SUM(CASE WHEN tahun_libur < 2025 THEN COALESCE(kompensasi, 0) ELSE 0 END) as kompensasi_histori_before_2025')
            )
            ->groupBy('jukir_id');

        return DB::table('jukirs')
            ->leftJoin('lokasis', 'jukirs.lokasi_id', '=', 'lokasis.id')
            ->leftJoin('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->leftJoin('merchant', 'jukirs.merchant_id', '=', 'merchant.id')
            ->leftJoin('areas', 'areas.id', '=', 'lokasis.area_id')
            ->leftJoinSub($sjmSub, 'sjm', fn ($join) => $join->on('sjm.jukir_id', '=', 'jukirs.id'))
            ->leftJoinSub($historiSub, 'hj', fn ($join) => $join->on('hj.jukir_id', '=', 'jukirs.id'))
            ->where('jukirs.ket_jukir', '!=', 'Non Active')
            ->where('jukirs.status', 'Non-Tunai')
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($q) use ($search) {
                    $q->where('jukirs.nama_jukir', 'like', $search)
                        ->orWhere('jukirs.kode_jukir', 'like', $search)
                        ->orWhere('lokasis.titik_parkir', 'like', $search)
                        ->orWhere('lokasis.lokasi_parkir', 'like', $search)
                        ->orWhere('merchant.merchant_name', 'like', $search)
                        ->orWhere('korlaps.nama', 'like', $search);
                });
            })
            ->select(
                'jukirs.id',
                'jukirs.nama_jukir',
                'jukirs.kode_jukir',
                'jukirs.status',
                'jukirs.ket_jukir',
                'lokasis.titik_parkir',
                'lokasis.lokasi_parkir',
                DB::raw("COALESCE(korlaps.nama, '-') as korlap"),
                DB::raw("COALESCE(merchant.merchant_name, '-') as merchant_name"),
                DB::raw("COALESCE(areas.Kecamatan, '-') as kecamatan"),
                DB::raw('COALESCE(sjm.total_potensi, 0) as total_potensi'),
                DB::raw('COALESCE(sjm.total_non_tunai, 0) as total_non_tunai'),
                DB::raw('COALESCE(hj.total_kompensasi_histori, 0) as kompensasi_all'),
                DB::raw('(
                    (COALESCE(sjm.kurang_setor_before_2025, 0) + COALESCE(hj.kompensasi_histori_before_2025, 0))
                    + COALESCE(sjm.kurang_setor_from_2025, 0)
                ) as kurang_setor_all')
            )
            ->orderBy(
                $this->sortField === 'kurang_setor_all' ? 'kurang_setor_all' : 'jukirs.nama_jukir',
                $this->sortDirection
            )
            ->get();
    }
}
