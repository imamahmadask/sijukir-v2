<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TargetKategori extends Model
{
    use HasFactory;

    protected $table = 'target_kategoris';

    protected $fillable = ['tahun', 'bulan', 'kategori', 'sub_kategori', 'target', 'target_awal', 'pencapaian', 'selisih', 'persentase'];

    public function getTargetAwalAttribute($value)
    {
        return $value ?: ($this->attributes['target'] ?? 0);
    }
}
