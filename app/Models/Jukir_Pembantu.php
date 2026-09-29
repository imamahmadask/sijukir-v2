<?php

namespace App\Models;

use App\Casts\SafeEncryptedString;
use App\Http\Controllers\PrivateDocumentController;
use App\Models\Concerns\LogsPdpActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jukir_Pembantu extends Model
{
    use HasFactory, LogsPdpActivity;

    protected $table = 'jukir_pembantu';

    protected $fillable = [
        'nama', 'nik', 'alamat', 'kel_alamat', 'kec_alamat', 'kab_kota_alamat', 'telepon', 'tempat_lahir',
        'tgl_lahir', 'jenis_kelamin', 'agama', 'jukir_id', 'status', 'foto',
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

    protected static function booted(): void
    {
        static::deleting(function (Jukir_Pembantu $jukpem): void {
            PrivateDocumentController::deleteStoredFile($jukpem->foto);
        });
    }

    public function jukir()
    {
        return $this->belongsTo(Jukir::class);
    }
}
