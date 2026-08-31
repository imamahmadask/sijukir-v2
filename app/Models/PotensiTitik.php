<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PotensiTitik extends Model
{
    use HasFactory;

    protected $table = 'potensi_titiks';

    protected $fillable = [
        'tgl_terdata',
        'titik',
        'lokasi',
        'slug',
        'jenis_lokasi',
        'kategori',
        'kord_lat',
        'kord_long',
        'google_maps',
        'gambar',
        'keterangan',
        'info_by',
        'is_register',
        'status',
        'tgl_ujicoba',
        'tgl_terdaftar',
        'area_id',
        'kelurahan_id',
        'korlap_id',
    ];

    public function korlap()
    {
        return $this->belongsTo(Korlap::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function kelurahan()
    {
        return $this->belongsTo(Kelurahan::class);
    }
}
