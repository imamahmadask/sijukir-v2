<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AnomaliExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(protected Collection $anomalies) {}

    public function headings(): array
    {
        return [
            'Kode Jukir',
            'Nama Jukir',
            'Merchant QRIS',
            'Titik Parkir',
            'Lokasi Parkir',
            'Kecamatan',
            'Korlap',
            'Kategori Anomali',
            'Tingkat Risiko',
            'Total 7 Hari (Rp)',
            'Trx 7 Hari',
            'Rata-rata 4 Minggu (Rp)',
            'Perubahan (%)',
            'Transaksi Terakhir',
            'Keterangan',
        ];
    }

    public function map($row): array
    {
        $ruleLabel = match ($row['rule'] ?? '') {
            'stop_paying' => 'Berhenti Setor (7 Hari)',
            'chronic' => 'Anomali Kronis (>35 Hari)',
            'drop_50' => 'Penurunan Setoran >= 50%',
            default => $row['rule'] ?? '-',
        };

        return [
            $row['kode_jukir'] ?? '-',
            $row['nama_jukir'] ?? '-',
            $row['merchant_name'] ?? '-',
            $row['titik_parkir'] ?? '-',
            $row['lokasi_parkir'] ?? '-',
            $row['kecamatan'] ?? '-',
            $row['korlap_nama'] ?? '-',
            $ruleLabel,
            strtoupper($row['severity'] ?? 'WARNING'),
            $row['w_total'] ?? 0,
            $row['w_count'] ?? 0,
            $row['b_weekly_avg'] ?? 0,
            ($row['pct_change'] ?? 0).'%',
            $row['last_trx'] ?? '-',
            $row['description'] ?? '-',
        ];
    }

    public function collection(): Collection
    {
        return $this->anomalies;
    }
}
