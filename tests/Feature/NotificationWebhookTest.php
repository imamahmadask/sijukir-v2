<?php

namespace Tests\Feature;

use App\Events\QrisNotificationReceived;
use App\Http\Controllers\NotificationController;
use App\Livewire\Notifikasi\NotifikasiIndex;
use App\Models\ReceiveNotifApi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationWebhookTest extends TestCase
{
    public function test_it_dispatches_qris_notification_received_when_status_pay_is_zero(): void
    {
        Event::fake([QrisNotificationReceived::class]);

        $testSyslog = 'TEST-SYS-'.uniqid();
        $payload = [
            'transaksiID' => $testSyslog,
            'merchantID' => 999999,
            'paidTime' => '2026-09-03 12:00:00',
            'amount' => '5000',
            'statusPay' => 0,
            'PesanNotif' => json_encode([
                'Mname_' => 'PARKIR PANJITILAR',
                'IssuerName' => 'BANK NTB SYARIAH',
                'Nama_' => 'JOHNDOE',
            ]),
            'notifTime' => '2026-09-03 12:00:05',
        ];

        try {
            $controller = new NotificationController;
            $request = Request::create('/api/receive-notification', 'POST', $payload);

            $response = $controller->receive($request);

            $this->assertSame(200, $response->getStatusCode());

            Event::assertDispatched(QrisNotificationReceived::class, function (QrisNotificationReceived $event) use ($testSyslog) {
                return $event->notifikasi['syslog'] === $testSyslog
                    && $event->notifikasi['merchant_name'] === 'PARKIR PANJITILAR'
                    && $event->notifikasi['jumlah'] === '5000'
                    && $event->notifikasi['issuer_name'] === 'BANK NTB SYARIAH'
                    && $event->notifikasi['sender_name'] === 'JOHNDOE';
            });

            $this->assertDatabaseHas('receive_notif_api', [
                'syslog' => $testSyslog,
                'merchant_id' => 999999,
            ]);
        } finally {
            ReceiveNotifApi::where('syslog', $testSyslog)->delete();
        }
    }

    public function test_it_does_not_dispatch_event_when_status_pay_is_not_zero(): void
    {
        Event::fake([QrisNotificationReceived::class]);

        $payload = [
            'transaksiID' => 'FAIL-SYS-'.uniqid(),
            'merchantID' => 'ID20240902',
            'paidTime' => '2026-09-03 12:00:00',
            'amount' => '5000',
            'statusPay' => 1,
            'PesanNotif' => json_encode([
                'Mname_' => 'PARKIR PANJITILAR',
            ]),
            'notifTime' => '2026-09-03 12:00:05',
        ];

        $controller = new NotificationController;
        $request = Request::create('/api/receive-notification', 'POST', $payload);

        $response = $controller->receive($request);

        $this->assertSame(200, $response->getStatusCode());
        Event::assertNotDispatched(QrisNotificationReceived::class);
    }

    public function test_notifikasi_livewire_component_handles_qris_notif_received_event(): void
    {
        $admin = User::first() ?? User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin);

        Livewire::test(NotifikasiIndex::class)
            ->dispatch('qris-notif-received', [
                'notifikasi' => [
                    'merchant_name' => 'PARKIR PANJITILAR',
                    'jumlah' => 2000,
                ],
            ])
            ->assertStatus(200);
    }

    public function test_notifikasi_livewire_component_calculates_and_renders_volume_nominal_cards(): void
    {
        $admin = User::first() ?? User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $now = now();
        $syslogs = [
            'TEST-SYS-1000-1-'.uniqid(),
            'TEST-SYS-1000-2-'.uniqid(),
            'TEST-SYS-2000-1-'.uniqid(),
            'TEST-SYS-2000-2-'.uniqid(),
            'TEST-SYS-2000-3-'.uniqid(),
        ];

        try {
            ReceiveNotifApi::create([
                'syslog' => $syslogs[0],
                'merchant_id' => 999901,
                'merchant_name' => 'TEST MERCHANT 1',
                'tgl_transaksi' => $now,
                'jumlah' => 1000,
                'issuer_name' => 'TEST BANK',
                'status' => '0',
                'pesan_notif' => '{}',
                'tgl_notif' => $now,
            ]);
            ReceiveNotifApi::create([
                'syslog' => $syslogs[1],
                'merchant_id' => 999902,
                'merchant_name' => 'TEST MERCHANT 2',
                'tgl_transaksi' => $now,
                'jumlah' => 1000,
                'issuer_name' => 'TEST BANK',
                'status' => '0',
                'pesan_notif' => '{}',
                'tgl_notif' => $now,
            ]);
            ReceiveNotifApi::create([
                'syslog' => $syslogs[2],
                'merchant_id' => 999903,
                'merchant_name' => 'TEST MERCHANT 3',
                'tgl_transaksi' => $now,
                'jumlah' => 2000,
                'issuer_name' => 'TEST BANK',
                'status' => '0',
                'pesan_notif' => '{}',
                'tgl_notif' => $now,
            ]);
            ReceiveNotifApi::create([
                'syslog' => $syslogs[3],
                'merchant_id' => 999904,
                'merchant_name' => 'TEST MERCHANT 4',
                'tgl_transaksi' => $now,
                'jumlah' => 2000,
                'issuer_name' => 'TEST BANK',
                'status' => '0',
                'pesan_notif' => '{}',
                'tgl_notif' => $now,
            ]);
            ReceiveNotifApi::create([
                'syslog' => $syslogs[4],
                'merchant_id' => 999905,
                'merchant_name' => 'TEST MERCHANT 5',
                'tgl_transaksi' => $now,
                'jumlah' => 2000,
                'issuer_name' => 'TEST BANK',
                'status' => '0',
                'pesan_notif' => '{}',
                'tgl_notif' => $now,
            ]);

            $component = Livewire::test(NotifikasiIndex::class);
            $component->assertStatus(200);
            $component->assertSee('Vol Trx 1.000 (R2)');
            $component->assertSee('Vol Trx 2.000 (R4)');

            $rekap = $component->get('rekap');
            $this->assertGreaterThanOrEqual(2, $rekap['count_today_1000']);
            $this->assertGreaterThanOrEqual(2000, $rekap['jml_today_1000']);
            $this->assertGreaterThanOrEqual(3, $rekap['count_today_2000']);
            $this->assertGreaterThanOrEqual(6000, $rekap['jml_today_2000']);
            $this->assertGreaterThanOrEqual(2, $rekap['count_period_1000']);
            $this->assertGreaterThanOrEqual(3, $rekap['count_period_2000']);
        } finally {
            ReceiveNotifApi::whereIn('syslog', $syslogs)->delete();
        }
    }
}
