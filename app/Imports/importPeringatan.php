<?php

namespace App\Imports;

use App\Models\Jukir;
use App\Models\SuratPeringatan;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class importPeringatan implements ToModel, WithBatchInserts, WithChunkReading, WithHeadingRow, WithUpserts
{
    public function model(array $row): Model|array|null
    {
        $jukir_id = Jukir::where('merchant_id', $row['merchant_id'] ?? null)
            ->orWhere('merchant_id', $row['merchant_id_old'] ?? null)
            ->value('id');

        if (! $jukir_id) {
            return null;
        }

        $kode = $jukir_id.'.'.($row['kode'] ?? '');

        return new SuratPeringatan([
            'jukir_id' => $jukir_id,
            'kode' => $kode,
            'tipe' => $row['tipe'] ?? null,
            'no_sp' => $row['nomor_sp'] ?? null,
            'tanggal_sp' => $row['tanggal_sp'] ?? null,
            'periode' => $row['periode'] ?? null,
            'kurang_setor' => $row['kurang_setor'] ?? 0,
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

    public function uniqueBy(): string|array
    {
        return 'kode';
    }
}
