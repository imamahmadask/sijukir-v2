<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardReportController;
use App\Http\Controllers\PrivateDocumentController;
use App\Http\Controllers\WelcomeController;
use App\Livewire\Analisa\AnalisaDataHistoris;
use App\Livewire\Analisa\AnalisaDataHistorisDetail;
use App\Livewire\Analisa\AnalisaHarian;
use App\Livewire\Analisa\AnalisaJukirPerKorlap;
use App\Livewire\Analisa\AnalisaKorlapMingguan;
use App\Livewire\Analisa\AnalisaKorlapWithPotensi;
use App\Livewire\Analisa\AnalisaRekapKategori;
use App\Livewire\Analisa\AnalisaRekapKorlapBulan;
use App\Livewire\Analisa\AnalisaRekapKorlapTahun;
use App\Livewire\Analisa\AnalisaTotalJukir;
use App\Livewire\Analisa\DeteksiAnomali;
use App\Livewire\Analisa\PetaAnalisa;
use App\Livewire\Analisa\WidgetChartQrisMasyarakat;
use App\Livewire\Berlangganan\BerlanggananIndex;
use App\Livewire\DashboardIndex;
use App\Livewire\Gallery\GalleryIndex;
use App\Livewire\Insidentil\InsidentilDetail;
use App\Livewire\Insidentil\InsidentilIndex;
use App\Livewire\Jukir\JukirDetail;
use App\Livewire\Jukir\JukirIndex;
use App\Livewire\Klarifikasi\KlarifikasiDetail;
use App\Livewire\Klarifikasi\KlarifikasiIndex;
use App\Livewire\Korlap\KorlapDetail;
use App\Livewire\Korlap\KorlapIndex;
use App\Livewire\Lokasi\LokasiDetail;
use App\Livewire\Lokasi\LokasiIndex;
use App\Livewire\Lomba\Dashboard as LombaDashboard;
use App\Livewire\Merchant\MerchantIndex;
use App\Livewire\NonTunai\NonTunaiDetail;
use App\Livewire\NonTunai\NonTunaiIndex;
use App\Livewire\Notifikasi\NotifikasiIndex;
use App\Livewire\PajakParkir\PajakParkirCreate;
use App\Livewire\PajakParkir\PajakParkirDetail;
use App\Livewire\PajakParkir\PajakParkirEdit;
use App\Livewire\PajakParkir\PajakParkirIndex;
use App\Livewire\PanduanTeknis;
use App\Livewire\Pengaduan\PengaduanIndex;
use App\Livewire\Potensi\PotensiIndex;
use App\Livewire\Rekap\TitikParkir;
use App\Livewire\Tunai\TunaiIndex;
use App\Livewire\Users\UsersIndex;
use Illuminate\Support\Facades\Route;

// Public / Guest Routes
Route::get('/', [WelcomeController::class, 'index'])->name('home');
Route::get('guest/map-data', [WelcomeController::class, 'mapData'])->name('guest.map-data');
Route::get('guest/titik/{slug}', [WelcomeController::class, 'detail'])->name('detailTitik');
Route::post('add-pengaduan', [WelcomeController::class, 'addPengaduan'])->middleware('throttle:pengaduan')->name('addPengaduan');
Route::view('guest/gallery', 'guest.gallery')->name('guestGallery');
Route::get('kebijakan-privasi', [WelcomeController::class, 'privacyPolicy'])->name('privacy.policy');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes: Admin & User (Staff)
Route::group(['middleware' => ['auth', 'role:admin,user']], function () {
    Route::redirect('admin/registrasi-lokasi', '/admin/lokasi')->name('registrasi-lokasi');
    Route::get('admin/merchant', MerchantIndex::class)->name('merchant');
    Route::get('admin/berlangganan', BerlanggananIndex::class)->name('berlangganan');
    Route::get('admin/insidentil', InsidentilIndex::class)->name('insidentil.index');

    Route::get('admin/insidentil/{insidentil}', InsidentilDetail::class)->name('insidentil.detail');
    Route::get('admin/insidentil/print/{insidentil}', [InsidentilIndex::class, 'printInsidentil']);
    Route::get('admin/tunai/print/{tunai}', [TunaiIndex::class, 'printTransTunai']);
    Route::get('admin/berlangganan/print/{berlangganan}', [BerlanggananIndex::class, 'printBerlangganan']);

    Route::get('admin/pajak-parkir/create', PajakParkirCreate::class)->name('pajak-parkir.create');
    Route::get('admin/pajak-parkir/edit/{id}', PajakParkirEdit::class)->name('pajak-parkir.edit');
});

// Authenticated Routes: Admin, User & Korlap
Route::group(['middleware' => ['auth', 'role:admin,user,korlap']], function () {
    Route::get('admin/dashboard', DashboardIndex::class)->name('dashboard');
    Route::get('admin/berkas/{path}', [PrivateDocumentController::class, 'show'])->where('path', '.*')->name('admin.berkas');

    Route::get('admin/jukir', JukirIndex::class)->name('jukir.index');
    Route::get('admin/jukir/{jukir}', JukirDetail::class)->name('jukir.detail');

    Route::get('admin/lokasi', LokasiIndex::class)->name('lokasi.index');
    Route::get('admin/lokasi/{lokasi}', LokasiDetail::class)->name('lokasi.detail');

    Route::get('admin/korlap', KorlapIndex::class)->name('korlap.index');
    Route::get('admin/korlap/{korlap}', KorlapDetail::class)->name('korlap.detail');

    Route::get('admin/tunai', TunaiIndex::class)->name('tunai');
    Route::get('admin/non_tunai', NonTunaiIndex::class)->name('non_tunai.index');
    Route::get('admin/non_tunai/{merchant_id}', NonTunaiDetail::class)->name('non_tunai.detail');

    Route::get('admin/panduan', PanduanTeknis::class)->name('panduan');
    Route::get('admin/pengaduan', PengaduanIndex::class)->name('pengaduan');

    Route::get('admin/analisa', AnalisaJukirPerKorlap::class)->name('analisa.jukir');
    Route::get('admin/analisa/anomali', DeteksiAnomali::class)->name('analisa.anomali');
    Route::redirect('admin/analisa/skor-jukir', '/admin/analisa/total-jukir')->name('analisa.skor');
    Route::get('admin/analisa/peta', PetaAnalisa::class)->name('analisa.peta');
    Route::get('admin/analisa/harian', AnalisaHarian::class)->name('analisa.harian');
    Route::get('admin/analisa/rekap-bulan', AnalisaRekapKorlapBulan::class)->name('analisa.bulan');
    Route::get('admin/analisa/rekap-minggu', AnalisaKorlapMingguan::class)->name('analisa.minggu');
    Route::get('admin/analisa/rekap-tahun', AnalisaRekapKorlapTahun::class)->name('analisa.tahun');
    Route::get('admin/analisa/rekap-titik', TitikParkir::class)->name('analisa.titik');
    Route::get('admin/analisa/rekap-potensi', AnalisaKorlapWithPotensi::class)->name('analisa.potensi');
    Route::get('admin/analisa/rekap-kategori', AnalisaRekapKategori::class)->name('analisa.kategori');
    Route::get('admin/analisa/data-historis', AnalisaDataHistoris::class)->name('analisa.historis');
    Route::get('admin/analisa/data-historis/detail', AnalisaDataHistorisDetail::class)->name('analisa.historis.detail');
    Route::redirect('admin/analisa/capaian-parkir', '/admin/analisa/data-historis')->name('analisa.capaian');
    Route::get('admin/analisa/total-jukir', AnalisaTotalJukir::class)->name('analisa.total-jukir');
    Route::get('admin/analisa/qris', WidgetChartQrisMasyarakat::class)->name('analisa.qris');
    Route::get('admin/analisa/qris-masyarakat', WidgetChartQrisMasyarakat::class)->name('analisa.qris-masyarakat');

    Route::get('admin/gallery', GalleryIndex::class)->name('gallery');
    Route::get('admin/lomba', LombaDashboard::class)->name('lomba');
    Route::get('admin/peringatan', KlarifikasiIndex::class)->name('peringatan.index');
    Route::get('admin/peringatan/{suratKlarifikasi}', KlarifikasiDetail::class)->name('peringatan.detail');
    Route::get('admin/peringatan/word/{suratPeringatan}', [KlarifikasiIndex::class, 'downloadPeringatanDocx'])->name('peringatan.word');
    Route::get('admin/peringatan/template/{tipe?}', [KlarifikasiIndex::class, 'downloadTemplate'])->name('peringatan.template');
    Route::get('admin/peringatan/print/{suratKlarifikasi}', [KlarifikasiIndex::class, 'printklarifikasi']);
    Route::get('admin/klarifikasi/print/{suratKlarifikasi}', [KlarifikasiIndex::class, 'printklarifikasi']);

    Route::get('admin/notifikasi', NotifikasiIndex::class)->name('notifikasi');
    Route::get('admin/potensi_baru', PotensiIndex::class)->name('potensi.index');

    Route::get('admin/pajak-parkir', PajakParkirIndex::class)->name('pajak-parkir.index');
    Route::get('admin/pajak-parkir/detail/{id}', PajakParkirDetail::class)->name('pajak-parkir.detail');

    Route::get('admin/dasboard/report/{tahun}', [DashboardReportController::class, 'downloadReport'])->name('downloadReport');
});

// Authenticated Routes: Admin Only
Route::group(['middleware' => ['auth', 'role:admin']], function () {
    Route::get('admin/users', UsersIndex::class)->name('users');
});
