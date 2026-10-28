<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPeringatan extends Model
{
    use HasFactory;

    protected $table = 'surat_peringatan';

    protected $fillable = [
        'jukir_id',
        'kode',
        'tipe',
        'no_sp',
        'tanggal_sp',
        'periode',
        'kurang_setor',
        'no_sp1',
        'tanggal_sp1',
        'no_sp2',
        'tanggal_sp2',
        'is_confirmed',
    ];

    protected $casts = [
        'tanggal_sp' => 'date',
        'tanggal_sp1' => 'date',
        'tanggal_sp2' => 'date',
    ];

    /**
     * Cari surat SP 1 sebelumnya untuk juru parkir yang sama (jika ada)
     */
    public function getPreviousSp1()
    {
        return self::where('jukir_id', $this->jukir_id)
            ->where('tipe', 'SP 1')
            ->where('tanggal_sp', '<=', $this->tanggal_sp ?? now())
            ->latest('tanggal_sp')
            ->first();
    }

    /**
     * Cari surat SP 2 sebelumnya untuk juru parkir yang sama (jika ada)
     */
    public function getPreviousSp2()
    {
        return self::where('jukir_id', $this->jukir_id)
            ->where('tipe', 'SP 2')
            ->where('tanggal_sp', '<=', $this->tanggal_sp ?? now())
            ->latest('tanggal_sp')
            ->first();
    }

    /**
     * Accessor nomor SP 1 (mengambil dari no_sp1 atau auto-detect dari SP 1 sebelumnya)
     */
    public function getNomorSp1Attribute($value)
    {
        if (! empty($value)) {
            return $value;
        }

        return $this->getPreviousSp1()?->no_sp;
    }

    /**
     * Accessor tanggal SP 1 (mengambil dari tanggal_sp1 atau auto-detect dari SP 1 sebelumnya)
     */
    public function getTanggalSp1Attribute($value)
    {
        if (! empty($value)) {
            return Carbon::parse($value);
        }

        return $this->getPreviousSp1()?->tanggal_sp;
    }

    /**
     * Accessor nomor SP 2 (mengambil dari no_sp2 atau auto-detect dari SP 2 sebelumnya)
     */
    public function getNomorSp2Attribute($value)
    {
        if (! empty($value)) {
            return $value;
        }

        return $this->getPreviousSp2()?->no_sp;
    }

    /**
     * Accessor tanggal SP 2 (mengambil dari tanggal_sp2 atau auto-detect dari SP 2 sebelumnya)
     */
    public function getTanggalSp2Attribute($value)
    {
        if (! empty($value)) {
            return Carbon::parse($value);
        }

        return $this->getPreviousSp2()?->tanggal_sp;
    }

    public function surat_klarifikasi()
    {
        return $this->hasOne(SuratKlarifikasi::class);
    }

    public function jukir()
    {
        return $this->belongsTo(Jukir::class);
    }

    /**
     * Dapatkan kode singkatan tipe surat untuk penomoran
     */
    public static function getTipeCode(string $tipe): string
    {
        return match (trim($tipe)) {
            'SP 1', 'SP1' => 'SP1',
            'SP 2', 'SP2' => 'SP2',
            'Surat Panggilan', 'panggilan', 'SPGLN' => 'SPGLN',
            'Surat Kurang Setor', 'kurang_setor', 'KRS', 'KRGSTR' => 'KRS',
            'Surat Pemberhentian', 'pemberhentian', 'SPMB', 'PBRHTN' => 'SPMB',
            default => 'SP',
        };
    }

    /**
     * Konversi angka bulan (1-12) ke angka romawi (I-XII)
     */
    public static function getRomanMonth(int $month): string
    {
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];

        return $romans[$month] ?? 'I';
    }

    /**
     * Generate auto-increment nomor surat berdasarkan tipe dan tahun surat
     * Format: {seq 3 digit}/UPTDP/{tipeCode}/{bulanRomawi}/{tahun}
     */
    public static function generateNextNoSurat(string $tipe, $date = null): string
    {
        try {
            $carbonDate = $date ? Carbon::parse($date) : Carbon::now();
            $month = $carbonDate->month;
            $year = $carbonDate->year;
        } catch (\Exception $e) {
            $month = (int) date('m');
            $year = (int) date('Y');
        }

        $romanMonth = self::getRomanMonth($month);
        $tipeCode = self::getTipeCode($tipe);

        // Ambil semua surat dengan tipe terkait (atau no_sp yang mengandung kode tipe) pada tahun ini
        $records = self::where(function ($query) use ($tipe, $tipeCode) {
            $query->where('tipe', $tipe)
                ->orWhere('no_sp', 'like', "%/UPTDP/{$tipeCode}/%");
            if ($tipeCode === 'KRS') {
                $query->orWhere('no_sp', 'like', '%/UPTDP/KRGSTR/%');
            } elseif ($tipeCode === 'SPMB') {
                $query->orWhere('no_sp', 'like', '%/UPTDP/PBRHTN/%');
            }
        })
            ->where(function ($query) use ($year) {
                $query->whereYear('tanggal_sp', $year)
                    ->orWhere('no_sp', 'like', "%/{$year}");
            })
            ->get(['no_sp']);

        $maxSeq = 0;
        foreach ($records as $record) {
            if (preg_match('/^(\d+)\//', $record->no_sp, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxSeq) {
                    $maxSeq = $num;
                }
            }
        }

        $nextSeq = $maxSeq + 1;
        $numberPadded = sprintf('%03d', $nextSeq);

        return "{$numberPadded}/UPTDP/{$tipeCode}/{$romanMonth}/{$year}";
    }
}
