<?php

namespace Tests\Feature;

use App\Events\QrisNotificationReceived;
use App\Livewire\Jukir\JukirIndex;
use App\Livewire\Klarifikasi\KlarifikasiIndex;
use App\Livewire\Korlap\KorlapIndex;
use App\Livewire\Pengaduan\EditPengaduan;
use App\Livewire\Pengaduan\PengaduanDetail;
use App\Livewire\Pengaduan\PengaduanIndex;
use App\Models\Korlap;
use App\Models\Pengaduan;
use App\Models\User;
use App\Support\PdpMasker;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PersonalDataProtectionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pdp_masker_masks_nik_phone_and_name_properly(): void
    {
        $this->assertSame('-', PdpMasker::maskNik(null));
        $this->assertSame('-', PdpMasker::maskNik('-'));
        $this->assertSame('527*************', PdpMasker::maskNik('5271012345670001'));

        $this->assertSame('-', PdpMasker::maskPhone(null));
        $this->assertSame('0812******89', PdpMasker::maskPhone('081234567889'));

        $this->assertSame('-', PdpMasker::maskName(null));
        $this->assertSame('Ah*** Fa***', PdpMasker::maskName('Ahmad Fauzi'));
        $this->assertSame('JO*****', PdpMasker::maskName('JOHNDOE'));
    }

    public function test_qris_notification_event_masks_sender_name_in_broadcast_with(): void
    {
        $payload = [
            'syslog' => 'TRX999',
            'merchant_name' => 'PARKIR TEST',
            'jumlah' => 2000,
            'tgl_transaksi' => '2026-09-29 10:00:00',
            'issuer_name' => 'BANK NTB SYARIAH',
            'sender_name' => 'BUDI SANTOSO',
        ];

        $event = new QrisNotificationReceived($payload);

        $this->assertSame('BUDI SANTOSO', $event->notifikasi['sender_name']);
        $broadcastData = $event->broadcastWith();
        $this->assertSame('BU** SA*****', $broadcastData['notifikasi']['sender_name']);
    }

    public function test_user_profile_photo_url_uses_local_svg_data_uri_instead_of_external_service(): void
    {
        $user = User::make([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'role' => 'user',
            'profile_photo_path' => null,
        ]);

        $this->assertStringStartsWith('data:image/svg+xml;utf8,', $user->profile_photo_url);
        $this->assertStringNotContainsString('ui-avatars.com', $user->profile_photo_url);
    }

    public function test_privacy_policy_page_is_publicly_accessible(): void
    {
        $response = $this->get(route('privacy.policy'));

        $response->assertStatus(200);
        $response->assertSee('Kebijakan Privasi');
        $response->assertSee('Undang-Undang Nomor 27 Tahun 2022');
    }

    public function test_public_pengaduan_requires_pdp_consent_checkbox(): void
    {
        $responseWithoutConsent = $this->post('/add-pengaduan', [
            'nama' => 'Pelapor Test',
            'telepon' => '081234567890',
            'titik' => 'Toko Test',
            'lokasi' => 'Jl. Pejanggik',
            'jenis' => 'Lainnya',
            'pesan' => 'Test laporan pengaduan',
        ]);

        $responseWithoutConsent->assertSessionHasErrors(['persetujuan_pdp']);

        $responseWithConsent = $this->post('/add-pengaduan', [
            'nama' => 'Pelapor Test',
            'telepon' => '081234567890',
            'titik' => 'Toko Test',
            'lokasi' => 'Jl. Pejanggik',
            'jenis' => 'Lainnya',
            'pesan' => 'Test laporan pengaduan',
            'persetujuan_pdp' => '1',
        ]);

        $responseWithConsent->assertSessionHasNoErrors();
        $this->assertDatabaseHas('pengaduan', [
            'nama' => 'Pelapor Test',
            'telepon' => '081234567890',
        ]);
    }

    public function test_pengaduan_masks_reporter_identity_for_korlap_but_shows_full_for_admin(): void
    {
        $pengaduan = Pengaduan::create([
            'nama' => 'Siti Aminah',
            'telepon' => '081987654321',
            'titik' => 'Titik Uji PDP',
            'lokasi' => 'Jl. Langko',
            'jenis' => 'Lainnya',
            'pesan' => 'Keluhan uji coba masking PDP',
            'foto' => '-',
        ]);

        $korlapUser = User::factory()->create(['role' => 'korlap']);
        $adminUser = User::factory()->create(['role' => 'admin']);

        $this->actingAs($korlapUser);

        Livewire::test(PengaduanIndex::class)
            ->assertSee(PdpMasker::maskName('Siti Aminah'))
            ->assertSee(PdpMasker::maskPhone('081987654321'))
            ->assertDontSee('081987654321');

        Livewire::test(PengaduanDetail::class)
            ->call('showPengaduan', $pengaduan->toArray())
            ->assertSet('nama', PdpMasker::maskName('Siti Aminah'))
            ->assertSet('telepon', PdpMasker::maskPhone('081987654321'));

        $this->actingAs($adminUser);

        Livewire::test(PengaduanDetail::class)
            ->call('showPengaduan', $pengaduan->toArray())
            ->assertSet('nama', 'Siti Aminah')
            ->assertSet('telepon', '081987654321');
    }

    public function test_korlap_is_forbidden_from_executing_mutation_actions_server_side(): void
    {
        $korlapUser = User::factory()->create(['role' => 'korlap']);
        $this->actingAs($korlapUser);

        Livewire::test(PengaduanIndex::class)
            ->call('getPengaduan', 1)
            ->assertForbidden();

        Livewire::test(EditPengaduan::class)
            ->call('editPengaduan')
            ->assertForbidden();

        Livewire::test(JukirIndex::class)
            ->call('createJukir')
            ->assertForbidden();

        Livewire::test(KorlapIndex::class)
            ->call('createKorlap')
            ->assertForbidden();

        Livewire::test(KlarifikasiIndex::class)
            ->call('destroy', 1)
            ->assertForbidden();
    }

    public function test_nik_is_encrypted_at_rest_and_backward_compatible_with_legacy_plaintext(): void
    {
        $korlap = Korlap::create([
            'nama' => 'Korlap Uji Enkripsi',
            'nik' => '5271019988770001',
            'alamat' => 'Jl. Majapahit Mataram',
            'telepon' => '081234567899',
            'status' => 'PNS',
            'foto' => '-',
            'created_by' => 'System',
            'edited_by' => 'System',
        ]);

        $rawCiphertext = DB::table('korlaps')
            ->where('id', $korlap->id)
            ->value('nik');

        $this->assertNotSame('5271019988770001', $rawCiphertext);
        $this->assertSame('5271019988770001', $korlap->fresh()->nik);

        // Simulate legacy plaintext row in DB and ensure SafeEncryptedString reads it without error
        DB::table('korlaps')
            ->where('id', $korlap->id)
            ->update(['nik' => '5271010000001111']);

        $this->assertSame('5271010000001111', $korlap->fresh()->nik);
    }

    public function test_private_document_controller_enforces_role_permissions_and_logs_access(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('document_jukir/perjanjian-test.pdf', 'PDF-SECRET');
        Storage::disk('local')->put('foto_pengaduan/bukti-test.jpg', 'IMAGE-CONTENT');

        // Unauthenticated user is redirected to login
        $this->get(route('admin.berkas', ['path' => 'document_jukir/perjanjian-test.pdf']))
            ->assertRedirect(route('login'));

        $korlapUser = User::factory()->create(['role' => 'korlap']);
        $adminUser = User::factory()->create(['role' => 'admin']);

        // Korlap cannot access staff-only contract documents (403)
        $this->actingAs($korlapUser)
            ->get(route('admin.berkas', ['path' => 'document_jukir/perjanjian-test.pdf']))
            ->assertForbidden();

        // Korlap can access operational complaint attachment photos (200)
        $this->actingAs($korlapUser)
            ->get(route('admin.berkas', ['path' => 'foto_pengaduan/bukti-test.jpg']))
            ->assertOk();

        // Admin can access staff-only contract documents (200) and access is logged in audit_logs
        $this->actingAs($adminUser)
            ->get(route('admin.berkas', ['path' => 'document_jukir/perjanjian-test.pdf']))
            ->assertOk();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $adminUser->id,
            'action' => 'view_document',
            'auditable_type' => 'Document',
            'auditable_id' => 'document_jukir/perjanjian-test.pdf',
        ]);
    }

    public function test_pdp_audit_logs_and_retention_cleanup_command(): void
    {
        $adminUser = User::factory()->create(['role' => 'admin']);
        $this->actingAs($adminUser);

        $pengaduan = Pengaduan::create([
            'nama' => 'Warga Lama',
            'telepon' => '081223344556',
            'titik' => 'Titik Lama',
            'lokasi' => 'Jl. Caturwarga',
            'jenis' => 'Lainnya',
            'pesan' => 'Pengaduan selesai tahun lalu',
            'foto' => '-',
            'status' => 'Selesai Diproses',
            'consent_at' => now()->subDays(400),
        ]);

        // Verify creation was automatically audited
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $adminUser->id,
            'action' => 'create',
            'auditable_type' => 'Pengaduan',
            'auditable_id' => (string) $pengaduan->id,
        ]);

        // Backdate created_at beyond 365-day retention threshold
        DB::table('pengaduan')
            ->where('id', $pengaduan->id)
            ->update(['created_at' => now()->subDays(400)]);

        $this->artisan('pdp:retention-cleanup --days=365')
            ->assertSuccessful();

        $pengaduan->refresh();
        $this->assertSame('Pelapor (Diarsipkan PDP)', $pengaduan->nama);
        $this->assertSame('-', $pengaduan->telepon);
    }
}
