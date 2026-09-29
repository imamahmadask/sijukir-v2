<?php

namespace App\Http\Controllers;

use App\Models\Jukir;
use App\Models\Lokasi;
use App\Models\PajakParkir;
use App\Models\Pengaduan;
use App\Models\SummaryMonth;
use App\Models\Target;
use App\Models\TransNonTunai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class WelcomeController extends Controller
{
    public function index()
    {
        $tahun = date('Y');
        $endOfYear = $tahun.'-12-31';

        $data = Cache::remember("welcome_homepage_data_{$tahun}", now()->addMinutes(30), function () use ($tahun, $endOfYear) {
            $loc = Lokasi::with(['kelurahan:id,kelurahan,area_id', 'area:id,Kecamatan'])
                ->select('id', 'slug', 'titik_parkir', 'kord_lat', 'kord_long', 'lokasi_parkir', 'jenis_lokasi', 'waktu_pelayanan', 'status', 'kelurahan_id', 'area_id')
                ->whereHas('jukir', function ($query) {
                    $query->where('ket_jukir', '!=', 'Non Active');
                })->orderBy('titik_parkir')->get()->toArray();

            $pajakParkir = PajakParkir::select('id', 'nama_objek', 'alamat_objek', 'kecamatan', 'latitude', 'longitude')
                ->get()
                ->toArray();

            $jukirStats = Jukir::where('tgl_perjanjian', '<=', $endOfYear)
                ->where('ket_jukir', '!=', 'Non Active')
                ->selectRaw('COUNT(id) as total_jukir, COALESCE(SUM(IF(uji_petik > 0, uji_petik, potensi_harian)), 0) as total_potensi')
                ->first();

            $lokasiCount = Lokasi::whereHas('jukir', function ($query) {
                $query->where('ket_jukir', '!=', 'Non Active');
            })->where('tgl_registrasi', '<=', $endOfYear)->count('id');

            $nonTunaiCount = TransNonTunai::where('tahun', '<=', $tahun)
                ->where('status', 'SUCCEED')
                ->count();

            $dashboard = [
                'non_tunai' => $nonTunaiCount,
                'jukir' => (int) ($jukirStats->total_jukir ?? 0),
                'lokasi' => $lokasiCount,
                'potensi' => (float) ($jukirStats->total_potensi ?? 0),
            ];

            $targets = Target::where('tahun', $tahun)->first();
            if ($targets) {
                $ditangguhkan_sebelum = $targets->penangguhan_year_before ?? 0;
                $ditangguhkan_setelah = $targets->penangguhan_year_after ?? 0;
                $total = $targets->pencapaian + $ditangguhkan_sebelum - $ditangguhkan_setelah;
                $targetVal = $targets->target ?: 1;
                $persentase = ($total / $targetVal) * 100;
            } else {
                $ditangguhkan_sebelum = 0;
                $ditangguhkan_setelah = 0;
                $total = 0;
                $persentase = 0;
                $targets = (object) [
                    'target' => 0,
                    'pencapaian' => 0,
                    'penangguhan_year_before' => 0,
                    'penangguhan_year_after' => 0,
                    'potensi' => 0,
                    'selisih' => 0,
                    'persentase' => 0,
                ];
            }

            $pendapatan = SummaryMonth::select('tahun', 'bulan', 'total', 'max_createdAt')
                ->where('tahun', $tahun)
                ->get();
            $max_update = SummaryMonth::orderBy('max_createdAt', 'DESC')->value('max_createdAt');

            return [
                'loc' => $loc,
                'pajakParkir' => $pajakParkir,
                'dashboard' => $dashboard,
                'pendapatan' => $pendapatan,
                'targets' => $targets,
                'ditangguhkan_sebelum' => $ditangguhkan_sebelum,
                'ditangguhkan_setelah' => $ditangguhkan_setelah,
                'total' => $total,
                'persentase' => $persentase,
                'max_update' => $max_update,
            ];
        });

        return view('layouts.welcome', $data);
    }

    public function detail($slug)
    {
        $data = Lokasi::with([
            'jukir' => function ($query) {
                $query->select('id', 'lokasi_id', 'nama_jukir', 'ket_jukir', 'tgl_perjanjian', 'jml_hari_kerja', 'hari_libur', 'waktu_kerja', 'foto')
                    ->where('ket_jukir', '!=', 'Non Active')
                    ->with('jukir_pembantu:id,jukir_id,nama,foto');
            },
            'kelurahan:id,kelurahan,area_id',
            'area:id,Kecamatan',
        ])
            ->whereHas('jukir', function ($query) {
                $query->where('ket_jukir', '!=', 'Non Active');
            })
            ->where('slug', $slug)
            ->firstOrFail();

        $kordinat = [
            0 => $data->kord_lat,
            1 => $data->kord_long,
            2 => $data->titik_parkir,
            3 => $data->lokasi_parkir,
            4 => $data->google_maps,
        ];

        return view('guest.detail', ['data' => $data, 'kordinat' => $kordinat]);
    }

    public function privacyPolicy()
    {
        return view('guest.privacy-policy');
    }

    public function addPengaduan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'required|numeric|digits_between:8,16',
            'titik' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'pesan' => 'required|string|max:2000',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'persetujuan_pdp' => 'accepted',
        ], [
            'persetujuan_pdp.accepted' => 'Anda wajib menyetujui Kebijakan Privasi & Pelindungan Data Pribadi sebelum mengirim pengaduan.',
        ]);

        $fotoPath = '-';

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $fotoPath = $request->file('foto')->store('foto_pengaduan', 'local');
        }

        Pengaduan::create([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'titik' => $request->titik,
            'lokasi' => $request->lokasi,
            'jenis' => $request->jenis,
            'pesan' => $request->pesan,
            'foto' => $fotoPath,
            'consent_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengaduan anda berhasil dikirimkan!');
    }
}
