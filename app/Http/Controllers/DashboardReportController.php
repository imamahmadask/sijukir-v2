<?php

namespace App\Http\Controllers;

use App\Models\Jukir;
use App\Models\Korlap;
use App\Models\ParkirBerlangganan;
use App\Models\SummaryArea;
use App\Models\SummaryDay;
use App\Models\SummaryMonth;
use App\Models\Target;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use App\Support\AuditLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardReportController extends Controller
{
    public function downloadReport($tahun)
    {
        $tahun = (int) $tahun;
        if ($tahun < 2000 || $tahun > 2100) {
            abort(404, 'Tahun tidak valid.');
        }

        $targets = Target::where('tahun', $tahun)->first();
        if (! $targets) {
            abort(404, 'Data target untuk tahun '.$tahun.' tidak ditemukan.');
        }

        $latestUpdate = TransNonTunai::selectRaw('created_at as date')->orderBy('date', 'desc')->first();
        $date = Carbon::parse($tahun.'-01-01')->startOfYear();
        $dateAkhir = Carbon::parse($date)->endOfYear();
        $tahunAkhir = $tahun;

        $total_potensiTidakMasuk = 0;
        $target = $targets->target;
        $nonTunai = TransNonTunai::whereBetween('tahun', [$tahun, $tahunAkhir])->where('status', 'SUCCEED')->sum('total_nilai');
        $tunai = TransaksiTunai::whereBetween('tgl_transaksi', [$date, $dateAkhir])->sum('jumlah_transaksi');
        $summaryTahun = DB::table('summary_jukir_titik_tahun')->where('tahun', $tahun)->first();
        $countJukir = $summaryTahun ? $summaryTahun->jukir_aktif : 0;
        $countLokasi = $summaryTahun ? $summaryTahun->titik_aktif : 0;

        $countTrx = TransNonTunai::whereBetween('tahun', [$tahun, $tahunAkhir])->where('status', 'SUCCEED')->count('total_nilai');
        $countKorlap = Korlap::count();

        $average = SummaryDay::whereBetween('tanggal', [$date, $dateAkhir])->average('total');
        $averageTrx = SummaryDay::whereBetween('tanggal', [$date, $dateAkhir])->average('jml_transaksi');
        $berlangganan = ParkirBerlangganan::whereBetween('tgl_dikeluarkan', [$date, $dateAkhir])->sum('jumlah');
        $total = $targets->pencapaian;

        if ($tahun <= 2023) {
            $netto_30_70 = TransNonTunai::whereBetween('tgl_transaksi', ['2023-01-01', '2023-02-14'])->where('status', 'SUCCEED')->sum('total_nilai');
            $netto_50_50 = $nonTunai - $netto_30_70;
            $netto = (($netto_50_50 * 0.5) + ($netto_30_70 * 0.3)) + $tunai + $berlangganan;
        } else {
            $netto = ($nonTunai * 0.5) + $tunai + $berlangganan;
        }

        $jukirs = Jukir::selectRaw('SUM( IF( DATE_FORMAT(tgl_pkh_upl, "%Y") <= ?, uji_petik, potensi_harian ) ) as PotensiHarian,
                                    SUM( IF( DATE_FORMAT(tgl_pkh_upl, "%Y") <= ?, potensi_bulanan_upl, potensi_bulanan ) ) as PotensiBulanan,
                                    SUM( IF( DATE_FORMAT(tgl_pkh_upl, "%Y") <= ?, potensi_bulanan_upl, potensi_bulanan ) ) * 12 as PotensiTahunan',
            [(string) $tahun, (string) $tahun, (string) $tahun]
        )
            ->whereYear('tgl_perjanjian', '<=', $tahun)
            ->where('ket_jukir', '!=', 'Non Active')
            ->first();

        $total_potensiTidakMasuk = $total - ($jukirs->PotensiTahunan ?? 0);
        $selisihtarget = $targets->selisih;

        $persentase = $targets->persentase;
        $targetAwal = $targets->target_awal ?? $target;
        $isPerubahan = ! empty($targets->is_perubahan) ? true : ($targetAwal > 0 && $targetAwal != $target);
        $selisihAwal = $targets->selisih_awal ?? ($total - $targetAwal);
        $persentaseAwal = $targets->persentase_awal ?? (($targetAwal > 0) ? round(($total / $targetAwal) * 100, 2) : 0);

        if ($tahun == date('Y')) {
            $ditangguhkan = $targets->penangguhan_year_before;
        } else {
            $ditangguhkan = $targets->penangguhan_year_before - $targets->penangguhan_year_after;
        }

        $byArea = SummaryArea::selectRaw('area, sum(jukirs) as jukirs, sum(tunai) as tunai, sum(jml_trx) as jml_trx, sum(non_tunai) as non_tunai, sum(total) as total')
            ->whereBetween('tahun', [$tahun, $tahunAkhir])
            ->orderBy('total', 'desc')
            ->groupBy('area')
            ->get();

        $byBulan = SummaryMonth::whereBetween('tahun', [$tahun, $tahunAkhir])
            ->orderBy('bulan', 'Asc')
            ->orderBy('tahun', 'Asc')
            ->get();

        // Ambil atau proses ulang data berdasarkan parameter
        $data = [
            'tahun' => $tahun,
            'byArea' => $byArea,
            'byBulan' => $byBulan,
            'latestUpdate' => $latestUpdate,
            'persentase' => $persentase,
            'target' => $target,
            'target_awal' => $targetAwal,
            'is_perubahan' => $isPerubahan,
            'selisih_awal' => $selisihAwal,
            'persentase_awal' => $persentaseAwal,
            'tgl_perubahan_target' => $targets->tgl_perubahan_target ?? null,
            'dasar_hukum' => $targets->dasar_hukum ?? null,
            'nonTunai' => $nonTunai,
            'countTrx' => $countTrx,
            'tunai' => $tunai,
            'total' => $total,
            'countJukir' => $countJukir,
            'countLokasi' => $countLokasi,
            'countKorlap' => $countKorlap,
            'netto' => $netto,
            'average' => $average,
            'averageTrx' => $averageTrx,
            'potensiHarian' => $jukirs->PotensiHarian,
            'potensiBulanan' => $jukirs->PotensiBulanan,
            'potensiTahunan' => $jukirs->PotensiTahunan,
            'potensiTidakMasuk' => $total_potensiTidakMasuk,
            'selisihtarget' => $selisihtarget,
            'ditangguhkan' => $ditangguhkan,
            'berlangganan' => $berlangganan,
            'getKategori' => $this->getKategori($tahun),
            'getKategoriTKP' => $this->getKategoriTKP($tahun),
        ];

        AuditLogger::log(
            action: 'export',
            auditableType: 'DashboardReport',
            auditableId: $tahun,
            description: 'Mengunduh laporan PDF Dashboard tahun '.$tahun
        );

        $pdf = Pdf::loadView('reports.dashboard', ['data' => $data]);

        $pdf->setPaper([0, 0, 595.28, 935.43]);

        return $pdf->download("report-$tahun.pdf");

        // return view('reports.dashboard', ['data' => $data]);
    }

    public function getKategori($tahun)
    {
        $finalResult = [];

        $today = Carbon::now();
        $bulan = $today->month;

        if ($today->day == 1) {
            $bulan = $bulan - 1;
        }

        // Query gabungan untuk mengambil data tunai, transaksi, non tunai, total, dan data jukir serta titik terbaru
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

        $finalResult = $result1->map(function ($item) use ($result2) {
            $matchingItem = $result2->where('tahun', $item->tahun)->where('kategori', $item->kategori)->first();
            if ($matchingItem) {
                $item->jml_jukir = $matchingItem->jml_jukir;
                $item->jml_titik = $matchingItem->jml_titik;
            } else {
                $item->jml_jukir = 0;
                $item->jml_titik = 0;
            }

            return $item;
        });

        return $finalResult;
    }

    public function getKategoriTKP($tahun)
    {
        $finalResult = [];

        $today = Carbon::now();
        $bulan = $today->month;

        if ($today->day == 1) {
            $bulan = $bulan - 1;
        }

        // Query gabungan untuk mengambil data tunai, transaksi, non tunai, total, dan data jukir serta titik terbaru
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

        $finalResult = $result1->map(function ($item) use ($result2) {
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

        return $finalResult;
    }
}
