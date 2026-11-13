<?php

namespace App\Livewire;

use App\Models\Jukir;
use App\Models\Korlap;
use App\Models\Lokasi;
use App\Models\Merchant;
use App\Models\PajakParkir;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class GlobalSearch extends Component
{
    public bool $isOpen = false;

    public string $query = '';

    public int $selectedIndex = 0;

    #[On('open-global-search')]
    public function openModal(): void
    {
        $this->isOpen = true;
        $this->query = '';
        $this->selectedIndex = 0;
        $this->dispatch('search-results-updated');
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
        $this->query = '';
    }

    public function updatedQuery(): void
    {
        $this->selectedIndex = 0;
        $this->dispatch('search-results-updated');
    }

    protected function getNavigationShortcuts(): array
    {
        $user = Auth::user();
        $role = $user ? $user->role : 'user';

        $items = [
            // Utama
            [
                'title' => 'Dashboard Utama',
                'category' => 'Menu Utama',
                'url' => route('dashboard'),
                'icon' => 'home',
                'keywords' => 'beranda home ringkasan statistik capaian target apbd',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Notifikasi Sistem',
                'category' => 'Menu Utama',
                'url' => route('notifikasi'),
                'icon' => 'bell',
                'keywords' => 'pemberitahuan alert pesan info update',
                'roles' => ['admin', 'user', 'korlap'],
            ],

            // Laporan & Analisa
            [
                'title' => 'Deteksi Anomali Setoran',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.anomali'),
                'icon' => 'warning',
                'keywords' => 'anomali setoran risiko drop berhenti bayar fraud peringatan',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Peringkat & Skor Kepatuhan Jukir',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.skor'),
                'icon' => 'badge',
                'keywords' => 'skor kepatuhan peringkat leaderboard badge tier platinum gold silver ranking jukir patuh',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Peta GIS Analisa Wilayah',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.peta'),
                'icon' => 'map',
                'keywords' => 'peta gis spasial heatmap sebaran zonasi koordinat peta analisa',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa Tahunan Korlap',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.tahun'),
                'icon' => 'chart',
                'keywords' => 'analisa tahunan rekap tahunan korlap per tahun tahun',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa Bulanan Korlap',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.bulan'),
                'icon' => 'chart',
                'keywords' => 'analisa bulanan rekap bulan korlap per bulan',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa Mingguan Korlap',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.minggu'),
                'icon' => 'chart',
                'keywords' => 'analisa mingguan rekap minggu korlap per minggu',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa Harian',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.harian'),
                'icon' => 'chart',
                'keywords' => 'analisa harian transaksi harian per hari',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa Jukir per Korlap',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.jukir'),
                'icon' => 'chart',
                'keywords' => 'analisa jukir korlap evaluasi jukir kinerja juru parkir',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa Potensi Retribusi',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.potensi'),
                'icon' => 'chart',
                'keywords' => 'analisa potensi uji petik target potensi pendapatan',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa Rekap Titik Parkir',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.titik'),
                'icon' => 'chart',
                'keywords' => 'analisa titik rekap titik sebaran lokasi',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa Rekap Kategori',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.kategori'),
                'icon' => 'chart',
                'keywords' => 'analisa kategori rekap tju tkp pasar taman pelataran toko',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa Data Historis',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.historis'),
                'icon' => 'chart',
                'keywords' => 'analisa historis data historis riwayat tahun lalu capaian parkir',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa Total & Kepatuhan Jukir',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.total-jukir'),
                'icon' => 'chart',
                'keywords' => 'analisa total jukir kepatuhan skor jukir badge tier rekap jumlah jukir aktif non aktif',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Analisa QRIS Masyarakat',
                'category' => 'Laporan & Analisa',
                'url' => route('analisa.qris'),
                'icon' => 'qr',
                'keywords' => 'analisa qris masyarakat adopsi non tunai penetrasi qris',
                'roles' => ['admin', 'user', 'korlap'],
            ],

            // Data Parkir (Master Data)
            [
                'title' => 'Data Titik Lokasi Parkir',
                'category' => 'Data Parkir',
                'url' => route('lokasi.index'),
                'icon' => 'location',
                'keywords' => 'titik lokasi parkir master lokasi jalan alamat kecamatan kelurahan',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Data Juru Parkir (Jukir)',
                'category' => 'Data Parkir',
                'url' => route('jukir.index'),
                'icon' => 'users',
                'keywords' => 'juru parkir jukir master jukir petugas parkir biodata jukir',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Data Koordinator Lapangan (Korlap)',
                'category' => 'Data Parkir',
                'url' => route('korlap.index'),
                'icon' => 'user-check',
                'keywords' => 'korlap koordinator lapangan pengawas wilayah',
                'roles' => ['admin', 'user'],
            ],
            [
                'title' => 'Data Merchant QRIS',
                'category' => 'Data Parkir',
                'url' => route('merchant'),
                'icon' => 'qr',
                'keywords' => 'merchant qris nmid vendor bank bpd ntb qris jukir',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Pajak Parkir (Bappenda)',
                'category' => 'Data Parkir',
                'url' => route('pajak-parkir.index'),
                'icon' => 'receipt',
                'keywords' => 'pajak parkir bappenda objek pajak gedung mall hotel swalayan',
                'roles' => ['admin', 'user'],
            ],

            // Transaksi & Retribusi
            [
                'title' => 'Transaksi Tunai',
                'category' => 'Transaksi Retribusi',
                'url' => route('tunai'),
                'icon' => 'cash',
                'keywords' => 'tunai kasir setoran manual kwitansi fisik',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Transaksi Non-Tunai QRIS',
                'category' => 'Transaksi Retribusi',
                'url' => route('non_tunai.index'),
                'icon' => 'qr',
                'keywords' => 'non tunai qris digital transfer pembayaran nmid mutasi',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Parkir Berlangganan',
                'category' => 'Transaksi Retribusi',
                'url' => route('berlangganan'),
                'icon' => 'car',
                'keywords' => 'berlangganan stiker bulanan tahunan parkir langganan nopol',
                'roles' => ['admin', 'user'],
            ],
            [
                'title' => 'Parkir Insidentil',
                'category' => 'Transaksi Retribusi',
                'url' => route('insidentil.index'),
                'icon' => 'cash',
                'keywords' => 'insidentil acara event konser bazar pameran temporer',
                'roles' => ['admin', 'user'],
            ],

            // Administrasi & Pengawasan
            [
                'title' => 'Surat Peringatan & Klarifikasi',
                'category' => 'Administrasi & Pengawasan',
                'url' => route('peringatan.index'),
                'icon' => 'mail',
                'keywords' => 'surat peringatan sp teguran klarifikasi penindakan disiplin',
                'roles' => ['admin', 'user'],
            ],
            [
                'title' => 'Layanan Pengaduan Masyarakat',
                'category' => 'Administrasi & Pengawasan',
                'url' => route('pengaduan'),
                'icon' => 'chat',
                'keywords' => 'pengaduan keluhan lapor masyarakat komplain laporan',
                'roles' => ['admin', 'user'],
            ],
            [
                'title' => 'Lomba Juru Parkir Teladan',
                'category' => 'Administrasi & Pengawasan',
                'url' => route('lomba'),
                'icon' => 'badge',
                'keywords' => 'lomba jukir teladan kompetisi apresiasi penghargaan',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Manajemen Pengguna (Users)',
                'category' => 'Administrasi & Pengawasan',
                'url' => route('users'),
                'icon' => 'users',
                'keywords' => 'users pengguna akun role admin operator password hak akses',
                'roles' => ['admin'],
            ],
            [
                'title' => 'Galeri Foto Kegiatan',
                'category' => 'Administrasi & Pengawasan',
                'url' => route('gallery'),
                'icon' => 'home',
                'keywords' => 'galeri foto dokumentasi kegiatan lapangan penertiban',
                'roles' => ['admin', 'user', 'korlap'],
            ],
            [
                'title' => 'Panduan Teknis Aplikasi',
                'category' => 'Bantuan',
                'url' => route('panduan'),
                'icon' => 'book',
                'keywords' => 'panduan manual petunjuk cara pakai dokumentasi bantuan help faq',
                'roles' => ['admin', 'user', 'korlap'],
            ],
        ];

        return array_values(array_filter($items, fn ($i) => in_array($role, $i['roles'])));
    }

    public function render()
    {
        $q = trim($this->query);
        $results = [];

        // 1. Navigation items (Smart Keyword & Fuzzy matching)
        $navs = $this->getNavigationShortcuts();
        if ($q !== '') {
            $searchTerms = strtolower($q);
            $matchedNavs = array_values(array_filter($navs, function ($n) use ($searchTerms) {
                $haystack = strtolower(
                    ($n['title'] ?? '').' '.
                    ($n['category'] ?? '').' '.
                    ($n['keywords'] ?? '')
                );

                // Check exact substring or all words matching
                if (str_contains($haystack, $searchTerms)) {
                    return true;
                }

                $words = array_filter(explode(' ', $searchTerms));
                foreach ($words as $w) {
                    if (! str_contains($haystack, $w)) {
                        return false;
                    }
                }

                return ! empty($words);
            }));

            if (! empty($matchedNavs)) {
                $results['Navigasi Menu'] = array_slice($matchedNavs, 0, 8);
            }
        } else {
            // When empty query, show top recommended shortcuts
            $results['Akses Cepat'] = array_slice($navs, 0, 6);
        }

        if ($q !== '' && strlen($q) >= 2) {
            // 2. Jukir Search (Excluding NIK and Phone for privacy/PDP)
            $jukirs = Jukir::with('lokasi')
                ->where('nama_jukir', 'like', "%{$q}%")
                ->orWhere('kode_jukir', 'like', "%{$q}%")
                ->limit(5)
                ->get()
                ->map(fn ($j) => [
                    'title' => $j->nama_jukir,
                    'subtitle' => ($j->kode_jukir ?: 'Non-Tunai').' • '.($j->lokasi->titik_parkir ?? '-'),
                    'url' => url("admin/jukir/{$j->id}"),
                    'badge' => $j->status,
                    'icon' => 'user',
                ])
                ->all();

            if (! empty($jukirs)) {
                $results['Juru Parkir'] = $jukirs;
            }

            // 3. Titik Lokasi Parkir Search
            $lokasis = Lokasi::with('area')
                ->where('titik_parkir', 'like', "%{$q}%")
                ->orWhere('lokasi_parkir', 'like', "%{$q}%")
                ->limit(4)
                ->get()
                ->map(fn ($l) => [
                    'title' => $l->titik_parkir,
                    'subtitle' => ($l->lokasi_parkir ?: '-').' ('.($l->area->Kecamatan ?? '-').')',
                    'url' => url("admin/lokasi/{$l->id}"),
                    'badge' => 'Titik Parkir',
                    'icon' => 'location',
                ])
                ->all();

            if (! empty($lokasis)) {
                $results['Titik Lokasi'] = $lokasis;
            }

            // 4. Korlap Search
            $korlaps = Korlap::where('nama', 'like', "%{$q}%")
                ->limit(3)
                ->get()
                ->map(fn ($k) => [
                    'title' => $k->nama,
                    'subtitle' => 'Wilayah: '.($k->wilayah ?: '-'),
                    'url' => url("admin/korlap/{$k->id}"),
                    'badge' => 'Korlap',
                    'icon' => 'user-check',
                ])
                ->all();

            if (! empty($korlaps)) {
                $results['Koordinator Lapangan'] = $korlaps;
            }

            // 5. Merchant QRIS Search
            $merchants = Merchant::where('merchant_name', 'like', "%{$q}%")
                ->orWhere('nmid', 'like', "%{$q}%")
                ->limit(3)
                ->get()
                ->map(fn ($m) => [
                    'title' => $m->merchant_name,
                    'subtitle' => 'NMID: '.($m->nmid ?: '-').' • Vendor: '.($m->vendor ?: '-'),
                    'url' => url("admin/non_tunai/{$m->id}"),
                    'badge' => 'QRIS',
                    'icon' => 'qr',
                ])
                ->all();

            if (! empty($merchants)) {
                $results['Merchant QRIS'] = $merchants;
            }

            // 6. Pajak Parkir Search
            $pajaks = PajakParkir::where('nama_objek', 'like', "%{$q}%")
                ->orWhere('alamat_objek', 'like', "%{$q}%")
                ->limit(3)
                ->get()
                ->map(fn ($p) => [
                    'title' => $p->nama_objek,
                    'subtitle' => ($p->jenis_usaha ?: 'Pajak Parkir').' • '.($p->alamat_objek ?: '-'),
                    'url' => url("admin/pajak_parkir/{$p->id}"),
                    'badge' => 'Pajak',
                    'icon' => 'receipt',
                ])
                ->all();

            if (! empty($pajaks)) {
                $results['Pajak Parkir Bappenda'] = $pajaks;
            }
        }

        return view('livewire.global-search', [
            'results' => $results,
        ]);
    }
}
