<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TargetKategori extends Model
{
    use HasFactory;

    protected $table = 'target_kategoris';

    protected $fillable = ['tahun', 'bulan', 'kategori', 'sub_kategori', 'target', 'pencapaian', 'selisih', 'persentase'];
}
