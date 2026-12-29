<?php

namespace App\Models;

use App\Http\Controllers\PrivateDocumentController;
use App\Models\Concerns\LogsPdpActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory, LogsPdpActivity;

    protected $table = 'pengaduan';

    protected $fillable = [
        'nama', 'telepon', 'pesan', 'titik', 'lokasi', 'foto', 'jenis', 'status', 'saran',
        'tgl_diproses', 'tgl_selesai_proses', 'edited_by', 'consent_at', 'read_at', 'read_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
            'read_at' => 'datetime',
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

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function scopeRead(Builder $query): Builder
    {
        return $query->whereNotNull('read_at');
    }

    public function isUnread(): bool
    {
        return is_null($this->read_at);
    }

    public function markAsRead(?string $readerName = null): bool
    {
        if (! $this->isUnread()) {
            return false;
        }

        return $this->update([
            'read_at' => now(),
            'read_by' => $readerName,
        ]);
    }

    public function markAsUnread(): bool
    {
        return $this->update([
            'read_at' => null,
            'read_by' => null,
        ]);
    }
}
