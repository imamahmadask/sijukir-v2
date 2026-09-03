<?php

namespace App\Exports;

use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class NonTunaiExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public $start;

    public $finish;

    public $search;

    public $filter;

    public function __construct($start, $finish, $search, $filter)
    {
        $this->start = Carbon::createFromFormat('Y-m-d', $start)->startOfDay();
        $this->finish = Carbon::createFromFormat('Y-m-d', $finish)->endOfDay();

        $this->search = $search;
        $this->filter = $filter;
    }

    public function headings(): array
    {
        return [
            'Nama Merchant',
            'Jumlah Transaksi',
            'Nilai Transaksi',
            'Vendor',
        ];
    }

    public function map($nontunai): array
    {
        return [
            $nontunai->merchant_name,
            $nontunai->jumlah,
            $nontunai->total,
            $nontunai->info,
        ];
    }

    public function collection(): Enumerable
    {
        $non_tunai = TransNonTunai::selectRaw('merchant_name, merchant_id, count(*) as jumlah, sum(total_nilai) as total, info')
            ->whereBetween('tgl_transaksi', [$this->start, $this->finish])
            ->where(function ($query) {
                $query->where('merchant_name', 'like', '%'.$this->search.'%');
                // ->orWhere('merchant_id', 'like', '%'.$this->search.'%');
            })
            ->where('info', 'like', '%'.$this->filter.'%')
            ->where('status', 'SUCCEED')
            ->orderBy('info', 'Desc')
            ->orderBy('merchant_name', 'Asc')
            ->groupBy('merchant_name', 'merchant_id', 'info')
            ->get();

        return $non_tunai;
    }
}
