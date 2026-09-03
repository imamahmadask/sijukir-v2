<?php

namespace Tests\Unit;

use App\Events\QrisNotificationReceived;
use Illuminate\Broadcasting\Channel;
use PHPUnit\Framework\TestCase;

class QrisNotificationReceivedTest extends TestCase
{
    public function test_it_broadcasts_on_the_correct_public_channel(): void
    {
        $payload = [
            'syslog' => 'TRX123456',
            'merchant_name' => 'PARKIR JL PEJANGGIK',
            'jumlah' => 2000,
            'tgl_transaksi' => '2026-09-03 10:00:00',
            'issuer_name' => 'BANK NTB SYARIAH',
            'sender_name' => 'AHMAD',
        ];

        $event = new QrisNotificationReceived($payload);

        $channel = $event->broadcastOn();

        $this->assertInstanceOf(Channel::class, $channel);
        $this->assertSame('qris-notifications', $channel->name);
    }

    public function test_it_broadcasts_with_the_correct_event_name(): void
    {
        $payload = [
            'syslog' => 'TRX123456',
            'merchant_name' => 'PARKIR JL PEJANGGIK',
            'jumlah' => 2000,
            'tgl_transaksi' => '2026-09-03 10:00:00',
            'issuer_name' => 'BANK NTB SYARIAH',
            'sender_name' => 'AHMAD',
        ];

        $event = new QrisNotificationReceived($payload);

        $this->assertSame('notif.qris', $event->broadcastAs());
        $this->assertSame($payload, $event->notifikasi);
    }
}
