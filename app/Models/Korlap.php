<?php

namespace App\Models;

use App\Casts\SafeEncryptedString;
use App\Http\Controllers\PrivateDocumentController;
use App\Models\Concerns\LogsPdpActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Korlap extends Model
{
    use HasFactory, LogsPdpActivity;

    protected $table = 'korlaps';

    protected $fillable = [
        'nama', 'nik', 'alamat', 'telepon', 'status', 'foto', 'created_by', 'edited_by',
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
        static::deleting(function (Korlap $korlap): void {
            PrivateDocumentController::deleteStoredFile($korlap->foto);
        });
    }

    public function lokasi()
    {
        return $this->hasMany(Lokasi::class);
    }

    public function potensi()
    {
        return $this->hasMany(PotensiTitik::class);
    }

    public function SummaryLombaKorlap()
    {
        return $this->hasMany(SummaryLombaKorlap::class);
    }

    public function summaryKorlap()
    {
        return $this->hasMany(SummaryKorlap::class);
    }

    public function summaryKorlap2()
    {
        return $this->hasMany(SummaryKorlap2::class);
    }

    public function jukirs()
    {
        return $this->hasManyThrough(Jukir::class, Lokasi::class, 'korlap_id', 'lokasi_id', 'id', 'id');
    }

    public function getArea()
    {
        $area = DB::table('lokasis')->select('areas.Kecamatan as Area')
            ->where('lokasis.korlap_id', $this->id)
            ->join('areas', 'areas.id', '=', 'lokasis.area_id')
            ->groupBy('area_id')->get();

        return json_decode($area);
    }

    public function getSetoran()
    {
        $total = DB::table('jukirs')->where('lokasis.korlap_id', $this->id)
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->join('summary_jukir_month', 'jukirs.id', '=', 'summary_jukir_month.jukir_id')
            ->sum('summary_jukir_month.total');

        return $total;
    }

    public function getLokasi()
    {
        $lokasi = Lokasi::with(['korlap', 'area', 'kelurahan'])
            ->with('jukir', function ($query) {
                $query->with('merchant');
            })
            ->where('korlap_id', $this->id)
            ->get();

        return $lokasi;
    }

    public function getJumlahLokasi()
    {
        $jml = Lokasi::where('korlap_id', $this->id)
            ->count('id');

        return $jml;
    }

    public function getJumlahJukir()
    {
        $jml = Lokasi::withCount(['jukir' => function ($query) {
            $query->where('ket_jukir', 'Active');
        }])
            ->where('korlap_id', $this->id)
            ->get();

        return $jml->sum('jukir_count');
    }

    public function getJumlahPotensi()
    {
        $jml = DB::table('jukirs')->where('lokasis.korlap_id', $this->id)
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->sum('jukirs.potensi_bulanan');

        return $jml;
    }
}
