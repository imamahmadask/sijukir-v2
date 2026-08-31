<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SummaryJukir extends Model
{
    use HasFactory;

    protected $table = 'summary_jukir';

    protected $fillable = [
        'jukir_id',
        'potensi',
        'tunai',
        'non_tunai',
        'setoran_harian',
        'bayar_kurang_setor',
        'kompensasi',
        'jml_transaksi',
        'total',
        'kurang_setor',
        'jml_transaksi',
        'persentase',
        'tahun',
    ];

    public function jukir()
    {
        return $this->belongsTo(Jukir::class);
    }
}
