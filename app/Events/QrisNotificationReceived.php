<?php

namespace App\Events;

use App\Support\PdpMasker;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QrisNotificationReceived implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @param  array{syslog: mixed, merchant_name: ?string, jumlah: mixed, tgl_transaksi: mixed, issuer_name: ?string, sender_name: ?string}  $notifikasi
     */
    public function __construct(public array $notifikasi) {}

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): Channel
    {
        return new Channel('qris-notifications');
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'notif.qris';
    }

    /**
     * Get the data to broadcast with personal sender name masked over public WebSocket channel.
     *
     * @return array{notifikasi: array<string, mixed>}
     */
    public function broadcastWith(): array
    {
        $payload = $this->notifikasi;

        if (! empty($payload['sender_name'])) {
            $payload['sender_name'] = PdpMasker::maskName((string) $payload['sender_name']);
        }

        return [
            'notifikasi' => $payload,
        ];
    }
}
