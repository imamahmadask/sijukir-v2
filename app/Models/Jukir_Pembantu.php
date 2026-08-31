<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jukir_Pembantu extends Model
{
    use HasFactory;

    protected $table = 'jukir_pembantu';

    protected $fillable = [
        'nama', 'nik', 'alamat', 'kel_alamat', 'kec_alamat', 'kab_kota_alamat', 'telepon', 'tempat_lahir',
        'tgl_lahir', 'jenis_kelamin', 'agama', 'jukir_id', 'status', 'foto',
    ];

    public function jukir()
    {
        return $this->belongsTo(Jukir::class);
    }
}
