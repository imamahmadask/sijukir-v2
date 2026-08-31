<?php

namespace App\Imports;

use App\Models\Jukir;
use App\Models\SuratPeringatan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class importPeringatan implements ToModel, WithBatchInserts, WithChunkReading, WithHeadingRow, WithUpserts
{
    public function model(array $row)
    {
        $jukir_id = Jukir::where('merchant_id', $row['merchant_id'])
            ->orWhere('merchant_id', $row['merchant_id_old'])
            ->value('id');

        $kode = $jukir_id.'.'.$row['kode'];

        return new SuratPeringatan([
            'jukir_id' => $jukir_id,
            'kode' => $kode,
            'tipe' => $row['tipe'],
            'no_sp' => $row['nomor_sp'],
            'tanggal_sp' => $row['tanggal_sp'],
            'periode' => $row['periode'],
            'kurang_setor' => $row['kurang_setor'],
        ]);
    }

    public function batchSize(): int
    {
        return 50;
    }

    public function chunkSize(): int
    {
        return 50;
    }

    public function uniqueBy()
    {
        return 'kode';
    }
}
