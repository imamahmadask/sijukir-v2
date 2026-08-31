<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiveNotifApi extends Model
{
    use HasFactory;

    protected $table = 'receive_notif_api';

    protected $fillable = [
        'syslog', 'tgl_transaksi', 'merchant_id', 'merchant_name', 'jumlah',
        'issuer_name', 'status', 'pesan_notif', 'tgl_notif', 'sender_name',
    ];

    public function merchant()
    {
        $this->belongsTo(Merchant::class, 'merchant_id');
    }

    public function jukir()
    {
        $this->belongsTo(Jukir::class, 'merchant_id');
    }
}
