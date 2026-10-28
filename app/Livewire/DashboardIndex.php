<?php

namespace App\Livewire;

use App\Exports\PerolehanPerBulanExport;
use App\Models\Jukir;
use App\Models\Korlap;
use App\Models\ParkirBerlangganan;
use App\Models\Pengaduan;
use App\Models\SummaryArea;
use App\Models\SummaryDay;
use App\Models\SummaryMonth;
use App\Models\Target;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

#[Title('Dashboard')]
class DashboardIndex extends Component
{
    #[Url]
    public int|string $tahun = '';

    public int|string $bulan = '';

    public function mount(): void
    {
        if (! $this->tahun) {
            $this->tahun = (int) date('Y');
        }

        if (! $this->bulan) {
            $this->bulan = (int) date('m');
        }
    }

    #[Computed]
    public function targets(): object
    {
        $target = Target::where('tahun', $this->tahun)->first();

        return $target ?: (object) [
            'target' => 0,
            'pencapaian' => 0,
            'penangguhan_year_before' => 0,
            'penangguhan_year_after' => 0,
            'potensi' => 0,
            'selisih' => 0,
            'persentase' => 0,
        ];
    }

    #[Computed]
    public function persentase(): float
    {
        return (float) ($this->targets->persentase ?? 0);
    }

    #[Computed]
    public function latestUpdate()
    {
        return TransNonTunai::selectRaw('filename, created_at as date')
            ->orderBy('date', 'desc')
            ->first();
    }

    #[Computed]
    public function byArea(): Collection
    {
        return SummaryArea::selectRaw('area, sum(jukirs) as jukirs, sum(titik) as titik, sum(tunai) as tunai, sum(jml_trx) as jml_trx, sum(non_tunai) as non_tunai, sum(total) as total')
            ->where('tahun', $this->tahun)
            ->orderBy('total', 'desc')
            ->groupBy('area')
            ->get();
    }

    #[Computed]
    public function byBulan(): Collection
    {
        return SummaryMonth::where('tahun', $this->tahun)
            ->orderBy('bulan', 'asc')
            ->orderBy('tahun', 'asc')
            ->get();
    }

    #[Computed]
    public function byTriwulan(): Collection
    {
        $months = $this->byBulan;

        $quarters = collect([
            ['label' => 'Triwulan I (Jan - Mar)', 'months' => [1, 2, 3]],
            ['label' => 'Triwulan II (Apr - Jun)', 'months' => [4, 5, 6]],
            ['label' => 'Triwulan III (Jul - Sep)', 'months' => [7, 8, 9]],
            ['label' => 'Triwulan IV (Okt - Des)', 'months' => [10, 11, 12]],
        ]);

        return $quarters->map(function ($q) use ($months) {
            $filtered = $months->whereIn('bulan', $q['months']);

            return (object) [
                'label' => $q['label'],
                'berlangganan' => $filtered->sum('berlangganan'),
                'tunai' => $filtered->sum('tunai'),
                'jml_trx' => $filtered->sum('jml_trx'),
                'non_tunai' => $filtered->sum('non_tunai'),
                'total' => $filtered->sum('total'),
            ];
        });
    }

    public function getTriwulan(): Collection
    {
        return $this->byTriwulan;
    }

    #[Computed]
    public function topJukirs(): Collection
    {
        return DB::table('jukirs')->selectRaw('jukirs.id, jukirs.nama_jukir, jukirs.kode_jukir, jukirs.status, merchant.merchant_name,
                    lokasis.titik_parkir, lokasis.lokasi_parkir, sum(summary_jukir_month.tunai) as Tunai, SUM(summary_jukir_month.non_tunai) as Non_Tunai, SUM(summary_jukir_month.total) as Total, summary_jukir_month.tahun')
            ->join('lokasis', 'lokasis.id', 'jukirs.lokasi_id')
            ->join('merchant', 'merchant.id', 'jukirs.merchant_id')
            ->join('summary_jukir_month', 'jukirs.id', 'summary_jukir_month.jukir_id')
            ->where('summary_jukir_month.tahun', $this->tahun)
            ->where('jukirs.status', 'Non-Tunai')
            ->groupBy('jukirs.id', 'summary_jukir_month.tahun')
            ->orderBy('Total', 'DESC')
            ->limit(5)
            ->get();
    }

    #[Computed]
    public function dashboard(): array
    {
        $date = Carbon::parse($this->tahun.'-01-01')->startOfYear();
        $dateAkhir = Carbon::parse($date)->endOfYear();

        $target = $this->targets->target;
        $nonTunai = TransNonTunai::where('tahun', $this->tahun)->where('status', 'SUCCEED')->sum('total_nilai');
        $tunai = TransaksiTunai::whereBetween('tgl_transaksi', [$date, $dateAkhir])->sum('jumlah_transaksi');
        $summaryTahun = DB::table('summary_jukir_titik_tahun')->where('tahun', $this->tahun)->first();
        $countJukir = $summaryTahun ? $summaryTahun->jukir_aktif : 0;
        $countLokasi = $summaryTahun ? $summaryTahun->titik_aktif : 0;

        $countTrx = TransNonTunai::where('tahun', $this->tahun)->where('status', 'SUCCEED')->count('total_nilai');
        $countKorlap = Korlap::count();
        $countPengaduan = Pengaduan::count();

        $average = SummaryDay::whereBetween('tanggal', [$date, $dateAkhir])->average('total');
        $averageTrx = SummaryDay::whereBetween('tanggal', [$date, $dateAkhir])->average('jml_transaksi');
        $berlangganan = ParkirBerlangganan::whereBetween('tgl_dikeluarkan', [$date, $dateAkhir])->sum('jumlah');

        $ditangguhkan_sebelum = $this->targets->penangguhan_year_before;
        $ditangguhkan_setelah = $this->targets->penangguhan_year_after;

        $total = ($this->targets->pencapaian + $ditangguhkan_sebelum) - $ditangguhkan_setelah;

        if ($this->tahun <= 2023) {
            $netto_30_70 = TransNonTunai::whereBetween('tgl_transaksi', ['2023-01-01', '2023-02-14'])->where('status', 'SUCCEED')->sum('total_nilai');
            $netto_50_50 = $nonTunai - $netto_30_70;
            $netto = (($netto_50_50 * 0.5) + ($netto_30_70 * 0.3)) + $tunai + $berlangganan;
        } else {
            $netto = ($nonTunai * 0.5) + $tunai + $berlangganan;
        }

        $tahunStr = (string) (int) $this->tahun;
        $jukirs = Jukir::selectRaw('SUM( IF( DATE_FORMAT(tgl_pkh_upl, "%Y") <= ?, uji_petik, potensi_harian ) ) as PotensiHarian,
                                    SUM( IF( DATE_FORMAT(tgl_pkh_upl, "%Y") <= ?, potensi_bulanan_upl, potensi_bulanan ) ) as PotensiBulanan,
                                    SUM( IF( DATE_FORMAT(tgl_pkh_upl, "%Y") <= ?, potensi_bulanan_upl, potensi_bulanan ) ) * 12 as PotensiTahunan',
            [$tahunStr, $tahunStr, $tahunStr]
        )
            ->whereYear('tgl_perjanjian', '<=', (int) $this->tahun)
            ->where('ket_jukir', '!=', 'Non Active')
            ->first();

        $total_potensiTidakMasuk = $total - ($this->targets->potensi ?? 0);
        $selisihtarget = $this->targets->selisih ?? 0;

        $endOfYear = ((int) $this->tahun).'-12-31';
        $potensiKategori = Jukir::join('lokasis', 'jukirs.lokasi_id', '=', 'lokasis.id')
            ->selectRaw("
                CASE 
                    WHEN lokasis.jenis_lokasi = 'TJU' THEN 'TJU'
                    WHEN lokasis.jenis_lokasi = 'TKP' AND lokasis.kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                    WHEN lokasis.jenis_lokasi = 'TKP' AND lokasis.kategori = 'Taman-TKP' THEN 'Taman-TKP'
                    WHEN lokasis.jenis_lokasi = 'TKP' THEN 'Pelataran Toko'
                    ELSE 'Lainnya'
                END as group_kategori,
                SUM(
                    CASE WHEN jukirs.potensi_bulanan_upl IS NOT NULL AND jukirs.potensi_bulanan_upl > 0 
                         THEN jukirs.uji_petik 
                         ELSE jukirs.potensi_harian 
                    END
                ) as PotensiHarian,
                SUM(
                    CASE WHEN jukirs.potensi_bulanan_upl IS NOT NULL AND jukirs.potensi_bulanan_upl > 0 
                         THEN jukirs.potensi_bulanan_upl 
                         ELSE jukirs.potensi_bulanan 
                    END
                ) as PotensiBulanan,
                SUM(
                    CASE WHEN jukirs.potensi_bulanan_upl IS NOT NULL AND jukirs.potensi_bulanan_upl > 0 
                         THEN jukirs.potensi_bulanan_upl 
                         ELSE jukirs.potensi_bulanan 
                    END
                ) * 12 as PotensiTahunan
            ")
            ->whereNotNull('jukirs.tgl_perjanjian')
            ->where('jukirs.tgl_perjanjian', '<=', $endOfYear)
            ->where(function ($q) use ($endOfYear) {
                $q->whereNull('jukirs.tgl_nonactive')
                    ->orWhere('jukirs.tgl_nonactive', '>', $endOfYear);
            })
            ->groupBy(DB::raw("
                CASE 
                    WHEN lokasis.jenis_lokasi = 'TJU' THEN 'TJU'
                    WHEN lokasis.jenis_lokasi = 'TKP' AND lokasis.kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                    WHEN lokasis.jenis_lokasi = 'TKP' AND lokasis.kategori = 'Taman-TKP' THEN 'Taman-TKP'
                    WHEN lokasis.jenis_lokasi = 'TKP' THEN 'Pelataran Toko'
                    ELSE 'Lainnya'
                END
            "))
            ->get()
            ->keyBy('group_kategori');

        $tju = $potensiKategori->get('TJU');
        $pasar = $potensiKategori->get('Pasar-TKP');
        $taman = $potensiKategori->get('Taman-TKP');
        $toko = $potensiKategori->get('Pelataran Toko');

        $potensiTJU_Harian = $tju?->PotensiHarian ?? 0;
        $potensiTJU_Bulanan = $tju?->PotensiBulanan ?? 0;
        $potensiTJU_Tahunan = $tju?->PotensiTahunan ?? 0;

        $potensiPasarTKP_Harian = $pasar?->PotensiHarian ?? 0;
        $potensiPasarTKP_Bulanan = $pasar?->PotensiBulanan ?? 0;
        $potensiPasarTKP_Tahunan = $pasar?->PotensiTahunan ?? 0;

        $potensiTamanTKP_Harian = $taman?->PotensiHarian ?? 0;
        $potensiTamanTKP_Bulanan = $taman?->PotensiBulanan ?? 0;
        $potensiTamanTKP_Tahunan = $taman?->PotensiTahunan ?? 0;

        $potensiPelataranToko_Harian = $toko?->PotensiHarian ?? 0;
        $potensiPelataranToko_Bulanan = $toko?->PotensiBulanan ?? 0;
        $potensiPelataranToko_Tahunan = $toko?->PotensiTahunan ?? 0;

        $potensiTKP_Harian = $potensiPasarTKP_Harian + $potensiTamanTKP_Harian + $potensiPelataranToko_Harian;
        $potensiTKP_Bulanan = $potensiPasarTKP_Bulanan + $potensiTamanTKP_Bulanan + $potensiPelataranToko_Bulanan;
        $potensiTKP_Tahunan = $potensiPasarTKP_Tahunan + $potensiTamanTKP_Tahunan + $potensiPelataranToko_Tahunan;

        $potensiTotalTahunan = ($this->targets->potensi ?? 0) ?: 1;
        $potensiTJU_Persen = ($potensiTJU_Tahunan / $potensiTotalTahunan) * 100;
        $potensiTKP_Persen = ($potensiTKP_Tahunan / $potensiTotalTahunan) * 100;
        $potensiPasarTKP_Persen = ($potensiPasarTKP_Tahunan / $potensiTotalTahunan) * 100;
        $potensiTamanTKP_Persen = ($potensiTamanTKP_Tahunan / $potensiTotalTahunan) * 100;
        $potensiPelataranToko_Persen = ($potensiPelataranToko_Tahunan / $potensiTotalTahunan) * 100;

        return [
            'target' => $target,
            'nonTunai' => $nonTunai,
            'countTrx' => $countTrx,
            'tunai' => $tunai,
            'total' => $total,
            'countJukir' => $countJukir,
            'countLokasi' => $countLokasi,
            'countKorlap' => $countKorlap,
            'countPengaduan' => $countPengaduan,
            'potensiHarian' => $jukirs?->PotensiHarian ?? 0,
            'netto' => $netto,
            'average' => $average,
            'averageTrx' => $averageTrx,
            'potensiBulanan' => $jukirs?->PotensiBulanan ?? 0,
            'potensiTahunan' => $this->targets->potensi ?? 0,
            'potensiTidakMasuk' => $total_potensiTidakMasuk,
            'selisihtarget' => $selisihtarget,
            'ditangguhkan_sebelum' => $ditangguhkan_sebelum,
            'ditangguhkan_setelah' => $ditangguhkan_setelah,
            'berlangganan' => $berlangganan,

            'potensiTJU_Harian' => $potensiTJU_Harian,
            'potensiTJU_Bulanan' => $potensiTJU_Bulanan,
            'potensiTJU_Tahunan' => $potensiTJU_Tahunan,
            'potensiTJU_Persen' => $potensiTJU_Persen,

            'potensiTKP_Harian' => $potensiTKP_Harian,
            'potensiTKP_Bulanan' => $potensiTKP_Bulanan,
            'potensiTKP_Tahunan' => $potensiTKP_Tahunan,
            'potensiTKP_Persen' => $potensiTKP_Persen,

            'potensiPasarTKP_Harian' => $potensiPasarTKP_Harian,
            'potensiPasarTKP_Bulanan' => $potensiPasarTKP_Bulanan,
            'potensiPasarTKP_Tahunan' => $potensiPasarTKP_Tahunan,
            'potensiPasarTKP_Persen' => $potensiPasarTKP_Persen,

            'potensiTamanTKP_Harian' => $potensiTamanTKP_Harian,
            'potensiTamanTKP_Bulanan' => $potensiTamanTKP_Bulanan,
            'potensiTamanTKP_Tahunan' => $potensiTamanTKP_Tahunan,
            'potensiTamanTKP_Persen' => $potensiTamanTKP_Persen,

            'potensiPelataranToko_Harian' => $potensiPelataranToko_Harian,
            'potensiPelataranToko_Bulanan' => $potensiPelataranToko_Bulanan,
            'potensiPelataranToko_Tahunan' => $potensiPelataranToko_Tahunan,
            'potensiPelataranToko_Persen' => $potensiPelataranToko_Persen,
        ];
    }

    public function olahDashbord(): array
    {
        return $this->dashboard;
    }

    #[Computed]
    public function kategoriData(): Collection
    {
        $tahun = (int) $this->tahun;
        $currentYear = (int) date('Y');
        if ($tahun < $currentYear) {
            $bulan = 12;
        } else {
            $today = Carbon::now();
            $bulan = ($today->day == 1) ? Carbon::now()->subMonth()->month : (int) $this->bulan;
        }

        $result1 = DB::table('summary_kategori as sk1')
            ->select(
                'sk1.tahun',
                'sk1.kategori',
                DB::raw('SUM(sk1.tunai) as total_tunai'),
                DB::raw('SUM(sk1.jml_trx) as total_jml_trx'),
                DB::raw('SUM(sk1.non_tunai) as total_non_tunai'),
                DB::raw('SUM(sk1.total) as total')
            )
            ->where('sk1.tahun', $tahun)
            ->groupBy('sk1.tahun', 'sk1.kategori')
            ->get();

        $result2 = DB::table('summary_kategori_2 as sk2')
            ->select(
                'sk2.tahun',
                'sk2.kategori',
                DB::raw('SUM(sk2.jml_jukir) as jml_jukir'),
                DB::raw('SUM(sk2.jml_titik) as jml_titik')
            )
            ->where('sk2.tahun', $tahun)
            ->where('sk2.bulan', $bulan)
            ->groupBy('sk2.tahun', 'sk2.kategori')
            ->get();

        if ($result2->isEmpty()) {
            $latestMonth = DB::table('summary_kategori_2')
                ->where('tahun', $tahun)
                ->max('bulan');

            if ($latestMonth) {
                $result2 = DB::table('summary_kategori_2 as sk2')
                    ->select(
                        'sk2.tahun',
                        'sk2.kategori',
                        DB::raw('SUM(sk2.jml_jukir) as jml_jukir'),
                        DB::raw('SUM(sk2.jml_titik) as jml_titik')
                    )
                    ->where('sk2.tahun', $tahun)
                    ->where('sk2.bulan', $latestMonth)
                    ->groupBy('sk2.tahun', 'sk2.kategori')
                    ->get();
            }
        }

        $result3 = DB::table('target_kategoris as sk3')
            ->select(
                'sk3.tahun',
                'sk3.kategori',
                DB::raw('SUM(sk3.target) as target'),
                DB::raw('SUM(sk3.pencapaian) as pencapaian'),
                DB::raw('SUM(sk3.selisih) as selisih'),
                DB::raw('SUM(sk3.persentase) as persentase')
            )
            ->where('sk3.tahun', $tahun)
            ->groupBy('sk3.tahun', 'sk3.kategori')
            ->get();

        return $result1->map(function ($item) use ($result2, $result3) {
            $matchingItem = $result2->where('tahun', $item->tahun)->where('kategori', $item->kategori)->first();
            if ($matchingItem) {
                $item->jml_jukir = $matchingItem->jml_jukir;
                $item->jml_titik = $matchingItem->jml_titik;
            } else {
                $item->jml_jukir = 0;
                $item->jml_titik = 0;
            }

            $matchingItem3 = $result3->where('tahun', $item->tahun)->where('kategori', $item->kategori)->first();
            if ($matchingItem3) {
                $item->target = $matchingItem3->target;
                $item->pencapaian = $matchingItem3->pencapaian;
                $item->selisih = $matchingItem3->selisih;
                $item->persentase = $matchingItem3->persentase;
            } else {
                $item->target = 0;
                $item->pencapaian = 0;
                $item->selisih = 0;
                $item->persentase = 0;
            }

            return $item;
        });
    }

    public function getKategori($tahun = null, $bulan = null): Collection
    {
        return $this->kategoriData;
    }

    #[Computed]
    public function kategoriTKPData(): Collection
    {
        $tahun = (int) $this->tahun;
        $currentYear = (int) date('Y');
        if ($tahun < $currentYear) {
            $bulan = 12;
        } else {
            $today = Carbon::now();
            $bulan = ($today->day == 1) ? Carbon::now()->subMonth()->month : (int) $this->bulan;
        }

        $result1 = DB::table('summary_kategori as sk1')
            ->select(
                'sk1.tahun',
                DB::raw("
                    CASE
                        WHEN sk1.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                        WHEN sk1.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP'
                        ELSE 'Pelataran Toko'
                    END as sub_kategori
                "),
                DB::raw('SUM(sk1.tunai) as total_tunai'),
                DB::raw('SUM(sk1.jml_trx) as total_jml_trx'),
                DB::raw('SUM(sk1.non_tunai) as total_non_tunai'),
                DB::raw('SUM(sk1.total) as total')
            )
            ->where('sk1.tahun', $tahun)
            ->where('sk1.kategori', 'TKP')
            ->groupBy('sk1.tahun', DB::raw("
                CASE
                    WHEN sk1.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                    WHEN sk1.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP'
                    ELSE 'Pelataran Toko'
                END
            "))
            ->get();

        $result2 = DB::table('summary_kategori_2 as sk2')
            ->select(
                'sk2.tahun',
                DB::raw("
                    CASE
                        WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                        WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP'
                        ELSE 'Pelataran Toko'
                    END as sub_kategori
                "),
                DB::raw('SUM(sk2.jml_jukir) as jml_jukir'),
                DB::raw('SUM(sk2.jml_titik) as jml_titik')
            )
            ->where('sk2.tahun', $tahun)
            ->where('sk2.bulan', $bulan)
            ->where('sk2.kategori', 'TKP')
            ->groupBy('sk2.tahun', DB::raw("
                CASE
                    WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                    WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP'
                    ELSE 'Pelataran Toko'
                END
            "))
            ->get();

        if ($result2->isEmpty()) {
            $latestMonth = DB::table('summary_kategori_2')
                ->where('tahun', $tahun)
                ->where('kategori', 'TKP')
                ->max('bulan');

            if ($latestMonth) {
                $result2 = DB::table('summary_kategori_2 as sk2')
                    ->select(
                        'sk2.tahun',
                        DB::raw("
                            CASE
                                WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                                WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP'
                                ELSE 'Pelataran Toko'
                            END as sub_kategori
                        "),
                        DB::raw('SUM(sk2.jml_jukir) as jml_jukir'),
                        DB::raw('SUM(sk2.jml_titik) as jml_titik')
                    )
                    ->where('sk2.tahun', $tahun)
                    ->where('sk2.bulan', $latestMonth)
                    ->where('sk2.kategori', 'TKP')
                    ->groupBy('sk2.tahun', DB::raw("
                        CASE
                            WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                            WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP'
                            ELSE 'Pelataran Toko'
                        END
                    "))
                    ->get();
            }
        }

        return $result1->map(function ($item) use ($result2) {
            $matchingItem = $result2->where('tahun', $item->tahun)->where('sub_kategori', $item->sub_kategori)->first();
            if ($matchingItem) {
                $item->jml_jukir = $matchingItem->jml_jukir;
                $item->jml_titik = $matchingItem->jml_titik;
            } else {
                $item->jml_jukir = 0;
                $item->jml_titik = 0;
            }

            return $item;
        });
    }

    public function getKategoriTKP($tahun = null, $bulan = null): Collection
    {
        return $this->kategoriTKPData;
    }

    #[Computed]
    public function kategoriByMonth(): Collection
    {
        $tahun = (int) $this->tahun;

        $result1 = DB::table('summary_kategori as sk')
            ->select(
                'sk.bulan',
                'sk.tahun',
                'sk.kategori',
                DB::raw('SUM(sk.tunai) as tunai'),
                DB::raw('SUM(sk.non_tunai) as non_tunai'),
                DB::raw('SUM(sk.total) as total'),
                DB::raw('SUM(sk.jml_trx) as jml_trx')
            )
            ->where('sk.tahun', $tahun)
            ->groupBy('sk.bulan', 'sk.tahun', 'sk.kategori')
            ->orderBy('sk.bulan', 'asc')
            ->orderBy('sk.kategori', 'asc')
            ->get();

        $result2 = DB::table('summary_kategori_2 as sk2')
            ->select(
                'sk2.bulan',
                'sk2.tahun',
                'sk2.kategori',
                DB::raw('SUM(sk2.jml_titik) as jml_titik'),
                DB::raw('SUM(sk2.jml_jukir) as jml_jukir')
            )
            ->where('sk2.tahun', $tahun)
            ->groupBy('sk2.bulan', 'sk2.tahun', 'sk2.kategori')
            ->get();

        return $result1->map(function ($item) use ($result2) {
            $match = $result2
                ->where('bulan', $item->bulan)
                ->where('tahun', $item->tahun)
                ->where('kategori', $item->kategori)
                ->first();

            $item->jml_titik = $match ? $match->jml_titik : 0;
            $item->jml_jukir = $match ? $match->jml_jukir : 0;

            return $item;
        });
    }

    #[Computed]
    public function kategoriByMonthTKP(): Collection
    {
        $tahun = (int) $this->tahun;

        $result1 = DB::table('summary_kategori as sk')
            ->select(
                'sk.bulan',
                'sk.tahun',
                DB::raw("
                    CASE
                        WHEN sk.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                        WHEN sk.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP'
                        ELSE 'Pelataran Toko'
                    END as sub_kategori
                "),
                DB::raw('SUM(sk.tunai) as tunai'),
                DB::raw('SUM(sk.non_tunai) as non_tunai'),
                DB::raw('SUM(sk.total) as total'),
                DB::raw('SUM(sk.jml_trx) as jml_trx')
            )
            ->where('sk.tahun', $tahun)
            ->where('sk.kategori', 'TKP')
            ->groupBy('sk.bulan', 'sk.tahun', DB::raw("
                CASE
                    WHEN sk.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                    WHEN sk.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP'
                    ELSE 'Pelataran Toko'
                END
            "))
            ->orderBy('sk.bulan', 'asc')
            ->get();

        $result2 = DB::table('summary_kategori_2 as sk2')
            ->select(
                'sk2.bulan',
                'sk2.tahun',
                DB::raw("
                    CASE
                        WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                        WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP'
                        ELSE 'Pelataran Toko'
                    END as sub_kategori
                "),
                DB::raw('SUM(sk2.jml_titik) as jml_titik'),
                DB::raw('SUM(sk2.jml_jukir) as jml_jukir')
            )
            ->where('sk2.tahun', $tahun)
            ->where('sk2.kategori', 'TKP')
            ->groupBy('sk2.bulan', 'sk2.tahun', DB::raw("
                CASE
                    WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                    WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP'
                    ELSE 'Pelataran Toko'
                END
            "))
            ->get();

        return $result1->map(function ($item) use ($result2) {
            $match = $result2
                ->where('bulan', $item->bulan)
                ->where('tahun', $item->tahun)
                ->where('sub_kategori', $item->sub_kategori)
                ->first();

            $item->jml_titik = $match ? $match->jml_titik : 0;
            $item->jml_jukir = $match ? $match->jml_jukir : 0;

            return $item;
        });
    }

    public function exportBulan(): BinaryFileResponse
    {
        return Excel::download(new PerolehanPerBulanExport($this->tahun, $this->tahun), 'Perolehan_perbulan.xlsx');
    }

    public function render()
    {
        return view('livewire.dashboard-index', [
            'byArea' => $this->byArea,
            'byBulan' => $this->byBulan,
            'byTriwulan' => $this->byTriwulan,
            'dashboard' => $this->dashboard,
            'latestUpdate' => $this->latestUpdate,
        ]);
    }
}
