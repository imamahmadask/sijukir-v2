<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelurahan extends Model
{
    use HasFactory;

    protected $table = 'kelurahan';

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function lokasi()
    {
        return $this->hasMany(Lokasi::class);
    }

    public function potensi()
    {
        return $this->hasMany(PotensiTitik::class);
    }
}
