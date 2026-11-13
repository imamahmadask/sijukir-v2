<?php

namespace App\Services;

use App\Models\Insidentil;
use App\Models\Jukir;
use App\Models\Korlap;
use App\Models\ParkirBerlangganan;
use App\Models\Pengaduan;
use App\Models\SummaryArea;
use App\Models\SummaryDay;
use App\Models\SummaryMonth;
use App\Models\Target;
use App\Models\TransaksiTunai;
use App\Models\TransInsidentil;
use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardMetricsService
{
    public function getLatestUpdate(): ?object
    {
        return TransNonTunai::selectRaw('filename, created_at as date')
            ->orderBy('created_at', 'desc')
            ->first();
    }

    public function getTargets(int $tahun): object
    {
        $target = Target::where('tahun', $tahun)->first();

        return $target ?: (object) [
            'target' => 0,
            'target_awal' => 0,
            'is_perubahan' => false,
            'pencapaian' => 0,
            'penangguhan_year_before' => 0,
            'penangguhan_year_after' => 0,
            'potensi' => 0,
            'selisih' => 0,
            'persentase' => 0,
            'selisih_awal' => 0,
            'persentase_awal' => 0,
            'tgl_perubahan_target' => null,
            'dasar_hukum' => null,
        ];
    }

    public function getDashboard(int $tahun): array
    {
        $ttl = ($tahun >= (int) date('Y')) ? now()->addMinutes(10) : now()->addHours(6);

        return Cache::remember("dashboard_metrics_{$tahun}", $ttl, function () use ($tahun) {
            $targets = $this->getTargets($tahun);
            $date = Carbon::parse($tahun.'-01-01')->startOfYear();
            $dateAkhir = Carbon::parse($date)->endOfYear();

            $trxStats = TransNonTunai::where('tahun', $tahun)
                ->where('status', 'SUCCEED')
                ->selectRaw('COALESCE(SUM(total_nilai), 0) as total, COUNT(*) as count')
                ->first();

            $nonTunai = (float) ($trxStats->total ?? 0);
            $countTrx = (int) ($trxStats->count ?? 0);

            $tunai = (float) TransaksiTunai::whereBetween('tgl_transaksi', [$date, $dateAkhir])->sum('jumlah_transaksi');
            $summaryTahun = DB::table('summary_jukir_titik_tahun')->where('tahun', $tahun)->first();
            $countJukir = $summaryTahun ? (int) $summaryTahun->jukir_aktif : 0;
            $countLokasi = $summaryTahun ? (int) $summaryTahun->titik_aktif : 0;

            $countKorlap = Korlap::count();
            $countPengaduan = Pengaduan::count();

            $average = (float) (SummaryDay::whereBetween('tanggal', [$date, $dateAkhir])->average('total') ?? 0);
            $averageTrx = (float) (SummaryDay::whereBetween('tanggal', [$date, $dateAkhir])->average('jml_transaksi') ?? 0);
            $berlangganan = (float) ParkirBerlangganan::whereBetween('tgl_dikeluarkan', [$date, $dateAkhir])->sum('jumlah');

            $insidentilTrans = (float) TransInsidentil::whereBetween('tgl_transaksi', [$date, $dateAkhir])->sum('jumlah');
            $insidentilSetoran = (float) Insidentil::whereBetween('tgl_awal_acara', [$date, $dateAkhir])->where('status', 'Succeed')->sum('setoran');
            $insidentil = $insidentilTrans > 0 ? $insidentilTrans : $insidentilSetoran;

            $ditangguhkan_sebelum = (float) ($targets->penangguhan_year_before ?? 0);
            $ditangguhkan_setelah = (float) ($targets->penangguhan_year_after ?? 0);
            $total = ($targets->pencapaian + $ditangguhkan_sebelum) - $ditangguhkan_setelah;

            if ($tahun <= 2023) {
                $netto_30_70 = (float) TransNonTunai::whereBetween('tgl_transaksi', ['2023-01-01', '2023-02-14'])
                    ->where('status', 'SUCCEED')
                    ->sum('total_nilai');
                $netto_50_50 = $nonTunai - $netto_30_70;
                $netto = (($netto_50_50 * 0.5) + ($netto_30_70 * 0.3)) + $tunai + $berlangganan;
            } else {
                $netto = ($nonTunai * 0.5) + $tunai + $berlangganan;
            }

            $tahunStr = (string) $tahun;
            $jukirs = Jukir::selectRaw('
                SUM( IF( DATE_FORMAT(tgl_pkh_upl, "%Y") <= ?, uji_petik, potensi_harian ) ) as PotensiHarian,
                SUM( IF( DATE_FORMAT(tgl_pkh_upl, "%Y") <= ?, potensi_bulanan_upl, potensi_bulanan ) ) as PotensiBulanan,
                SUM( IF( DATE_FORMAT(tgl_pkh_upl, "%Y") <= ?, potensi_bulanan_upl, potensi_bulanan ) ) * 12 as PotensiTahunan
            ', [$tahunStr, $tahunStr, $tahunStr])
                ->whereYear('tgl_perjanjian', '<=', $tahun)
                ->where('ket_jukir', '!=', 'Non Active')
                ->first();

            $total_potensiTidakMasuk = $total - ($targets->potensi ?? 0);
            $selisihtarget = $targets->selisih ?? 0;

            $target = (float) ($targets->target ?? 0);
            $targetAwal = (float) ($targets->target_awal ?? $target);
            $isPerubahan = ! empty($targets->is_perubahan) ? true : ($targetAwal > 0 && $targetAwal != $target);
            $selisihAwal = (float) ($targets->selisih_awal ?? ($total - $targetAwal));
            $persentaseAwal = (float) ($targets->persentase_awal ?? (($targetAwal > 0) ? round(($total / $targetAwal) * 100, 2) : 0));

            $endOfYear = $tahun.'-12-31';
            $potensiKategori = Jukir::join('lokasis', 'jukirs.lokasi_id', '=', 'lokasis.id')
                ->selectRaw("
                    CASE 
                        WHEN lokasis.jenis_lokasi = 'TJU' THEN 'TJU'
                        WHEN lokasis.jenis_lokasi = 'TKP' AND lokasis.kategori = 'Pasar-TKP' THEN 'Pasar-TKP'
                        WHEN lokasis.jenis_lokasi = 'TKP' AND lokasis.kategori = 'Taman-TKP' THEN 'Taman-TKP'
                        WHEN lokasis.jenis_lokasi = 'TKP' THEN 'Pelataran Toko'
                        ELSE 'Lainnya'
                    END as group_kategori,
                    SUM(CASE WHEN jukirs.potensi_bulanan_upl IS NOT NULL AND jukirs.potensi_bulanan_upl > 0 THEN jukirs.uji_petik ELSE jukirs.potensi_harian END) as PotensiHarian,
                    SUM(CASE WHEN jukirs.potensi_bulanan_upl IS NOT NULL AND jukirs.potensi_bulanan_upl > 0 THEN jukirs.potensi_bulanan_upl ELSE jukirs.potensi_bulanan END) as PotensiBulanan,
                    SUM(CASE WHEN jukirs.potensi_bulanan_upl IS NOT NULL AND jukirs.potensi_bulanan_upl > 0 THEN jukirs.potensi_bulanan_upl ELSE jukirs.potensi_bulanan END) * 12 as PotensiTahunan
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

            $potensiTJU_Harian = (float) ($tju?->PotensiHarian ?? 0);
            $potensiTJU_Bulanan = (float) ($tju?->PotensiBulanan ?? 0);
            $potensiTJU_Tahunan = (float) ($tju?->PotensiTahunan ?? 0);

            $potensiPasarTKP_Harian = (float) ($pasar?->PotensiHarian ?? 0);
            $potensiPasarTKP_Bulanan = (float) ($pasar?->PotensiBulanan ?? 0);
            $potensiPasarTKP_Tahunan = (float) ($pasar?->PotensiTahunan ?? 0);

            $potensiTamanTKP_Harian = (float) ($taman?->PotensiHarian ?? 0);
            $potensiTamanTKP_Bulanan = (float) ($taman?->PotensiBulanan ?? 0);
            $potensiTamanTKP_Tahunan = (float) ($taman?->PotensiTahunan ?? 0);

            $potensiPelataranToko_Harian = (float) ($toko?->PotensiHarian ?? 0);
            $potensiPelataranToko_Bulanan = (float) ($toko?->PotensiBulanan ?? 0);
            $potensiPelataranToko_Tahunan = (float) ($toko?->PotensiTahunan ?? 0);

            $potensiTKP_Harian = $potensiPasarTKP_Harian + $potensiTamanTKP_Harian + $potensiPelataranToko_Harian;
            $potensiTKP_Bulanan = $potensiPasarTKP_Bulanan + $potensiTamanTKP_Bulanan + $potensiPelataranToko_Bulanan;
            $potensiTKP_Tahunan = $potensiPasarTKP_Tahunan + $potensiTamanTKP_Tahunan + $potensiPelataranToko_Tahunan;

            $potensiTotalTahunan = ($targets->potensi ?? 0) ?: 1;
            $potensiTJU_Persen = ($potensiTJU_Tahunan / $potensiTotalTahunan) * 100;
            $potensiTKP_Persen = ($potensiTKP_Tahunan / $potensiTotalTahunan) * 100;
            $potensiPasarTKP_Persen = ($potensiPasarTKP_Tahunan / $potensiTotalTahunan) * 100;
            $potensiTamanTKP_Persen = ($potensiTamanTKP_Tahunan / $potensiTotalTahunan) * 100;
            $potensiPelataranToko_Persen = ($potensiPelataranToko_Tahunan / $potensiTotalTahunan) * 100;

            $currentYear = (int) date('Y');
            $isCurrentYear = ($tahun === $currentYear);
            if ($isCurrentYear) {
                $dayOfYear = (int) date('z') + 1;
                $daysInYear = (int) date('L') ? 366 : 365;
                $idealPacing = round(($dayOfYear / $daysInYear) * 100, 2);
            } elseif ($tahun < $currentYear) {
                $idealPacing = 100.0;
            } else {
                $idealPacing = 0.0;
            }
            $actualPacing = (float) ($targets->persentase ?? 0);
            $pacingDiff = round($actualPacing - $idealPacing, 2);

            return [
                'target' => $target,
                'target_awal' => $targetAwal,
                'is_perubahan' => $isPerubahan,
                'selisih_awal' => $selisihAwal,
                'persentase_awal' => $persentaseAwal,
                'tgl_perubahan_target' => $targets->tgl_perubahan_target ?? null,
                'dasar_hukum' => $targets->dasar_hukum ?? null,
                'persentase' => (float) ($targets->persentase ?? 0),
                'nonTunai' => $nonTunai,
                'countTrx' => $countTrx,
                'tunai' => $tunai,
                'total' => $total,
                'countJukir' => $countJukir,
                'countLokasi' => $countLokasi,
                'countKorlap' => $countKorlap,
                'countPengaduan' => $countPengaduan,
                'potensiHarian' => (float) ($jukirs?->PotensiHarian ?? 0),
                'netto' => $netto,
                'average' => $average,
                'averageTrx' => $averageTrx,
                'potensiBulanan' => (float) ($jukirs?->PotensiBulanan ?? 0),
                'potensiTahunan' => (float) ($targets->potensi ?? 0),
                'potensiTidakMasuk' => $total_potensiTidakMasuk,
                'selisihtarget' => $selisihtarget,
                'ditangguhkan_sebelum' => $ditangguhkan_sebelum,
                'ditangguhkan_setelah' => $ditangguhkan_setelah,
                'berlangganan' => $berlangganan,
                'insidentil' => $insidentil,
                'is_current_year' => $isCurrentYear,
                'ideal_pacing' => $idealPacing,
                'actual_pacing' => $actualPacing,
                'pacing_diff' => $pacingDiff,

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
        });
    }

    public function getByArea(int $tahun): Collection
    {
        return SummaryArea::selectRaw('area, sum(jukirs) as jukirs, sum(titik) as titik, sum(tunai) as tunai, sum(jml_trx) as jml_trx, sum(non_tunai) as non_tunai, sum(total) as total')
            ->where('tahun', $tahun)
            ->orderBy('total', 'desc')
            ->groupBy('area')
            ->get();
    }

    public function getByBulan(int $tahun): Collection
    {
        return SummaryMonth::where('tahun', $tahun)
            ->orderBy('bulan', 'asc')
            ->orderBy('tahun', 'asc')
            ->get();
    }

    public function getByTriwulan(int $tahun): Collection
    {
        $months = $this->getByBulan($tahun);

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

    public function getTopJukirs(int $tahun, int $limit = 5): Collection
    {
        $limit = in_array($limit, [5, 10, 20], true) ? $limit : 5;

        return DB::table('jukirs')
            ->selectRaw('jukirs.id, jukirs.nama_jukir, jukirs.kode_jukir, jukirs.status, merchant.merchant_name,
                         lokasis.titik_parkir, lokasis.lokasi_parkir, sum(summary_jukir_month.tunai) as Tunai, SUM(summary_jukir_month.non_tunai) as Non_Tunai, SUM(summary_jukir_month.total) as Total, summary_jukir_month.tahun')
            ->join('lokasis', 'lokasis.id', 'jukirs.lokasi_id')
            ->join('merchant', 'merchant.id', 'jukirs.merchant_id')
            ->join('summary_jukir_month', 'jukirs.id', 'summary_jukir_month.jukir_id')
            ->where('summary_jukir_month.tahun', $tahun)
            ->where('jukirs.status', 'Non-Tunai')
            ->groupBy('jukirs.id', 'summary_jukir_month.tahun')
            ->orderBy('Total', 'DESC')
            ->limit($limit)
            ->get();
    }

    public function getKategoriData(int $tahun, int $bulan): Collection
    {
        $result1 = DB::table('summary_kategori as sk1')
            ->select('sk1.tahun', 'sk1.kategori', DB::raw('SUM(sk1.tunai) as total_tunai'), DB::raw('SUM(sk1.jml_trx) as total_jml_trx'), DB::raw('SUM(sk1.non_tunai) as total_non_tunai'), DB::raw('SUM(sk1.total) as total'))
            ->where('sk1.tahun', $tahun)
            ->groupBy('sk1.tahun', 'sk1.kategori')
            ->get();

        $result2 = DB::table('summary_kategori_2 as sk2')
            ->select('sk2.tahun', 'sk2.kategori', DB::raw('SUM(sk2.jml_jukir) as jml_jukir'), DB::raw('SUM(sk2.jml_titik) as jml_titik'))
            ->where('sk2.tahun', $tahun)
            ->where('sk2.bulan', $bulan)
            ->groupBy('sk2.tahun', 'sk2.kategori')
            ->get();

        if ($result2->isEmpty()) {
            $latestMonth = DB::table('summary_kategori_2')->where('tahun', $tahun)->max('bulan');
            if ($latestMonth) {
                $result2 = DB::table('summary_kategori_2 as sk2')
                    ->select('sk2.tahun', 'sk2.kategori', DB::raw('SUM(sk2.jml_jukir) as jml_jukir'), DB::raw('SUM(sk2.jml_titik) as jml_titik'))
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
                DB::raw('SUM(COALESCE(sk3.target_awal, sk3.target)) as target_awal'),
                DB::raw('SUM(sk3.pencapaian) as pencapaian'),
                DB::raw('SUM(sk3.selisih) as selisih'),
                DB::raw('SUM(sk3.persentase) as persentase')
            )
            ->where('sk3.tahun', $tahun)
            ->groupBy('sk3.tahun', 'sk3.kategori')
            ->get();

        return $result1->map(function ($item) use ($result2, $result3) {
            $matchingItem = $result2->where('tahun', $item->tahun)->where('kategori', $item->kategori)->first();
            $item->jml_jukir = $matchingItem ? $matchingItem->jml_jukir : 0;
            $item->jml_titik = $matchingItem ? $matchingItem->jml_titik : 0;

            $matchingItem3 = $result3->where('tahun', $item->tahun)->where('kategori', $item->kategori)->first();
            if ($matchingItem3) {
                $item->target = $matchingItem3->target;
                $item->target_awal = $matchingItem3->target_awal;
                $item->is_perubahan = ($matchingItem3->target_awal > 0 && $matchingItem3->target_awal != $matchingItem3->target);
                $item->pencapaian = $matchingItem3->pencapaian;
                $item->selisih = $matchingItem3->selisih;
                $item->persentase = $matchingItem3->persentase;
            } else {
                $item->target = 0;
                $item->target_awal = 0;
                $item->is_perubahan = false;
                $item->pencapaian = 0;
                $item->selisih = 0;
                $item->persentase = 0;
            }

            return $item;
        });
    }

    public function getKategoriTKPData(int $tahun, int $bulan): Collection
    {
        $result1 = DB::table('summary_kategori as sk1')
            ->select(
                'sk1.tahun',
                DB::raw("CASE WHEN sk1.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sk1.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END as sub_kategori"),
                DB::raw('SUM(sk1.tunai) as total_tunai'),
                DB::raw('SUM(sk1.jml_trx) as total_jml_trx'),
                DB::raw('SUM(sk1.non_tunai) as total_non_tunai'),
                DB::raw('SUM(sk1.total) as total')
            )
            ->where('sk1.tahun', $tahun)
            ->where('sk1.kategori', 'TKP')
            ->groupBy('sk1.tahun', DB::raw("CASE WHEN sk1.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sk1.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END"))
            ->get();

        $result2 = DB::table('summary_kategori_2 as sk2')
            ->select(
                'sk2.tahun',
                DB::raw("CASE WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END as sub_kategori"),
                DB::raw('SUM(sk2.jml_jukir) as jml_jukir'),
                DB::raw('SUM(sk2.jml_titik) as jml_titik')
            )
            ->where('sk2.tahun', $tahun)
            ->where('sk2.bulan', $bulan)
            ->where('sk2.kategori', 'TKP')
            ->groupBy('sk2.tahun', DB::raw("CASE WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END"))
            ->get();

        if ($result2->isEmpty()) {
            $latestMonth = DB::table('summary_kategori_2')->where('tahun', $tahun)->where('kategori', 'TKP')->max('bulan');
            if ($latestMonth) {
                $result2 = DB::table('summary_kategori_2 as sk2')
                    ->select(
                        'sk2.tahun',
                        DB::raw("CASE WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END as sub_kategori"),
                        DB::raw('SUM(sk2.jml_jukir) as jml_jukir'),
                        DB::raw('SUM(sk2.jml_titik) as jml_titik')
                    )
                    ->where('sk2.tahun', $tahun)
                    ->where('sk2.bulan', $latestMonth)
                    ->where('sk2.kategori', 'TKP')
                    ->groupBy('sk2.tahun', DB::raw("CASE WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END"))
                    ->get();
            }
        }

        return $result1->map(function ($item) use ($result2) {
            $matchingItem = $result2->where('tahun', $item->tahun)->where('sub_kategori', $item->sub_kategori)->first();
            $item->jml_jukir = $matchingItem ? $matchingItem->jml_jukir : 0;
            $item->jml_titik = $matchingItem ? $matchingItem->jml_titik : 0;

            return $item;
        });
    }

    public function getKategoriByMonth(int $tahun): Collection
    {
        $result1 = DB::table('summary_kategori as sk')
            ->select('sk.bulan', 'sk.tahun', 'sk.kategori', DB::raw('SUM(sk.tunai) as tunai'), DB::raw('SUM(sk.non_tunai) as non_tunai'), DB::raw('SUM(sk.total) as total'), DB::raw('SUM(sk.jml_trx) as jml_trx'))
            ->where('sk.tahun', $tahun)
            ->groupBy('sk.bulan', 'sk.tahun', 'sk.kategori')
            ->orderBy('sk.bulan', 'asc')
            ->orderBy('sk.kategori', 'asc')
            ->get();

        $result2 = DB::table('summary_kategori_2 as sk2')
            ->select('sk2.bulan', 'sk2.tahun', 'sk2.kategori', DB::raw('SUM(sk2.jml_titik) as jml_titik'), DB::raw('SUM(sk2.jml_jukir) as jml_jukir'))
            ->where('sk2.tahun', $tahun)
            ->groupBy('sk2.bulan', 'sk2.tahun', 'sk2.kategori')
            ->get();

        return $result1->map(function ($item) use ($result2) {
            $match = $result2->where('bulan', $item->bulan)->where('tahun', $item->tahun)->where('kategori', $item->kategori)->first();
            $item->jml_titik = $match ? $match->jml_titik : 0;
            $item->jml_jukir = $match ? $match->jml_jukir : 0;

            return $item;
        });
    }

    public function getKategoriByMonthTKP(int $tahun): Collection
    {
        $result1 = DB::table('summary_kategori as sk')
            ->select(
                'sk.bulan', 'sk.tahun',
                DB::raw("CASE WHEN sk.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sk.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END as sub_kategori"),
                DB::raw('SUM(sk.tunai) as tunai'), DB::raw('SUM(sk.non_tunai) as non_tunai'), DB::raw('SUM(sk.total) as total'), DB::raw('SUM(sk.jml_trx) as jml_trx')
            )
            ->where('sk.tahun', $tahun)
            ->where('sk.kategori', 'TKP')
            ->groupBy('sk.bulan', 'sk.tahun', DB::raw("CASE WHEN sk.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sk.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END"))
            ->orderBy('sk.bulan', 'asc')
            ->get();

        $result2 = DB::table('summary_kategori_2 as sk2')
            ->select(
                'sk2.bulan', 'sk2.tahun',
                DB::raw("CASE WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END as sub_kategori"),
                DB::raw('SUM(sk2.jml_titik) as jml_titik'), DB::raw('SUM(sk2.jml_jukir) as jml_jukir')
            )
            ->where('sk2.tahun', $tahun)
            ->where('sk2.kategori', 'TKP')
            ->groupBy('sk2.bulan', 'sk2.tahun', DB::raw("CASE WHEN sk2.sub_kategori = 'Pasar-TKP' THEN 'Pasar-TKP' WHEN sk2.sub_kategori = 'Taman-TKP' THEN 'Taman-TKP' ELSE 'Pelataran Toko' END"))
            ->get();

        return $result1->map(function ($item) use ($result2) {
            $match = $result2->where('bulan', $item->bulan)->where('tahun', $item->tahun)->where('sub_kategori', $item->sub_kategori)->first();
            $item->jml_titik = $match ? $match->jml_titik : 0;
            $item->jml_jukir = $match ? $match->jml_jukir : 0;

            return $item;
        });
    }
}
