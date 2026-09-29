<?php

namespace App\Exports;

use App\Support\PdpMasker;
use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class JukirExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public $search;

    public $filter;

    public $active;

    public function __construct($search, $filter, $active)
    {
        $this->search = $search;
        $this->filter = $filter;
        $this->active = $active;
    }

    public function headings(): array
    {
        return [
            'Merchant Name',
            'Kode Jukir',
            'Nama Jukir',
            'No. HP',
            'Titik Parkir',
            'Lokasi Parkir',
            'Jenis Lokasi',
            'Kategori Lokasi',
            'lokasi_aktif',
            'Kecamatan',
            'Korlap',
            'Status',
            'Keterangan',
            'Vendor',
            'Hari Kerja/Minggu',
            'Hari Kerja/Bulan',
            'Waktu Kerja',
            'Tgl Perjanjian',
            'Tgl Nonactive',
            'Tgl Awal Tap',
            'Potensi Harian',
            'Potensi Bulanan',
            'Potensi UPL',
            'Potensi Bulanan UPL',
        ];
    }

    public function map($jukir): array
    {
        $isPrivileged = in_array(auth()->user()?->role, ['admin', 'user'], true);

        return [
            $jukir->merchant_name,
            $jukir->kode_jukir,
            $jukir->nama_jukir,
            $isPrivileged ? $jukir->telepon : PdpMasker::maskPhone($jukir->telepon),
            $jukir->titik_parkir,
            $jukir->lokasi_parkir,
            $jukir->jenis_lokasi,
            $jukir->kategori,
            $jukir->is_active,
            $jukir->Kecamatan,
            $jukir->nama,
            $jukir->status,
            $jukir->ket_jukir,
            $jukir->vendor,
            $jukir->jml_hari_kerja,
            $jukir->hari_kerja_bulan,
            $jukir->waktu_kerja,
            $jukir->tgl_perjanjian,
            $jukir->tgl_nonactive,
            $jukir->tgl_terbit_qr,
            $jukir->potensi_harian,
            $jukir->potensi_bulanan,
            $jukir->uji_petik,
            $jukir->potensi_bulanan_upl,
        ];
    }

    /**
     * @return Collection
     */
    public function collection(): Enumerable
    {
        $jukirs = DB::table('jukirs')
            ->select('jukirs.id',
                'jukirs.nama_jukir',
                'jukirs.kode_jukir',
                'jukirs.telepon',
                'jukirs.status',
                'jukirs.kode_jukir',
                'jukirs.ket_jukir',
                'jukirs.potensi_harian',
                'jukirs.potensi_bulanan',
                'jukirs.uji_petik',
                'jukirs.potensi_bulanan_upl',
                'jukirs.jml_hari_kerja',
                'jukirs.hari_kerja_bulan',
                'jukirs.waktu_kerja',
                'jukirs.tgl_perjanjian',
                'jukirs.tgl_nonactive',
                'jukirs.tgl_terbit_qr',
                'lokasis.titik_parkir',
                'lokasis.lokasi_parkir',
                'lokasis.jenis_lokasi',
                'lokasis.kategori',
                'lokasis.is_active',
                'areas.Kecamatan',
                'korlaps.nama',
                'merchant.merchant_name',
                'merchant.vendor')
            ->leftjoin('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->leftjoin('areas', 'areas.id', '=', 'lokasis.area_id')
            ->leftjoin('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->leftJoin('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
            ->where(function ($query) {
                $query->orWhere('jukirs.nama_jukir', 'like', '%'.$this->search.'%')
                    ->orWhere('jukirs.kode_jukir', 'like', '%'.$this->search.'%')
                    ->orWhere('merchant.merchant_name', 'like', '%'.$this->search.'%')
                    ->orWhere('lokasis.titik_parkir', 'like', '%'.$this->search.'%');
            })
            ->where(function ($query) {
                $query->orWhere('jukirs.status', 'like', $this->filter.'%');
                $query->orWhere('merchant.vendor', 'like', $this->filter.'%');
                // $query->orWhere('jukirs.ket_jukir', 'like', $this->active.'%');
            })
            ->where(function ($query) {
                $query->orWhere('jukirs.ket_jukir', 'like', $this->active.'%');
            })
            ->orderBy('merchant.vendor', 'desc')
            ->orderBy('jukirs.kode_jukir', 'asc')
            ->get();

        return $jukirs;
    }
}
