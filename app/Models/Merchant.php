<?php

namespace App\Models;

use App\Models\Concerns\LogsPdpActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    use HasFactory, LogsPdpActivity;

    protected $table = 'merchant';

    protected $primaryKey = 'id'; // or null

    public $incrementing = false;

    protected $fillable = [
        'id', 'merchant_name', 'vendor', 'nmid', 'no_rekening', 'tgl_terdaftar', 'area_id', 'qris',
    ];

    public function jukir()
    {
        return $this->hasOne(Jukir::class);
    }

    public function trans_non_tunai()
    {
        return $this->hasMany(TransNonTunai::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function historiMerchant()
    {
        return $this->hasOne(HistoriMerchant::class);
    }

    public function notifikasi()
    {
        return $this->hasMany(ReceiveNotifApi::class);
    }
}
