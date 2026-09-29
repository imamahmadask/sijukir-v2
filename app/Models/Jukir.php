<?php

namespace App\Models;

use App\Casts\SafeEncryptedString;
use App\Http\Controllers\PrivateDocumentController;
use App\Models\Concerns\LogsPdpActivity;
use App\Support\PdpMasker;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Jukir extends Model
{
    use HasFactory, LogsPdpActivity;

    protected $table = 'jukirs';

    protected $fillable = [
        'kode_jukir', 'nik_jukir', 'nik_hash', 'nama_jukir', 'tempat_lahir', 'tgl_lahir', 'alamat',
        'kel_alamat', 'kec_alamat', 'telepon', 'agama', 'jenis_jukir', 'status', 'foto',
        'lokasi_id', 'document', 'merchant_id', 'jenis_kelamin', 'no_perjanjian', 'tgl_perjanjian',
        'tgl_akhir_perjanjian', 'potensi_harian', 'ket_jukir', 'tgl_terbit_qr', 'hari_libur', 'jml_hari_kerja',
        'waktu_kerja', 'area_id', 'hari_kerja_bulan', 'kab_kota_alamat', 'uji_petik', 'tgl_pkh_upl', 'potensi_bulanan',
        'potensi_bulanan_upl', 'tgl_nonactive', 'old_merchant_id', 'is_migration',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nik_jukir' => SafeEncryptedString::class,
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Jukir $jukir): void {
            if (! empty($jukir->nik_jukir)) {
                $jukir->nik_hash = PdpMasker::hashIdentifier($jukir->nik_jukir);
            }
        });

        static::deleting(function (Jukir $jukir): void {
            PrivateDocumentController::deleteStoredFile($jukir->document);
            PrivateDocumentController::deleteStoredFile($jukir->foto);
        });
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function jukir_pembantu()
    {
        return $this->hasMany(Jukir_Pembantu::class);
    }

    public function trans_tunai()
    {
        return $this->hasMany(TransaksiTunai::class);
    }

    public function trans_non_tunai()
    {
        return $this->hasMany(TransNonTunai::class);
    }

    public function notifikasi()
    {
        return $this->hasMany(ReceiveNotifApi::class);
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id');
    }

    public function oldMerchant()
    {
        return $this->belongsTo(Merchant::class, 'old_merchant_id');
    }

    public function historiMerchant()
    {
        return $this->hasOne(HistoriMerchant::class);
    }

    public function histori_Jukir()
    {
        return $this->hasMany(HistoriJukir::class)->orderBy('tgl_histori', 'Desc');
    }

    public function summaryJukir()
    {
        return $this->hasOne(SummaryJukir::class);
    }

    public function summaryJukirMonth()
    {
        return $this->hasMany(SummaryJukirMonth::class);
    }

    public function suratPeringatan()
    {
        return $this->hasMany(SuratPeringatan::class);
    }

    public function suratKlarifikasi()
    {
        return $this->hasMany(SuratKlarifikasi::class);
    }

    public function bayarKurangSetor()
    {
        return $this->hasMany(KurangSetor::class);
    }

    public function korlap()
    {
        return $this->belongsTo(Korlap::class, 'korlap_id');
    }

    // public static function boot() {
    //     parent::boot();
    //     self::deleting(function($jukir) { // before delete() method call this
    //          $jukir->trans_tunai()->each(function($trans_tunai) {
    //             $trans_tunai->delete(); // <-- direct deletion
    //          });
    //          $jukir->trans_non_tunai()->each(function($trans_non_tunai) {
    //             $trans_non_tunai->delete(); // <-- direct deletion
    //          });
    //     });
    // }

    public function totalSetoran()
    {
        return $this->totalTunai() + $this->totalNonTunai();
    }

    public function totalTap()
    {
        if ($this->status == 'Non-Tunai') {
            $total_tap = $this->merchant->trans_non_tunai()->where('status', 'SUCCEED')->count('id');
        } else {
            $total_tap = 0;
        }

        return $total_tap;
    }

    public function totalNonTunai()
    {
        if ($this->status == 'Non-Tunai') {
            $non_tunai = $this->merchant->trans_non_tunai()->where('status', 'SUCCEED')->sum('total_nilai');
        } else {
            $non_tunai = 0;
        }

        return $non_tunai;
    }

    public function totalTunai()
    {
        $tunai = $this->trans_tunai()->sum('jumlah_transaksi');

        return $tunai;
    }

    public function totalHariLibur()
    {
        return $this->histori_Jukir->sum('jml_hari_libur');
    }

    public function totalKompensasi()
    {
        return $this->histori_Jukir->sum('kompensasi');
    }

    public function jmlHariLibur($year)
    {
        return $this->histori_Jukir->where('tahun_libur', $year)->sum('jml_hari_libur');
    }

    public function jmlKompensasi($year)
    {
        return $this->histori_Jukir->where('tahun_libur', $year)->sum('kompensasi');
    }

    public function jmlKompensasiMonth($month, $year)
    {
        return $this->histori_Jukir->where('tahun_libur', $year)->where('bulan_libur', $month)->sum('kompensasi');
    }

    public function jmlBayarKurangSetor($year)
    {
        return $this->bayarKurangSetor->where('tahun', $year)->sum('jumlah');
    }

    public function jmlBayarKurangSetorAll()
    {
        return $this->bayarKurangSetor->sum('jumlah');
    }

    public function getFotoUrlAttribute(): string
    {
        if (! empty($this->foto) && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/'.$this->foto);
        }

        return asset('img/noimage.jpg');
    }

    public function hasFoto(): bool
    {
        return ! empty($this->foto) && Storage::disk('public')->exists($this->foto);
    }
}
