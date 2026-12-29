<?php

namespace App\Console\Commands;

use App\Models\Jukir;
use App\Models\SummaryJukirMonth;
use App\Services\PotensiService;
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

        $monthNow = Carbon::createFromDate($tahun, $bulan, 1)->format('Y-m');
        if ($monthNow < Carbon::now()->format('Y-m')) {
            $this->warn("Periode {$bulan}/{$tahun} adalah bulan historis. summary:init-month dilewati agar tidak mengubah potensi historis.");

            return self::SUCCESS;
        }

        $this->info("Menginisialisasi baseline SummaryJukirMonth untuk periode {$bulan}/{$tahun}...");

        $targetDate = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth()->toDateString();

        // Sinkronkan terlebih dahulu jukir yang sudah Non Active pada bulan ini namun record summary_jukir_month-nya masih 'Active'
        $nonActiveJukirIds = Jukir::where('ket_jukir', 'Non Active')
            ->whereNotNull('tgl_nonactive')
            ->where('tgl_nonactive', '<=', $targetDate)
            ->pluck('id')
            ->toArray();

        if (! empty($nonActiveJukirIds)) {
            SummaryJukirMonth::where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->whereIn('jukir_id', $nonActiveJukirIds)
                ->where('ket_jukir', '!=', 'Non Active')
                ->update([
                    'potensi' => 0,
                    'kurang_setor' => 0,
                    'ket_jukir' => 'Non Active',
                ]);
        }

        // Ambil semua jukir aktif khusus vendor BNTBS (QREN sudah tidak digunakan)
        $activeJukirs = Jukir::withWhereHas('merchant', function ($query) {
            $query->where('vendor', 'BNTBS');
        })
            ->where('ket_jukir', '!=', 'Non Active')
            ->where(function ($q) use ($targetDate) {
                $q->whereNull('tgl_terbit_qr')
                    ->orWhere('tgl_terbit_qr', '<=', $targetDate);
            })
            ->get(['id', 'potensi_harian', 'potensi_bulanan', 'uji_petik', 'potensi_bulanan_upl', 'tgl_pkh_upl', 'hari_kerja_bulan', 'hari_libur', 'ket_jukir']);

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

            $potensi = PotensiService::resolveMonthlyPotensi($jukir, $tahun, $bulan);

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
