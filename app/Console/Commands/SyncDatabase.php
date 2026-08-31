<?php

namespace App\Console\Commands;

use App\Http\Livewire\Analisa\AnalisaDataHistoris;
use App\Jobs\UpdateSummaryArea;
use App\Jobs\UpdateSummaryKategori;
use Illuminate\Console\Command;

class SyncDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sijukir:sync-database';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sinkronisasi ulang semua data target, jukir/titik tahunan, dan kategori untuk data historis';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai sinkronisasi data historis...');

        // 1. Sinkronisasi target & summary_jukir_titik_tahun
        $this->info('1. Sinkronisasi tabel target & summary_jukir_titik_tahun...');
        $historis = new AnalisaDataHistoris;
        $historis->syncData(true); // force sync all years
        $this->info('Tabel target & summary_jukir_titik_tahun berhasil disinkronkan!');

        // 2. Sinkronisasi summary_kategori & summary_kategori_2
        $this->info('2. Sinkronisasi summary_kategori & summary_kategori_2...');
        $years = [2022, 2023, 2024, 2025, 2026];
        foreach ($years as $year) {
            for ($month = 1; $month <= 12; $month++) {
                $this->info("Memproses kategori & area: Bulan $month Tahun $year");
                $job = new UpdateSummaryKategori($month, $year);
                $job->handle();

                $areaJob = new UpdateSummaryArea($year, $month);
                $areaJob->handle();
            }
        }
        $this->info('Kategori berhasil disinkronkan!');
        $this->info('Proses sinkronisasi selesai dengan sukses!');
    }
}
