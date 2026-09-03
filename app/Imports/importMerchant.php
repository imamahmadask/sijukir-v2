<?php

namespace App\Imports;

use App\Models\Area;
use App\Models\Merchant;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class importMerchant implements ToModel, WithBatchInserts, WithChunkReading, WithHeadingRow, WithUpserts
{
    public function model(array $row): Model|array|null
    {
        $area_id = Area::where('Kecamatan', $row['kecamatan'] ?? null)->value('id');

        $data = Merchant::find($row['id'] ?? null);
        if (empty($data)) {
            return new Merchant([
                'id' => $row['id'],
                'merchant_name' => $row['merchant'],
                'vendor' => $row['vendor'],
                'nmid' => $row['nmid'],
                'no_rekening' => $row['no_rekening'],
                'tgl_terdaftar' => $row['tgl_terdaftar'],
                'qris' => $row['qris'],
                'area_id' => $area_id,
            ]);
        }

        return null;
    }

    public function batchSize(): int
    {
        return 100;
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function uniqueBy(): string|array
    {
        return 'id';
    }
}
