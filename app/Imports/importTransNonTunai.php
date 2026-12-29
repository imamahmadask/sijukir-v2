<?php

namespace App\Imports;

use App\Models\Merchant;
use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpsertColumns;
use Maatwebsite\Excel\Concerns\WithUpserts;

class importTransNonTunai implements ToModel, WithBatchInserts, WithChunkReading, WithHeadingRow, WithUpsertColumns, WithUpserts
{
    private $filename;

    private $merchants;

    /** @var array<string, array{tahun: int, bulan: int}> */
    private array $affectedPeriods = [];

    /** @var array<string, array<int|string, bool>> */
    private array $affectedMerchantIdsByPeriod = [];

    private int $processedRows = 0;

    public function __construct($filename)
    {
        $this->filename = mb_substr((string) $filename, 0, 50);
        $this->merchants = Merchant::with('area')->get()->keyBy('id');
    }

    private function getMerchant($merchantId): ?Merchant
    {
        if ($this->merchants === null) {
            $this->merchants = Merchant::with('area')->get()->keyBy('id');
        }

        return $this->merchants->get($merchantId);
    }

    public function model(array $row): Model|array|null
    {
        $merchantId = $row['merchant_id'] ?? null;
        if (empty($merchantId)) {
            return null;
        }

        $merchant = $this->getMerchant($merchantId);

        if (! $merchant) {
            Log::warning("importTransNonTunai: Merchant ID [{$merchantId}] tidak ditemukan di database. Baris dilewati.", [
                'filename' => $this->filename,
                'row' => $row,
            ]);

            return null;
        }

        $area_id = $merchant->area?->id ?? $merchant->area_id;
        $area = $merchant->area?->Kecamatan ?? '';

        $dt = $row['tanggal_transaksi'] ?? null;
        if (! $dt) {
            return null;
        }

        try {
            $parsed = Carbon::parse($dt);
            $bulan = $parsed->format('m');
            $tahun = $parsed->format('Y');
            $bulanInt = (int) $parsed->format('n');
            $tahunInt = (int) $parsed->format('Y');
        } catch (\Throwable) {
            return null;
        }

        $periodKey = "{$tahunInt}-{$bulanInt}";
        $this->affectedPeriods[$periodKey] = [
            'tahun' => $tahunInt,
            'bulan' => $bulanInt,
        ];
        $this->affectedMerchantIdsByPeriod[$periodKey][$merchantId] = true;
        $this->processedRows++;

        return new TransNonTunai([
            'tgl_transaksi' => $dt,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'merchant_id' => $merchantId,
            'merchant_name' => $row['merchant'] ?? $merchant->merchant_name,
            'issuer_name' => $row['issuer_name'] ?? null,
            'total_nilai' => $row['nilai_settled'] ?? 0,
            'status' => $row['status'] ?? null,
            'syslog' => $row['tmoney_syslog'] ?? null,
            'area_id' => $area_id,
            'kecamatan' => $area,
            'filename' => $this->filename,
            'info' => $row['info'] ?? null,
            'settlement' => $row['settlement'] ?? null,
        ]);
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function uniqueBy(): string|array
    {
        return 'syslog';
    }

    public function upsertColumns(): array
    {
        return ['total_nilai', 'issuer_name'];
    }

    /**
     * @return array<int, array{tahun: int, bulan: int}>
     */
    public function getAffectedPeriods(): array
    {
        return array_values($this->affectedPeriods);
    }

    /**
     * @return array<int, int|string>
     */
    public function getAffectedMerchantIds(int $tahun, int $bulan): array
    {
        return array_keys($this->affectedMerchantIdsByPeriod["{$tahun}-{$bulan}"] ?? []);
    }

    public function getProcessedRowsCount(): int
    {
        return $this->processedRows;
    }
}
