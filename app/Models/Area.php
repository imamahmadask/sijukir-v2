<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    public function lokasi()
    {
        return $this->hasMany(Lokasi::class);
    }

    public function potensi()
    {
        return $this->hasMany(PotensiTitik::class);
    }

    public function merchant()
    {
        return $this->hasMany(Merchant::class);
    }

    public function trans_tunai()
    {
        return $this->hasMany(TransaksiTunai::class);
    }

    public function trans_non_tunai()
    {
        return $this->hasMany(TransNonTunai::class);
    }

    public function kelurahan()
    {
        return $this->hasMany(Lokasi::class);
    }

    public function jukir()
    {
        return $this->hasMany(Jukir::class);
    }

    public function summaryArea()
    {
        return $this->hasMany(SummaryArea::class);
    }

    public function summaryAreaMonth()
    {
        return $this->hasMany(SummaryAreaMonth::class);
    }
}
