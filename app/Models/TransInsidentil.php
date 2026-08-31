<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransInsidentil extends Model
{
    use HasFactory;

    protected $table = 'trans_insidentil';

    protected $fillable = [
        'insidentil_id', 'tgl_transaksi', 'trx_id', 'issuer', 'jumlah', 'status',
    ];

    public function insidentil()
    {
        return $this->belongsTo(Insidentil::class);
    }
}
