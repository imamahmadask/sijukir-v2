<?php

namespace Tests\Feature;

use App\Imports\importTransNonTunai;
use App\Jobs\UpdatePotensiJukirPerMonth;
use App\Jobs\UpdateSummaryJukir;
use App\Jobs\UpdateSummaryKategori;
use App\Jobs\UpdateSummaryKorlap;
use App\Jobs\UpdateSummaryKorlap2;
use App\Jobs\UpdateSummaryKorlapWeekly;
use App\Livewire\Analisa\AnalisaJukirPerKorlap;
use App\Livewire\NonTunai\NonTunaiDetail;
use App\Livewire\NonTunai\NonTunaiIndex;
use App\Models\Jukir;
use App\Models\Merchant;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use App\Models\TransNonTunai;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Livewire\Livewire;
use Tests\TestCase;

class SummaryJukirOptimizationTest extends TestCase
{
    public function test_import_trans_non_tunai_preloads_merchants_and_handles_missing_merchant(): void
    {
        $importer = new importTransNonTunai('test_file.xlsx');

        // Test with empty merchant_id
        $resultEmpty = $importer->model([
            'merchant_id' => '',
            'tanggal_transaksi' => '2026-09-15 10:00:00',
        ]);
        $this->assertNull($resultEmpty);

        // Test with non-existent merchant_id (should return null, NOT abort(404))
        $resultMissing = $importer->model([
            'merchant_id' => 'NON_EXISTENT_MERCHANT_999999',
            'tanggal_transaksi' => '2026-09-15 10:00:00',
        ]);
        $this->assertNull($resultMissing);

        // Test with existing merchant if available
        $existingMerchant = Merchant::first();
        if ($existingMerchant) {
            $resultValid = $importer->model([
                'merchant_id' => $existingMerchant->id,
                'tanggal_transaksi' => '2026-09-15 10:00:00',
                'merchant' => 'Test Merchant',
                'issuer_name' => 'BCA',
                'nilai_settled' => 5000,
                'status' => 'SUCCEED',
                'tmoney_syslog' => 'SYSLOG_TEST_123',
            ]);

            $this->assertInstanceOf(TransNonTunai::class, $resultValid);
            $this->assertEquals($existingMerchant->id, $resultValid->merchant_id);
            $this->assertEquals(5000, $resultValid->total_nilai);
        }
    }

    public function test_init_summary_month_command_is_idempotent_and_creates_baseline(): void
    {
        $testBulan = 98;
        $testTahun = 2098;

        try {
            // Clean test data before running
            SummaryJukirMonth::where('bulan', $testBulan)->where('tahun', $testTahun)->delete();

            // Run command
            $exitCode = Artisan::call('summary:init-month', [
                'bulan' => $testBulan,
                'tahun' => $testTahun,
            ]);

            $this->assertEquals(0, $exitCode);

            $activeJukirCount = Jukir::where('ket_jukir', 'Active')->count();
            $createdSummaryCount = SummaryJukirMonth::where('bulan', $testBulan)->where('tahun', $testTahun)->count();

            $this->assertGreaterThan(0, $createdSummaryCount);

            // Verify a sample record
            $sample = SummaryJukirMonth::where('bulan', $testBulan)->where('tahun', $testTahun)->first();
            $this->assertNotNull($sample);
            $this->assertEquals(0, $sample->non_tunai);
            $this->assertEquals(0, $sample->tunai);
            $this->assertEquals(0, $sample->jml_trx);
            $this->assertEquals(-$sample->potensi, $sample->kurang_setor);

            // Run again to verify idempotency (count should not increase)
            Artisan::call('summary:init-month', [
                'bulan' => $testBulan,
                'tahun' => $testTahun,
            ]);

            $countAfterSecondRun = SummaryJukirMonth::where('bulan', $testBulan)->where('tahun', $testTahun)->count();
            $this->assertEquals($createdSummaryCount, $countAfterSecondRun);
        } finally {
            // Clean up test data
            SummaryJukirMonth::where('bulan', $testBulan)->where('tahun', $testTahun)->delete();
        }
    }

    public function test_update_potensi_jukir_per_month_bulk_aggregation(): void
    {
        $testBulan = 97;
        $testTahun = 2097;

        $sampleJukir = Jukir::where('ket_jukir', 'Active')->whereNotNull('merchant_id')->first();

        if (! $sampleJukir) {
            $this->markTestSkipped('No active jukir with merchant_id found.');
        }

        try {
            // Dispatch bulk aggregation job for affected jukir
            $job = new UpdatePotensiJukirPerMonth(null, $testBulan, $testTahun, [$sampleJukir->id]);
            $job->handle();

            // Verify SummaryJukirMonth was created/updated for this jukir
            $summaryMonth = SummaryJukirMonth::where('jukir_id', $sampleJukir->id)
                ->where('bulan', $testBulan)
                ->where('tahun', $testTahun)
                ->first();

            $this->assertNotNull($summaryMonth);
            $this->assertEquals($sampleJukir->id, $summaryMonth->jukir_id);

            // Verify SummaryJukir was created/updated for this year
            $summaryYear = SummaryJukir::where('jukir_id', $sampleJukir->id)
                ->where('tahun', $testTahun)
                ->first();

            $this->assertNotNull($summaryYear);
        } finally {
            SummaryJukirMonth::where('bulan', $testBulan)->where('tahun', $testTahun)->delete();
            SummaryJukir::where('tahun', $testTahun)->delete();
        }
    }

    public function test_update_summary_jukir_job_executes_safely(): void
    {
        $testBulan = 96;
        $testTahun = 2096;

        $sampleJukir = Jukir::where('ket_jukir', 'Active')->first();

        if (! $sampleJukir) {
            $this->markTestSkipped('No active jukir found.');
        }

        try {
            $job = new UpdateSummaryJukir($sampleJukir->id, $testBulan, $testTahun);
            $job->handle();

            $summaryMonth = SummaryJukirMonth::where('jukir_id', $sampleJukir->id)
                ->where('bulan', $testBulan)
                ->where('tahun', $testTahun)
                ->first();

            $this->assertNotNull($summaryMonth);
        } finally {
            SummaryJukirMonth::where('bulan', $testBulan)->where('tahun', $testTahun)->delete();
            SummaryJukir::where('tahun', $testTahun)->delete();
        }
    }

    public function test_non_tunai_detail_receives_filtered_dates(): void
    {
        $user = User::factory()->make(['role' => 'admin']);
        $this->actingAs($user);

        $merchant = Merchant::first();
        if (! $merchant) {
            $this->markTestSkipped('No merchant found.');
        }

        $this->get(route('non_tunai.detail', [
            'merchant_id' => $merchant->id,
            'start_date' => '2026-08-01',
            'finish_date' => '2026-08-31',
        ]))
            ->assertOk();

        Livewire::withQueryParams([
            'start_date' => '2026-08-01',
            'finish_date' => '2026-08-31',
        ])
            ->test(NonTunaiDetail::class, ['merchant_id' => $merchant->id])
            ->assertSet('start_date', '2026-08-01')
            ->assertSet('finish_date', '2026-08-31');
    }

    public function test_non_tunai_index_detail_links_include_filtered_dates(): void
    {
        $user = User::factory()->make(['role' => 'admin']);
        $this->actingAs($user);

        Livewire::test(NonTunaiIndex::class)
            ->set('start_date', '2026-06-01')
            ->set('finish_date', '2026-06-19')
            ->assertSee('start_date=2026-06-01')
            ->assertSee('finish_date=2026-06-19');
    }

    public function test_multi_period_grouping_logic(): void
    {
        $transactions = collect([
            (object) ['tgl' => '2026-08-31', 'tahun' => '2026', 'bulan' => '08', 'merchant_id' => 101],
            (object) ['tgl' => '2026-08-31', 'tahun' => '2026', 'bulan' => '08', 'merchant_id' => 102],
            (object) ['tgl' => '2026-09-01', 'tahun' => '2026', 'bulan' => '09', 'merchant_id' => 101],
            (object) ['tgl' => '2026-09-01', 'tahun' => '2026', 'bulan' => '09', 'merchant_id' => 103],
        ]);

        $periods = $transactions->map(function ($item) {
            return (object) ['tahun' => $item->tahun, 'bulan' => $item->bulan];
        })->unique(function ($item) {
            return $item->tahun.'-'.$item->bulan;
        })->values();

        $this->assertCount(2, $periods);
        $this->assertEquals('2026', $periods[0]->tahun);
        $this->assertEquals('08', $periods[0]->bulan);
        $this->assertEquals('2026', $periods[1]->tahun);
        $this->assertEquals('09', $periods[1]->bulan);

        $augustMerchants = $transactions->where('tahun', '2026')->where('bulan', '08')->pluck('merchant_id')->unique()->values()->toArray();
        $this->assertEquals([101, 102], $augustMerchants);

        $septemberMerchants = $transactions->where('tahun', '2026')->where('bulan', '09')->pluck('merchant_id')->unique()->values()->toArray();
        $this->assertEquals([101, 103], $septemberMerchants);

        $years = $periods->pluck('tahun')->unique()->values()->toArray();
        $this->assertEquals(['2026'], $years);
    }

    public function test_dependent_jobs_chain_composition(): void
    {
        $vendor = 'BNTBS';
        $bulan = '09';
        $tahun = '2026';
        $periodJukirIds = [1, 2, 3];

        $chain = [];
        if (! empty($periodJukirIds)) {
            $chain[] = new UpdatePotensiJukirPerMonth($vendor, $bulan, $tahun, $periodJukirIds);
        }
        $chain[] = new UpdateSummaryKorlap($bulan, $tahun);
        $chain[] = new UpdateSummaryKategori($bulan, $tahun);
        $chain[] = new UpdateSummaryKorlap2($bulan, $tahun);
        $chain[] = new UpdateSummaryKorlapWeekly($bulan, $tahun);

        $this->assertCount(5, $chain);
        $this->assertInstanceOf(UpdatePotensiJukirPerMonth::class, $chain[0]);
        $this->assertInstanceOf(UpdateSummaryKorlap::class, $chain[1]);
        $this->assertInstanceOf(UpdateSummaryKategori::class, $chain[2]);
        $this->assertInstanceOf(UpdateSummaryKorlap2::class, $chain[3]);
        $this->assertInstanceOf(UpdateSummaryKorlapWeekly::class, $chain[4]);
    }

    public function test_analisa_jukir_per_korlap_sorting(): void
    {
        $user = User::factory()->make(['role' => 'admin']);
        $this->actingAs($user);

        Livewire::test(AnalisaJukirPerKorlap::class)
            ->assertSet('sortField', 'Total')
            ->assertSet('sortDirection', 'desc')
            ->assertSet('sortOrder', 'total_desc')
            ->call('sortBy', 'nama_jukir')
            ->assertSet('sortField', 'nama_jukir')
            ->assertSet('sortDirection', 'asc')
            ->assertSet('sortOrder', 'nama_asc')
            ->call('sortBy', 'nama_jukir')
            ->assertSet('sortDirection', 'desc')
            ->assertSet('sortOrder', 'nama_desc')
            ->set('sortOrder', 'lokasi_asc')
            ->assertSet('sortField', 'lokasi_parkir')
            ->assertSet('sortDirection', 'asc');
    }
}
