<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendapatanPublic extends Model
{
    use HasFactory;

    protected $table = 'pendapatan_public';

    protected $fillable = ['bulan', 'tahun', 'pendapatan', 'total', 'persentasi'];
}
