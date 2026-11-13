<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Target extends Model
{
    use HasFactory;

    protected $table = 'target';

    protected $fillable = [
        'tahun',
        'target',
        'target_awal',
        'tgl_perubahan_target',
        'dasar_hukum',
        'pencapaian',
        'penangguhan_year_before',
        'penangguhan_year_after',
        'potensi',
        'selisih',
        'persentase',
    ];

    protected $appends = ['is_perubahan', 'pencapaian_adjusted', 'selisih_awal', 'persentase_awal'];

    public function getTargetAwalAttribute($value)
    {
        return $value ?: ($this->attributes['target'] ?? 0);
    }

    public function getIsPerubahanAttribute(): bool
    {
        $targetAwal = (int) ($this->attributes['target_awal'] ?? $this->attributes['target'] ?? 0);
        $targetAktif = (int) ($this->attributes['target'] ?? 0);

        return $targetAwal > 0 && $targetAwal !== $targetAktif;
    }

    public function getPencapaianAdjustedAttribute(): int
    {
        $pencapaian = (int) ($this->attributes['pencapaian'] ?? 0);
        $sebelum = (int) ($this->attributes['penangguhan_year_before'] ?? 0);
        $setelah = (int) ($this->attributes['penangguhan_year_after'] ?? 0);

        return ($pencapaian + $sebelum) - $setelah;
    }

    public function getSelisihAwalAttribute(): int
    {
        return $this->pencapaian_adjusted - (int) $this->target_awal;
    }

    public function getPersentaseAwalAttribute(): float
    {
        $targetVal = (int) $this->target_awal ?: 1;

        return round(($this->pencapaian_adjusted / $targetVal) * 100, 2);
    }
}
