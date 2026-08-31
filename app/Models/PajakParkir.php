<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PajakParkir extends Model
{
    use HasFactory;

    protected $table = 'pajak_parkirs';

    protected $fillable = [
        'nama_objek',
        'alamat_objek',
        'kecamatan',
        'nama_pengelola',
        'status_pengelolaan',
        'npwpd',
        'latitude',
        'longitude',
        'link_google_maps',
        'tarif',
        'jenis_tarif',
        'foto_lokasi',
        'srp',
        'is_rekomendasi',
        'no_rekomendasi',
        'tgl_rekomendasi',
        'file_document',
        'file_rekomendasi',
        'keterangan',
    ];

    protected $casts = [
        'tarif' => 'array',
        'srp' => 'array',
    ];
}
