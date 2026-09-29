<?php

namespace App\Models;

use App\Casts\SafeEncryptedString;
use App\Http\Controllers\PrivateDocumentController;
use App\Models\Concerns\LogsPdpActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Insidentil extends Model
{
    use HasFactory, LogsPdpActivity;

    protected $table = 'insidentil';

    protected $fillable = [
        'tgl_pendaftaran',
        'nik', 'nama', 'alamat', 'tempat_lahir', 'tgl_lahir', 'jk', 'agama', 'pekerjaan', 'telepon',
        'nama_perusahaan', 'alamat_perusahaan', 'akta_perusahaan', 'npwp_perusahaan',
        'nama_acara', 'lokasi_acara', 'tgl_awal_acara', 'tgl_akhir_acara', 'waktu_acara', 'lokasi_parkir', 'luas_lokasi', 'r2', 'r4',
        'potensi', 'setoran', 'dokumen', 'keterangan', 'status', 'merchant_id', 'tgl_surat', 'no_surat', 'jenis_izin', 'kriteria_lokasi', 'jumlah_hari',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nik' => SafeEncryptedString::class,
        ];
    }

    public function trans_insidentil()
    {
        return $this->hasMany(TransInsidentil::class);
    }

    public static function boot()
    {
        parent::boot();
        self::deleting(function ($insidentil) { // before delete() method call this
            PrivateDocumentController::deleteStoredFile($insidentil->dokumen);
            $insidentil->trans_insidentil()->each(function ($trans_insidentil) {
                $trans_insidentil->delete(); // <-- direct deletion
            });
        });
    }
}
