<?php

namespace Tests\Feature;

use App\Livewire\Dashboard\DataCenter;
use App\Models\SummaryMonth;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardDataCenterTest extends TestCase
{
    use DatabaseTransactions;

    public function test_data_by_bulan_calculates_mom_growth_including_prev_year_december_and_month_gaps(): void
    {
        SummaryMonth::create([
            'bulan' => 12,
            'tahun' => 2098,
            'tunai' => 0,
            'jml_trx' => 10,
            'non_tunai' => 1000,
            'berlangganan' => 0,
            'total' => 1000,
            'max_createdAt' => '2098-12-31',
        ]);

        SummaryMonth::create([
            'bulan' => 1,
            'tahun' => 2099,
            'tunai' => 0,
            'jml_trx' => 12,
            'non_tunai' => 1200,
            'berlangganan' => 0,
            'total' => 1200,
            'max_createdAt' => '2099-01-31',
        ]);

        SummaryMonth::create([
            'bulan' => 2,
            'tahun' => 2099,
            'tunai' => 0,
            'jml_trx' => 9,
            'non_tunai' => 900,
            'berlangganan' => 0,
            'total' => 900,
            'max_createdAt' => '2099-02-28',
        ]);

        SummaryMonth::create([
            'bulan' => 4,
            'tahun' => 2099,
            'tunai' => 0,
            'jml_trx' => 15,
            'non_tunai' => 1500,
            'berlangganan' => 0,
            'total' => 1500,
            'max_createdAt' => '2099-04-30',
        ]);

        $component = Livewire::test(DataCenter::class, ['tahun' => 2099, 'bulan' => 4])
            ->assertStatus(200)
            ->assertSee('MoM %')
            ->assertSee('↑ +20.00%')
            ->assertSee('↓ -25.00%')
            ->assertSee('Des 2098');

        $bulanGrowth = $component->viewData('bulanGrowth');

        $this->assertEqualsWithDelta(20.0, $bulanGrowth[1]['pct'], 0.0001);
        $this->assertSame('Des 2098', $bulanGrowth[1]['prev_label']);
        $this->assertEqualsWithDelta(-25.0, $bulanGrowth[2]['pct'], 0.0001);
        $this->assertSame('Jan 2099', $bulanGrowth[2]['prev_label']);
        $this->assertNull($bulanGrowth[4]['pct']);
    }

    public function test_data_by_triwulan_calculates_qoq_growth_including_prev_year_q4_and_empty_quarters(): void
    {
        SummaryMonth::create([
            'bulan' => 10,
            'tahun' => 2098,
            'tunai' => 0,
            'jml_trx' => 4,
            'non_tunai' => 400,
            'berlangganan' => 0,
            'total' => 400,
            'max_createdAt' => '2098-10-31',
        ]);

        SummaryMonth::create([
            'bulan' => 12,
            'tahun' => 2098,
            'tunai' => 0,
            'jml_trx' => 6,
            'non_tunai' => 600,
            'berlangganan' => 0,
            'total' => 600,
            'max_createdAt' => '2098-12-31',
        ]);

        SummaryMonth::create([
            'bulan' => 1,
            'tahun' => 2099,
            'tunai' => 0,
            'jml_trx' => 12,
            'non_tunai' => 1200,
            'berlangganan' => 0,
            'total' => 1200,
            'max_createdAt' => '2099-01-31',
        ]);

        SummaryMonth::create([
            'bulan' => 4,
            'tahun' => 2099,
            'tunai' => 0,
            'jml_trx' => 9,
            'non_tunai' => 900,
            'berlangganan' => 0,
            'total' => 900,
            'max_createdAt' => '2099-04-30',
        ]);

        SummaryMonth::create([
            'bulan' => 10,
            'tahun' => 2099,
            'tunai' => 0,
            'jml_trx' => 15,
            'non_tunai' => 1500,
            'berlangganan' => 0,
            'total' => 1500,
            'max_createdAt' => '2099-10-31',
        ]);

        $component = Livewire::test(DataCenter::class, ['tahun' => 2099, 'bulan' => 10])
            ->assertSeeInOrder(['Data by Triwulan', 'Total', 'Ach %', 'QoQ %'])
            ->assertSee('TW IV 2098')
            ->assertSee('↑ +20.00%')
            ->assertSee('↓ -25.00%')
            ->assertDontSee('↓ -100.00%');

        $triwulanGrowth = $component->viewData('triwulanGrowth');

        $this->assertEqualsWithDelta(20.0, $triwulanGrowth[0]['pct'], 0.0001);
        $this->assertSame('TW IV 2098', $triwulanGrowth[0]['prev_label']);
        $this->assertEqualsWithDelta(-25.0, $triwulanGrowth[1]['pct'], 0.0001);
        $this->assertSame('TW I 2099', $triwulanGrowth[1]['prev_label']);
        $this->assertNull($triwulanGrowth[2]['pct']);
        $this->assertNull($triwulanGrowth[3]['pct']);
    }

    public function test_data_kategori_per_bulan_calculates_mom_growth_including_prev_year_december_subcategories_and_gaps(): void
    {
        DB::table('summary_kategori')->insert([
            [
                'bulan' => 12,
                'tahun' => 2098,
                'kategori' => 'TJU',
                'sub_kategori' => 'TJU',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 10,
                'non_tunai' => 1000,
                'total' => 1000,
            ],
            [
                'bulan' => 12,
                'tahun' => 2098,
                'kategori' => 'TKP',
                'sub_kategori' => 'Pasar-TKP',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 4,
                'non_tunai' => 400,
                'total' => 400,
            ],
            [
                'bulan' => 12,
                'tahun' => 2098,
                'kategori' => 'TKP',
                'sub_kategori' => 'Taman-TKP',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 2,
                'non_tunai' => 200,
                'total' => 200,
            ],
            [
                'bulan' => 12,
                'tahun' => 2098,
                'kategori' => 'TKP',
                'sub_kategori' => 'Pertokoan',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 4,
                'non_tunai' => 400,
                'total' => 400,
            ],
            [
                'bulan' => 1,
                'tahun' => 2099,
                'kategori' => 'TJU',
                'sub_kategori' => 'TJU',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 12,
                'non_tunai' => 1200,
                'total' => 1200,
            ],
            [
                'bulan' => 1,
                'tahun' => 2099,
                'kategori' => 'TKP',
                'sub_kategori' => 'Pasar-TKP',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 5,
                'non_tunai' => 500,
                'total' => 500,
            ],
            [
                'bulan' => 1,
                'tahun' => 2099,
                'kategori' => 'TKP',
                'sub_kategori' => 'Taman-TKP',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 2,
                'non_tunai' => 150,
                'total' => 150,
            ],
            [
                'bulan' => 1,
                'tahun' => 2099,
                'kategori' => 'TKP',
                'sub_kategori' => 'Pertokoan',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 4,
                'non_tunai' => 400,
                'total' => 400,
            ],
            [
                'bulan' => 2,
                'tahun' => 2099,
                'kategori' => 'TJU',
                'sub_kategori' => 'TJU',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 9,
                'non_tunai' => 900,
                'total' => 900,
            ],
            [
                'bulan' => 2,
                'tahun' => 2099,
                'kategori' => 'TKP',
                'sub_kategori' => 'Pasar-TKP',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 4,
                'non_tunai' => 400,
                'total' => 400,
            ],
            [
                'bulan' => 4,
                'tahun' => 2099,
                'kategori' => 'TJU',
                'sub_kategori' => 'TJU',
                'tunai' => 0,
                'berlangganan' => 0,
                'jml_trx' => 15,
                'non_tunai' => 1500,
                'total' => 1500,
            ],
        ]);

        $component = Livewire::test(DataCenter::class, ['tahun' => 2099, 'bulan' => 4])
            ->assertSeeInOrder(['Data Kategori Per Bulan', 'Total', 'MoM %'])
            ->assertSee('Des 2098')
            ->assertSee('↑ +12.50%')
            ->assertSee('↑ +20.00%')
            ->assertSee('↑ +5.00%')
            ->assertSee('↑ +25.00%')
            ->assertSee('↓ -25.00%')
            ->assertSee('0.00%');

        $kategoriGrowth = $component->viewData('kategoriMonthGrowth');
        $subtotalGrowth = $component->viewData('kategoriMonthSubtotalGrowth');
        $tkpSubGrowth = $component->viewData('kategoriTkpSubGrowth');

        $this->assertEqualsWithDelta(20.0, $kategoriGrowth[1]['TJU']['pct'], 0.0001);
        $this->assertSame('Des 2098', $kategoriGrowth[1]['TJU']['prev_label']);
        $this->assertEqualsWithDelta(5.0, $kategoriGrowth[1]['TKP']['pct'], 0.0001);
        $this->assertEqualsWithDelta(-25.0, $kategoriGrowth[2]['TJU']['pct'], 0.0001);
        $this->assertSame('Jan 2099', $kategoriGrowth[2]['TJU']['prev_label']);
        $this->assertNull($kategoriGrowth[4]['TJU']['pct']);

        $this->assertEqualsWithDelta(12.5, $subtotalGrowth[1]['pct'], 0.0001);
        $this->assertEqualsWithDelta(-42.2222, $subtotalGrowth[2]['pct'], 0.001);
        $this->assertNull($subtotalGrowth[4]['pct']);

        $this->assertEqualsWithDelta(25.0, $tkpSubGrowth[1]['Pasar-TKP']['pct'], 0.0001);
        $this->assertEqualsWithDelta(-25.0, $tkpSubGrowth[1]['Taman-TKP']['pct'], 0.0001);
        $this->assertEqualsWithDelta(0.0, $tkpSubGrowth[1]['Pelataran Toko']['pct'], 0.0001);
        $this->assertEqualsWithDelta(-20.0, $tkpSubGrowth[2]['Pasar-TKP']['pct'], 0.0001);
    }
}
