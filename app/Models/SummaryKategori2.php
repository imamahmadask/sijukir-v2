<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SummaryKategori2 extends Model
{
    use HasFactory;

    protected $table = 'summary_kategori_2';

    protected $fillable = [
        'tahun',
        'bulan',
        'kategori',
        'sub_kategori',
        'jml_titik',
        'jml_jukir',
    ];
}
