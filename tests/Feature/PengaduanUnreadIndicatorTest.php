<?php

namespace Tests\Feature;

use App\Livewire\Dashboard\StripOperasional;
use App\Livewire\Pengaduan\PengaduanDetail;
use App\Livewire\Pengaduan\PengaduanIndex;
use App\Livewire\Pengaduan\UnreadBadge;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class PengaduanUnreadIndicatorTest extends TestCase
{
    use DatabaseTransactions;

    protected function createUserWithRole(string $role, string $name): User
    {
        return User::create([
            'name' => $name,
            'email' => $role.'_'.uniqid().'@example.test',
            'password' => bcrypt('password'),
            'role' => $role,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function createUnreadPengaduan(array $overrides = []): Pengaduan
    {
        return Pengaduan::create(array_merge([
            'nama' => 'Warga Uji',
            'telepon' => '081234567890',
            'titik' => 'Titik Uji Parkir',
            'lokasi' => 'Jl. Pengujian No. 1',
            'jenis' => 'Tarif Parkir',
            'pesan' => 'Pengaduan baru untuk pengujian penanda belum dibaca.',
        ], $overrides));
    }

    public function test_new_pengaduan_is_unread_and_visible_only_to_admin_in_badge_and_dashboard(): void
    {
        $admin = $this->createUserWithRole('admin', 'Admin Utama');
        $user = $this->createUserWithRole('user', 'Petugas User');
        $korlap = $this->createUserWithRole('korlap', 'Korlap Lapangan');

        $baselineUnread = Pengaduan::unread()->count();
        $pengaduan = $this->createUnreadPengaduan();

        $this->assertTrue($pengaduan->fresh()->isUnread());
        $this->assertSame($baselineUnread + 1, Pengaduan::unread()->count());

        $this->actingAs($admin);
        Livewire::test(UnreadBadge::class)
            ->assertViewHas('unreadCount', $baselineUnread + 1)
            ->assertSee((string) ($baselineUnread + 1));

        Livewire::test(StripOperasional::class, ['tahun' => (int) date('Y')])
            ->assertViewHas('unreadPengaduan', $baselineUnread + 1)
            ->assertSee('belum dibaca');

        $this->actingAs($user);
        Livewire::test(UnreadBadge::class)
            ->assertViewHas('unreadCount', 0);

        Livewire::test(StripOperasional::class, ['tahun' => (int) date('Y')])
            ->assertViewHas('unreadPengaduan', 0)
            ->assertDontSee('belum dibaca');

        $this->actingAs($korlap);
        Livewire::test(UnreadBadge::class)
            ->assertViewHas('unreadCount', 0);
    }

    public function test_only_admin_marks_pengaduan_as_read_when_opening_detail(): void
    {
        $admin = $this->createUserWithRole('admin', 'Admin Utama');
        $user = $this->createUserWithRole('user', 'Petugas User');
        $korlap = $this->createUserWithRole('korlap', 'Korlap Lapangan');

        $pengaduan = $this->createUnreadPengaduan();

        $this->actingAs($korlap);
        Livewire::test(PengaduanIndex::class)
            ->call('detailPengaduan', $pengaduan->id)
            ->assertNotDispatched('pengaduanRead');

        $this->assertTrue($pengaduan->fresh()->isUnread());

        $this->actingAs($user);
        Livewire::test(PengaduanIndex::class)
            ->call('detailPengaduan', $pengaduan->id)
            ->assertNotDispatched('pengaduanRead');

        $this->assertTrue($pengaduan->fresh()->isUnread());

        $this->actingAs($admin);
        Livewire::test(PengaduanIndex::class)
            ->call('detailPengaduan', $pengaduan->id)
            ->assertDispatched('pengaduanRead');

        $pengaduan->refresh();
        $this->assertFalse($pengaduan->isUnread());
        $this->assertNotNull($pengaduan->read_at);
        $this->assertSame('Admin Utama', $pengaduan->read_by);

        Livewire::test(PengaduanDetail::class, ['pengaduanId' => $pengaduan->id])
            ->assertSee('Admin Utama');
    }

    public function test_admin_can_filter_toggle_and_mark_all_as_read_while_non_admin_is_forbidden(): void
    {
        $admin = $this->createUserWithRole('admin', 'Admin Utama');
        $user = $this->createUserWithRole('user', 'Petugas User');

        $p1 = $this->createUnreadPengaduan(['nama' => 'Pelapor Unread Satu']);
        $p2 = $this->createUnreadPengaduan(['nama' => 'Pelapor Unread Dua']);

        $this->actingAs($user);
        Livewire::test(PengaduanIndex::class)
            ->call('toggleReadStatus', $p1->id)
            ->assertForbidden();

        Livewire::test(PengaduanIndex::class)
            ->call('markAllAsRead')
            ->assertForbidden();

        $this->actingAs($admin);
        Livewire::test(PengaduanIndex::class)
            ->set('filterRead', 'unread')
            ->assertSee('Pelapor Unread Satu')
            ->assertSee('Pelapor Unread Dua')
            ->call('toggleReadStatus', $p1->id)
            ->assertDispatched('pengaduanRead');

        $this->assertFalse($p1->fresh()->isUnread());
        $this->assertTrue($p2->fresh()->isUnread());

        Livewire::test(PengaduanIndex::class)
            ->call('toggleReadStatus', $p1->id)
            ->assertDispatched('pengaduanRead');

        $this->assertTrue($p1->fresh()->isUnread());

        Livewire::test(PengaduanIndex::class)
            ->call('markAllAsRead')
            ->assertDispatched('pengaduanRead');

        $this->assertSame(0, Pengaduan::unread()->count());
        $this->assertFalse($p1->fresh()->isUnread());
        $this->assertFalse($p2->fresh()->isUnread());
    }

    public function test_date_filter_and_recap_cards_calculate_counts_accurately(): void
    {
        $admin = $this->createUserWithRole('admin', 'Admin Rekap');

        $old = $this->createUnreadPengaduan([
            'nama' => 'Pelapor Lama',
            'status' => 'Selesai Diproses',
        ]);
        $old->created_at = '2035-01-10 10:00:00';
        $old->save();

        $inRangeBelum = $this->createUnreadPengaduan([
            'nama' => 'Pelapor Range Belum',
            'status' => 'Belum Diproses',
        ]);
        $inRangeBelum->created_at = '2035-05-05 08:30:00';
        $inRangeBelum->save();

        $inRangeProses = $this->createUnreadPengaduan([
            'nama' => 'Pelapor Range Proses',
            'status' => 'Sedang Diproses',
        ]);
        $inRangeProses->created_at = '2035-05-08 15:45:00';
        $inRangeProses->read_at = now();
        $inRangeProses->save();

        $inRangeSelesai = $this->createUnreadPengaduan([
            'nama' => 'Pelapor Range Selesai',
            'status' => 'Selesai Diproses',
        ]);
        $inRangeSelesai->created_at = '2035-05-10 23:50:00';
        $inRangeSelesai->read_at = now();
        $inRangeSelesai->save();

        $this->actingAs($admin);

        Livewire::test(PengaduanIndex::class)
            ->set('start_date', '2035-05-01')
            ->set('finish_date', '2035-05-10')
            ->assertViewHas('stats', function (array $stats): bool {
                return $stats['total'] === 3
                    && $stats['belum'] === 1
                    && $stats['proses'] === 1
                    && $stats['selesai'] === 1
                    && $stats['belum_dibaca'] === 1;
            })
            ->assertSee('Pelapor Range Belum')
            ->assertSee('Pelapor Range Proses')
            ->assertSee('Pelapor Range Selesai')
            ->assertDontSee('Pelapor Lama')
            ->call('setFilterStatus', 'Sedang Diproses')
            ->assertSee('Pelapor Range Proses')
            ->assertDontSee('Pelapor Range Belum')
            ->assertDontSee('Pelapor Range Selesai')
            ->call('resetFilters')
            ->assertSet('start_date', '')
            ->assertSet('finish_date', '')
            ->assertSet('filterStatus', 'all')
            ->assertSee('Pelapor Lama');
    }
}
