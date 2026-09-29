<?php

namespace App\Models;

use App\Models\Concerns\LogsPdpActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKlarifikasi extends Model
{
    use HasFactory, LogsPdpActivity;

    protected $table = 'surat_klarifikasi';

    protected $fillable = [
        'tipe', 'tgl_klarifikasi', 'riwayat', 'kompensasi', 'jml_kurang_setor',
        'total_bayar', 'batas_setor', 'cara_bayar', 'banyak_cicilan', 'cicilan',
        'ket', 'is_lunas', 'created_by', 'edited_by', 'jukir_id', 'no_surat', 'surat_peringatan_id',
    ];

    protected $casts = [
        'riwayat' => 'array',
        'cicilan' => 'array',
    ];

    public function surat_peringatan()
    {
        return $this->belongsTo(SuratPeringatan::class);
    }

    public function histori_klarifikasi()
    {
        return $this->hasMany(HistoriKlarifikasi::class);
    }

    public function jukir()
    {
        return $this->belongsTo(Jukir::class);
    }
}
