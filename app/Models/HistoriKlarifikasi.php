<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriKlarifikasi extends Model
{
    use HasFactory;

    protected $table = 'histori_klarifikasi';

    protected $fillable = [
        'surat_klarifikasi_id',
        'tanggal',
        'jml_setor',
        'deskripsi',
        'keterangan',
        'created_by',
        'edited_by',
    ];

    public function surat_klarifikasi()
    {
        return $this->belongsTo(SuratKlarifikasi::class);
    }
}
