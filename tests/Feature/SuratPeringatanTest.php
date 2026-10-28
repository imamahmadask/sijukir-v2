<?php

namespace Tests\Feature;

use App\Helpers\TerbilangHelper;
use App\Livewire\Klarifikasi\CreateKlarifikasi;
use App\Livewire\Klarifikasi\CreatePeringatan;
use App\Livewire\Klarifikasi\KlarifikasiIndex;
use App\Models\Jukir;
use App\Models\SuratPeringatan;
use App\Models\User;
use App\Services\SuratWordService;
use Livewire\Livewire;
use Tests\TestCase;

class SuratPeringatanTest extends TestCase
{
    public function test_terbilang_helper_converts_nominal_correctly(): void
    {
        $this->assertEquals('Satu Juta Lima Ratus Ribu', trim(TerbilangHelper::terbilang(1500000)));
        $this->assertEquals('Dua Puluh Lima Ribu Rupiah', TerbilangHelper::terbilangRupiah(25000));
        $this->assertEquals('Nol Rupiah', TerbilangHelper::terbilangRupiah(0));
    }

    public function test_surat_peringatan_auto_numbering_format(): void
    {
        $year = (int) date('Y');
        $sp1No = SuratPeringatan::generateNextNoSurat('SP 1');
        $this->assertMatchesRegularExpression('/^\d{3}\/UPTDP\/SP1\/[IVXLCDM]+\/'.$year.'$/', $sp1No);

        $sp2No = SuratPeringatan::generateNextNoSurat('SP 2');
        $this->assertMatchesRegularExpression('/^\d{3}\/UPTDP\/SP2\/[IVXLCDM]+\/'.$year.'$/', $sp2No);

        $panggilanNo = SuratPeringatan::generateNextNoSurat('Surat Panggilan');
        $this->assertMatchesRegularExpression('/^\d{3}\/UPTDP\/SPGLN\/[IVXLCDM]+\/'.$year.'$/', $panggilanNo);

        $krsNo = SuratPeringatan::generateNextNoSurat('Surat Kurang Setor');
        $this->assertMatchesRegularExpression('/^\d{3}\/UPTDP\/KRS\/[IVXLCDM]+\/'.$year.'$/', $krsNo);

        $spmbNo = SuratPeringatan::generateNextNoSurat('Surat Pemberhentian');
        $this->assertMatchesRegularExpression('/^\d{3}\/UPTDP\/SPMB\/[IVXLCDM]+\/'.$year.'$/', $spmbNo);
    }

    public function test_14_day_workflow_eligibility(): void
    {
        $jukir = Jukir::first();
        if (! $jukir) {
            $this->markTestSkipped('No jukir in database to test workflow.');
        }

        $component = new CreatePeringatan;

        // Check eligibility for non-existent jukir (empty)
        $emptyCheck = $component->checkEligibility('', 'SP 1');
        $this->assertTrue($emptyCheck['eligible']);

        // Check template path resolves existing docx template
        $templatePath = SuratWordService::getTemplatePath('SP 1');
        $this->assertFileExists($templatePath);
    }

    public function test_word_generation_and_routes_access_control(): void
    {
        $user = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $sp = SuratPeringatan::first();

        if (! $sp) {
            $this->markTestSkipped('No SuratPeringatan in database to test word route.');
        }

        // Admin can download template
        $response = $this->actingAs($user)->get(route('peringatan.template', 'sp1'));
        $response->assertOk();
        $this->assertEquals('application/vnd.openxmlformats-officedocument.wordprocessingml.document', $response->headers->get('content-type'));

        // Admin can download docx
        $wordResponse = $this->actingAs($user)->get(route('peringatan.word', $sp->id));
        $wordResponse->assertOk();
    }

    public function test_klarifikasi_index_component_renders_and_toggles_modals(): void
    {
        $user = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $sp = SuratPeringatan::first();

        $component = Livewire::actingAs($user)
            ->test(KlarifikasiIndex::class)
            ->assertOk()
            ->assertSee('Daftar SP');

        // Test create peringatan modal toggle
        $component->call('createKlarifikasiPeringatan', 'SP 1')
            ->assertSet('klarifikasiPeringatanAdd', true)
            ->assertSet('initialTipePeringatan', 'SP 1');

        $component->call('closeModal')
            ->assertSet('klarifikasiPeringatanAdd', false);

        // Test create klarifikasi modal toggle
        if ($sp) {
            $component->call('createKlarifikasi', $sp->id)
                ->assertSet('klarifikasiAdd', true)
                ->assertSet('selectedPeringatanId', $sp->id);

            $component->call('closeModal')
                ->assertSet('klarifikasiAdd', false)
                ->assertSet('selectedPeringatanId', null);
        }
    }

    public function test_create_klarifikasi_mounts_with_peringatan_id_and_submits_successfully(): void
    {
        $user = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $jukir = Jukir::first();
        if (! $jukir) {
            $this->markTestSkipped('No jukir in database to test create klarifikasi.');
        }

        $sp = SuratPeringatan::create([
            'kode' => 'TEST.SP1.'.time(),
            'jukir_id' => $jukir->id,
            'tipe' => 'Surat Kurang Setor',
            'no_sp' => 'TEST/KRS/'.time(),
            'tanggal_sp' => date('Y-m-d'),
            'periode' => 'Jan 2026',
            'kurang_setor' => 500000,
            'is_confirmed' => 0,
        ]);

        $component = Livewire::actingAs($user)
            ->test(CreateKlarifikasi::class, ['peringatanId' => $sp->id])
            ->assertOk()
            ->assertSet('peringatan_id', $sp->id)
            ->assertSet('selectedJukir', $jukir->id)
            ->assertSet('tipe', 'Surat Kurang Setor')
            ->assertSet('no_surat', $sp->no_sp);

        $component->set('cara_bayar', 'Lunas')
            ->set('batas_setor', date('Y-m-d', strtotime('+14 days')))
            ->set('jml_kurang_setor', 500000)
            ->call('addKlarifikasi')
            ->assertDispatched('klarifikasi-added')
            ->assertDispatched('closeModal');

        $this->assertDatabaseHas('surat_klarifikasi', [
            'surat_peringatan_id' => $sp->id,
            'jukir_id' => $jukir->id,
            'no_surat' => $sp->no_sp,
        ]);

        $this->assertEquals(1, $sp->fresh()->is_confirmed);
    }

    public function test_create_peringatan_component_mounts_and_creates_record(): void
    {
        $user = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $jukir = Jukir::first();
        if (! $jukir) {
            $this->markTestSkipped('No jukir in database to test create peringatan.');
        }

        $component = Livewire::actingAs($user)
            ->test(CreatePeringatan::class, ['initialTipe' => 'Surat Kurang Setor', 'initialJukirId' => (string) $jukir->id])
            ->assertOk()
            ->assertSet('tipe', 'Surat Kurang Setor')
            ->assertSet('selectedJukir', (string) $jukir->id);

        $testNo = 'TEST/KRS/PERINGATAN/'.time();
        $component->set('tanggal_sp', date('Y-m-d'))
            ->set('no_sp', $testNo)
            ->set('periode', 'Tahun 2026')
            ->set('kurang_setor', 750000)
            ->call('addPeringatan');

        $this->assertDatabaseHas('surat_peringatan', [
            'jukir_id' => $jukir->id,
            'no_sp' => $testNo,
            'kurang_setor' => 750000,
        ]);
    }
}
