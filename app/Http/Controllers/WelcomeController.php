<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Jukir;
use App\Models\Korlap;
use App\Models\Lokasi;
use App\Models\Merchant;
use App\Models\PajakParkir;
use App\Models\Pengaduan;
use App\Models\SummaryMonth;
use App\Models\Target;
use App\Models\TransNonTunai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class WelcomeController extends Controller
{
    public function index()
    {
        $tahun = date('Y');
        $endOfYear = $tahun.'-12-31';

        $data = Cache::remember("welcome_homepage_v2_{$tahun}", now()->addMinutes(30), function () use ($tahun, $endOfYear) {
            $jukirStats = Jukir::where('tgl_perjanjian', '<=', $endOfYear)
                ->where('ket_jukir', '!=', 'Non Active')
                ->selectRaw('COUNT(id) as total_jukir, COALESCE(SUM(IF(uji_petik > 0, uji_petik, potensi_harian)), 0) as total_potensi')
                ->first();

            $lokasiQuery = Lokasi::whereHas('jukir', function ($query) {
                $query->where('ket_jukir', '!=', 'Non Active');
            })->where('tgl_registrasi', '<=', $endOfYear);

            $lokasiCount = (clone $lokasiQuery)->count('id');
            $tjuCount = (clone $lokasiQuery)->where('jenis_lokasi', 'TJU')->count('id');
            $tkpCount = (clone $lokasiQuery)->where('jenis_lokasi', 'TKP')->count('id');
            $korlapCount = Korlap::count('id');
            $merchantCount = Merchant::count('id');
            $kecamatanCount = Area::count('id');
            $kecamatanList = Area::orderBy('Kecamatan')->pluck('Kecamatan')->toArray();

            $nonTunaiCount = TransNonTunai::where('tahun', '<=', $tahun)
                ->where('status', 'SUCCEED')
                ->count();

            $dashboard = [
                'non_tunai' => $nonTunaiCount,
                'jukir' => (int) ($jukirStats->total_jukir ?? 0),
                'lokasi' => $lokasiCount,
                'tju' => $tjuCount,
                'tkp' => $tkpCount,
                'tju_percent' => $lokasiCount > 0 ? round(($tjuCount / $lokasiCount) * 100, 1) : 0,
                'tkp_percent' => $lokasiCount > 0 ? round(($tkpCount / $lokasiCount) * 100, 1) : 0,
                'korlap' => $korlapCount,
                'merchant' => $merchantCount,
                'potensi' => (float) ($jukirStats->total_potensi ?? 0),
                'kecamatan' => $kecamatanCount,
                'kecamatan_list' => $kecamatanList,
            ];

            $targetModel = Target::where('tahun', $tahun)->first();
            if ($targetModel) {
                $ditangguhkan_sebelum = (float) ($targetModel->penangguhan_year_before ?? 0);
                $ditangguhkan_setelah = (float) ($targetModel->penangguhan_year_after ?? 0);
                $total = (float) $targetModel->pencapaian + $ditangguhkan_sebelum - $ditangguhkan_setelah;
                $targetVal = (float) ($targetModel->target ?: 1);
                $persentase = ($total / $targetVal) * 100;
                $targetNominal = (float) $targetModel->target;
                $pencapaianNominal = (float) $targetModel->pencapaian;
            } else {
                $ditangguhkan_sebelum = 0;
                $ditangguhkan_setelah = 0;
                $total = 0;
                $persentase = 0;
                $targetNominal = 0;
                $pencapaianNominal = 0;
            }

            $pendapatanRows = SummaryMonth::select('tahun', 'bulan', 'total', 'max_createdAt')
                ->where('tahun', $tahun)
                ->orderBy('bulan')
                ->get();
            $max_update = SummaryMonth::orderBy('max_createdAt', 'DESC')->value('max_createdAt');

            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ];

            $monthlyChart = $pendapatanRows->map(function ($item) use ($namaBulan) {
                $bulanNum = (int) $item->bulan;

                return [
                    'name' => $namaBulan[$bulanNum] ?? "Bulan {$bulanNum}",
                    'total' => (float) $item->total,
                ];
            })->values()->toArray();

            $pendapatanData = $pendapatanRows->map(function ($item) {
                return [
                    'tahun' => (int) $item->tahun,
                    'bulan' => (string) $item->bulan,
                    'total' => (float) $item->total,
                    'max_createdAt' => $item->max_createdAt,
                ];
            })->values()->toArray();

            return [
                'dashboard' => $dashboard,
                'pendapatan' => $pendapatanData,
                'monthlyChart' => $monthlyChart,
                'targetNominal' => $targetNominal,
                'targetPencapaian' => $pencapaianNominal,
                'ditangguhkan_sebelum' => $ditangguhkan_sebelum,
                'ditangguhkan_setelah' => $ditangguhkan_setelah,
                'total' => $total,
                'persentase' => $persentase,
                'max_update' => $max_update,
            ];
        });

        $data['targets'] = (object) [
            'target' => $data['targetNominal'] ?? 0,
            'pencapaian' => $data['targetPencapaian'] ?? 0,
            'penangguhan_year_before' => $data['ditangguhkan_sebelum'] ?? 0,
            'penangguhan_year_after' => $data['ditangguhkan_setelah'] ?? 0,
            'total' => $data['total'] ?? 0,
            'persentase' => $data['persentase'] ?? 0,
        ];

        $data['pendapatan'] = collect($data['pendapatan'] ?? [])->map(fn ($p) => (object) $p);

        return view('layouts.welcome', $data);
    }

    public function mapData(Request $request): Response
    {
        $tahun = date('Y');
        $payload = Cache::remember("welcome_map_data_{$tahun}", now()->addMinutes(30), function (): array {
            $loc = Lokasi::with(['kelurahan:id,kelurahan', 'area:id,Kecamatan'])
                ->select('id', 'slug', 'titik_parkir', 'kord_lat', 'kord_long', 'lokasi_parkir', 'jenis_lokasi', 'waktu_pelayanan', 'status', 'kelurahan_id', 'area_id')
                ->whereHas('jukir', function ($query) {
                    $query->where('ket_jukir', '!=', 'Non Active');
                })
                ->orderBy('titik_parkir')
                ->get()
                ->map(function (Lokasi $l): array {
                    $nameLower = strtolower(($l->titik_parkir ?? '').' '.($l->lokasi_parkir ?? ''));
                    $categoryTag = 'Tepi Jalan Umum';
                    if ($l->jenis_lokasi === 'TKP') {
                        if (str_contains($nameLower, 'pasar')) {
                            $categoryTag = 'Pasar (TKP)';
                        } elseif (str_contains($nameLower, 'taman') || str_contains($nameLower, 'pantai') || str_contains($nameLower, 'lapangan')) {
                            $categoryTag = 'Taman & Wisata (TKP)';
                        } else {
                            $categoryTag = 'TKP Khusus/Pelataran';
                        }
                    } else {
                        if (str_contains($nameLower, 'toko') || str_contains($nameLower, 'mart') || str_contains($nameLower, 'shop') || str_contains($nameLower, 'kios')) {
                            $categoryTag = 'Pertokoan (TJU)';
                        } else {
                            $categoryTag = 'Tepi Jalan Umum';
                        }
                    }

                    return [
                        'slug' => $l->slug,
                        'titik_parkir' => $l->titik_parkir,
                        'kord_lat' => is_numeric($l->kord_lat) ? round((float) $l->kord_lat, 6) : $l->kord_lat,
                        'kord_long' => is_numeric($l->kord_long) ? round((float) $l->kord_long, 6) : $l->kord_long,
                        'lokasi_parkir' => $l->lokasi_parkir,
                        'jenis_lokasi' => $l->jenis_lokasi,
                        'category_tag' => $categoryTag,
                        'waktu_pelayanan' => $l->waktu_pelayanan,
                        'status' => $l->status,
                        'kelurahan' => ['kelurahan' => $l->kelurahan->kelurahan ?? '-'],
                        'area' => ['Kecamatan' => $l->area->Kecamatan ?? '-'],
                    ];
                })
                ->values()
                ->all();

            $pajakParkir = PajakParkir::select('nama_objek', 'alamat_objek', 'kecamatan', 'latitude', 'longitude')
                ->get()
                ->toArray();

            return [
                'loc' => $loc,
                'pajakParkir' => $pajakParkir,
            ];
        });

        $etag = '"'.md5(json_encode($payload)).'"';
        if ($request->headers->get('If-None-Match') === $etag) {
            return response()->noContent(304, [
                'ETag' => $etag,
                'Cache-Control' => 'public, max-age=1800',
            ]);
        }

        return response()->json($payload)
            ->setEtag($etag)
            ->setPublic()
            ->setMaxAge(1800);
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
