<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPeringatan extends Model
{
    use HasFactory;

    protected $table = 'surat_peringatan';

    protected $fillable = [
        'jukir_id',
        'kode',
        'tipe',
        'no_sp',
        'tanggal_sp',
        'periode',
        'kurang_setor',
        'is_confirmed',
    ];

    public function surat_klarifikasi()
    {
        return $this->hasOne(SuratKlarifikasi::class);
    }

    public function jukir()
    {
        return $this->belongsTo(Jukir::class);
    }
}
