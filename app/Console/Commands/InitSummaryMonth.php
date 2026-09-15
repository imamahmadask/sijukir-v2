<?php

namespace App\Console\Commands;

use App\Models\Jukir;
use App\Models\SummaryJukirMonth;
use Carbon\Carbon;
use Illuminate\Console\Command;

class InitSummaryMonth extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'summary:init-month {bulan?} {tahun?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Inisialisasi baseline SummaryJukirMonth untuk seluruh jukir aktif pada periode awal bulan.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $bulan = (int) ($this->argument('bulan') ?: Carbon::now()->format('m'));
        $tahun = (int) ($this->argument('tahun') ?: Carbon::now()->format('Y'));

        $this->info("Menginisialisasi baseline SummaryJukirMonth untuk periode {$bulan}/{$tahun}...");

        $targetDate = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth()->toDateString();

        $activeJukirs = Jukir::where('ket_jukir', 'Active')
            ->where(function ($q) use ($targetDate) {
                $q->whereNull('tgl_terbit_qr')
                    ->orWhere('tgl_terbit_qr', '<=', $targetDate);
            })
            ->get(['id', 'potensi_bulanan', 'potensi_bulanan_upl', 'ket_jukir']);

        if ($activeJukirs->isEmpty()) {
            $this->warn('Tidak ada jukir aktif yang ditemukan.');

            return self::SUCCESS;
        }

        // Cari jukir yang sudah memiliki record pada bulan & tahun ini
        $existingJukirIds = SummaryJukirMonth::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->pluck('jukir_id')
            ->flip();

        $records = [];
        $now = now();
        $count = 0;

        foreach ($activeJukirs as $jukir) {
            if (isset($existingJukirIds[$jukir->id])) {
                continue;
            }

            $potensi = ($jukir->potensi_bulanan_upl > 0)
                ? $jukir->potensi_bulanan_upl
                : ($jukir->potensi_bulanan ?? 0);

            $records[] = [
                'jukir_id' => $jukir->id,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'potensi' => $potensi,
                'jml_trx' => 0,
                'tunai' => 0,
                'non_tunai' => 0,
                'total' => 0,
                'kompensasi' => 0,
                'kurang_setor' => -$potensi,
                'ket_jukir' => $jukir->ket_jukir ?? 'Active',
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $count++;
        }

        if (! empty($records)) {
            foreach (array_chunk($records, 500) as $chunk) {
                SummaryJukirMonth::insert($chunk);
            }
        }

        $this->info("Berhasil menginisialisasi {$count} baseline record jukir aktif untuk periode {$bulan}/{$tahun}.");

        return self::SUCCESS;
    }
}
