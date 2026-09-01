<?php

namespace App\Livewire\Rekap;

use App\Exports\RekapTitikExport;
use App\Models\Lokasi;
use Livewire\Attributes\Title;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Rekap Data Titik Parkir')]
class TitikParkir extends Component
{
    public $rekap;

    public $bulan;

    public $tahun;

    public function updated($propertyName)
    {
        // triggers live re-render
    }

    public function render()
    {
        $selectedYear = ! empty($this->tahun) ? (int) $this->tahun : (int) date('Y');

        $lokasiData = Lokasi::selectRaw('YEAR(tgl_registrasi) as tahun, MONTH(tgl_registrasi) as bulan, COUNT(id) as jumlah_titik')
            ->groupByRaw('YEAR(tgl_registrasi), MONTH(tgl_registrasi)')
            ->whereRaw('YEAR(tgl_registrasi) = ?', [$selectedYear])
            ->get();

        $detailTitik = Lokasi::with(['area', 'korlap', 'jukir.merchant'])
            ->whereRaw('YEAR(tgl_registrasi) = ?', [$selectedYear])
            ->when($this->bulan, function ($query) {
                return $query->whereRaw('MONTH(tgl_registrasi) = ?', [(int) $this->bulan]);
            })
            ->orderBy('tgl_registrasi')
            ->get();

        return view('livewire.rekap.titik-parkir', compact('lokasiData', 'detailTitik'));
    }

    public function countTitik($tahun)
    {
        $lokasiData = Lokasi::whereRaw('YEAR(tgl_registrasi) = ?', [$tahun])->count();

        return $lokasiData;
    }

    public function mount()
    {
        $this->tahun = date('Y');
    }

    public function exportTitik()
    {
        return Excel::download(new RekapTitikExport($this->bulan, $this->tahun), 'rekap_titik.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }
}
