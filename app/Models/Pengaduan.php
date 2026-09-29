<?php

namespace App\Models;

use App\Http\Controllers\PrivateDocumentController;
use App\Models\Concerns\LogsPdpActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory, LogsPdpActivity;

    protected $table = 'pengaduan';

    protected $fillable = [
        'nama', 'telepon', 'pesan', 'titik', 'lokasi', 'foto', 'jenis', 'status',
        'tgl_diproses', 'tgl_selesai_proses', 'edited_by', 'consent_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (Pengaduan $pengaduan): void {
            PrivateDocumentController::deleteStoredFile($pengaduan->foto);
        });
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }
}
