<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SummaryKategori extends Model
{
    use HasFactory;

    protected $table = 'summary_kategori';

    protected $fillable = [
        'tahun',
        'bulan',
        'kategori',
        'sub_kategori',
        'tunai',
        'berlangganan',
        'jml_trx',
        'non_tunai',
        'total',
    ];
}
