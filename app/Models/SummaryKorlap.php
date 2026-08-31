<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SummaryKorlap extends Model
{
    use HasFactory;

    protected $table = 'summary_korlaps';

    protected $fillable = [
        'korlap_id',
        'bulan',
        'tahun',
        'version',
        'is_current',
        'is_locked',
        'revision_reason',
        'jml_jukir',
        'hijau',
        'kuning',
        'merah',
        'ach_hijau',
        'ach_kuning',
        'ach_merah',
    ];

    protected $casts = [
        'bulan' => 'integer',
        'tahun' => 'integer',
        'version' => 'integer',
        'is_current' => 'boolean',
        'is_locked' => 'boolean',
        'jml_jukir' => 'integer',
        'hijau' => 'integer',
        'kuning' => 'integer',
        'merah' => 'integer',
        'ach_hijau' => 'float',
        'ach_kuning' => 'float',
        'ach_merah' => 'float',
    ];

    protected static function booted()
    {
        static::addGlobalScope('current', function (Builder $builder) {
            $builder->where('is_current', true);
        });
    }

    public function scopeWithPreviousVersions($query)
    {
        return $query->withoutGlobalScope('current');
    }

    public function korlap()
    {
        return $this->belongsTo(Korlap::class);
    }

    public function area()
    {
        return $this->belongsToMany(Area::class, 'lokasis', 'korlap_id', 'area_id', 'korlap_id')
            ->distinct();
    }

    public function scopeForYear($query, $year)
    {
        return $query->where('tahun', $year);
    }

    public function scopeForMonth($query, $month)
    {
        return $query->where('bulan', $month);
    }

    public function scopeForKorlap($query, $korlapId)
    {
        return $query->where('korlap_id', $korlapId);
    }

    public function getTotalJukirAttribute()
    {
        return $this->hijau + $this->kuning + $this->merah;
    }

    // public function getPercentageHijauAttribute()
    // {
    //     return $this->total_jukir > 0 ? ($this->hijau / $this->total_jukir) * 100 : 0;
    // }

    // public function getPercentageKuningAttribute()
    // {
    //     return $this->total_jukir > 0 ? ($this->kuning / $this->total_jukir) * 100 : 0;
    // }

    // public function getPercentageMerahAttribute()
    // {
    //     return $this->total_jukir > 0 ? ($this->merah / $this->total_jukir) * 100 : 0;
    // }
}
