<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SummaryKorlapWeekly extends Model
{
    use HasFactory;

    protected $table = 'summary_korlap_weekly';

    protected $fillable = [
        'korlap_id',
        'tahun',
        'bulan',
        'minggu',
        'jml_jukir',
        'jml_titik',
        'hijau',
        'kuning',
        'merah',
        'potensi',
        'pencapaian',
        'kompensasi',
        'kurang_setor',
        'ach',
    ];

    public function korlap()
    {
        return $this->belongsTo(Korlap::class);
    }
}
