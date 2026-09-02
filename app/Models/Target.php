<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Target extends Model
{
    use HasFactory;

    protected $table = 'target';

    protected $fillable = [
        'tahun',
        'target',
        'pencapaian',
        'penangguhan_year_before',
        'penangguhan_year_after',
        'potensi',
        'selisih',
        'persentase',
    ];
}
