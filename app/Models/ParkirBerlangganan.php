<?php

namespace App\Models;

use App\Models\Concerns\LogsPdpActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkirBerlangganan extends Model
{
    use HasFactory, LogsPdpActivity;

    protected $table = 'parkir_berlangganans';

    protected $fillable = [
        'jenis', 'nomor', 'nama', 'no_pol', 'alamat', 'masa_berlaku',
        'awal_berlaku', 'akhir_berlaku', 'tgl_dikeluarkan', 'jumlah', 'status', 'keterangan',
    ];
}
