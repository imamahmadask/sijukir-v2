<?php

namespace App\Jobs;

use App\Models\Jukir;
use App\Models\Korlap;
use App\Models\SummaryKorlapWeekly;
use App\Services\PotensiService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateSummaryKorlapWeekly implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 300;

    protected int $tahun;

    protected int $bulan;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = (int) $bulan;
        $this->tahun = (int) $tahun;
    }

    public function uniqueId(): string
    {
        return "{$this->tahun}-{$this->bulan}";
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $lastDay = Carbon::create($this->tahun, $this->bulan)->endOfMonth()->day;

            $weeks = [
                1 => ['start' => 1, 'end' => 7],
                2 => ['start' => 8, 'end' => 14],
                3 => ['start' => 15, 'end' => 21],
                4 => ['start' => 22, 'end' => $lastDay],
            ];

            $lokasiCounts = DB::table('lokasis')
                ->select('korlap_id', DB::raw('count(*) as total'))
                ->groupBy('korlap_id')
                ->pluck('total', 'korlap_id');

            $isHistoricalMonth = Carbon::createFromDate($this->tahun, $this->bulan, 1)->format('Y-m') < Carbon::now()->format('Y-m');

            $allJukirs = Jukir::select(
                'jukirs.id',
                'jukirs.merchant_id',
                'jukirs.old_merchant_id',
                'jukirs.potensi_harian',
                'jukirs.uji_petik',
                'jukirs.potensi_bulanan',
                'jukirs.potensi_bulanan_upl',
                'jukirs.tgl_pkh_upl',
                'jukirs.hari_kerja_bulan',
                'jukirs.hari_libur',
                'lokasis.korlap_id',
                'summary_jukir_month.ket_jukir',
                'summary_jukir_month.potensi as sjm_potensi'
            )
                ->join('lokasis', 'jukirs.lokasi_id', '=', 'lokasis.id')
                ->leftJoin('summary_jukir_month', function ($join) {
                    $join->on('summary_jukir_month.jukir_id', '=', 'jukirs.id')
                        ->where('summary_jukir_month.bulan', $this->bulan)
                        ->where('summary_jukir_month.tahun', $this->tahun);
                })
                ->where('jukirs.status', 'Non-Tunai')
                ->get();

            $jukirsByKorlap = $allJukirs->groupBy('korlap_id');
            $allJukirIds = $allJukirs->pluck('id')->unique()->toArray();

            $monthStart = Carbon::create($this->tahun, $this->bulan, 1)->startOfDay();
            $monthEnd = Carbon::create($this->tahun, $this->bulan, $lastDay)->endOfDay();

            $allHistori = collect();
            if (! empty($allJukirIds)) {
                $allHistori = DB::table('histori_jukir')
                    ->whereIn('jukir_id', $allJukirIds)
                    ->where('tgl_awal_libur', '<=', $monthEnd)
                    ->where('tgl_akhir_libur', '>=', $monthStart)
                    ->get()
                    ->groupBy('jukir_id');
            }

            $korlaps = Korlap::select('id')->get();

            foreach ($weeks as $weekNum => $range) {
                $startDate = Carbon::create($this->tahun, $this->bulan, $range['start'])->startOfDay();
                $endDate = Carbon::create($this->tahun, $this->bulan, $range['end'])->endOfDay();

                $transaksiMingguan = DB::table('trans_non_tunai')
                    ->where('status', 'SUCCEED')
                    ->whereBetween('tgl_transaksi', [$startDate, $endDate])
                    ->select('merchant_id', DB::raw('SUM(total_nilai) as total'))
                    ->groupBy('merchant_id')
                    ->pluck('total', 'merchant_id');

                $transaksiKumulatif = DB::table('trans_non_tunai')
                    ->where('status', 'SUCCEED')
                    ->whereBetween('tgl_transaksi', [$monthStart, $endDate])
                    ->select('merchant_id', DB::raw('SUM(total_nilai) as total'))
                    ->groupBy('merchant_id')
                    ->pluck('total', 'merchant_id');

                $existingWeekly = SummaryKorlapWeekly::where('tahun', $this->tahun)
                    ->where('bulan', $this->bulan)
                    ->where('minggu', $weekNum)
                    ->get()
                    ->keyBy('korlap_id');

                foreach ($korlaps as $korlap) {
                    $jukirs = $jukirsByKorlap->get($korlap->id, collect());

                    $totalPotensi = 0;
                    $totalPencapaian = 0;
                    $totalKompensasi = 0;
                    $jmlJukirAktif = 0;
                    $hijau = 0;
                    $kuning = 0;
                    $merah = 0;

                    $jmlTitik = $lokasiCounts->get($korlap->id, 0);

                    foreach ($jukirs as $jukir) {
                        $isAktif = ($jukir->ket_jukir == 'Active');
                        if ($isAktif) {
                            $jmlJukirAktif++;
                        }

                        $pencapaianMingguan1 = $transaksiMingguan->has($jukir->merchant_id) ? $transaksiMingguan->get($jukir->merchant_id) : 0;
                        $pencapaianMingguan2 = $transaksiMingguan->has($jukir->old_merchant_id) ? $transaksiMingguan->get($jukir->old_merchant_id) : 0;
                        $pencapaianJukirMingguan = $pencapaianMingguan1 + $pencapaianMingguan2;

                        $kompensasiJukirMingguan = 0;

                        $pencapaianKumulatif1 = $transaksiKumulatif->has($jukir->merchant_id) ? $transaksiKumulatif->get($jukir->merchant_id) : 0;
                        $pencapaianKumulatif2 = $transaksiKumulatif->has($jukir->old_merchant_id) ? $transaksiKumulatif->get($jukir->old_merchant_id) : 0;
                        $pencapaianJukirKumulatif = $pencapaianKumulatif1 + $pencapaianKumulatif2;

                        $kompensasiJukirKumulatif = 0;

                        if ($allHistori->has($jukir->id)) {
                            foreach ($allHistori->get($jukir->id) as $histori) {
                                $liburStart = Carbon::parse($histori->tgl_awal_libur);
                                $liburEnd = Carbon::parse($histori->tgl_akhir_libur);

                                $overlapStartMingguan = $liburStart->max($startDate);
                                $overlapEndMingguan = $liburEnd->min($endDate);
                                if ($overlapStartMingguan <= $overlapEndMingguan) {
                                    $daysMingguan = $overlapStartMingguan->diffInDays($overlapEndMingguan) + 1;
                                    $kompensasiJukirMingguan += $daysMingguan * $histori->potensi_harian;
                                }

                                $overlapStartKumulatif = $liburStart->max($monthStart);
                                $overlapEndKumulatif = $liburEnd->min($endDate);
                                if ($overlapStartKumulatif <= $overlapEndKumulatif) {
                                    $daysKumulatif = $overlapStartKumulatif->diffInDays($overlapEndKumulatif) + 1;
                                    $kompensasiJukirKumulatif += $daysKumulatif * $histori->potensi_harian;
                                }
                            }
                        }

                        $existingSjmPotensi = $jukir->sjm_potensi !== null ? (int) $jukir->sjm_potensi : null;
                        $masterPotensiBulanan = PotensiService::resolveMonthlyPotensi(
                            $jukir,
                            $this->tahun,
                            $this->bulan,
                            $existingSjmPotensi
                        );
                        $potensiBulanan = ($isHistoricalMonth && $jukir->sjm_potensi !== null)
                            ? (int) $jukir->sjm_potensi
                            : $masterPotensiBulanan;
                        $potensiMingguan = $isAktif ? ($potensiBulanan / 4) : 0;

                        if ($isAktif) {
                            $totalKumulatif = $pencapaianJukirKumulatif + $kompensasiJukirKumulatif;

                            if ($totalKumulatif >= $potensiBulanan && $totalKumulatif > 0) {
                                $hijau++;
                            } elseif ($totalKumulatif < $potensiBulanan && $totalKumulatif > 0) {
                                $kuning++;
                            } else {
                                $merah++;
                            }

                            $totalPotensi += $potensiMingguan;
                            $totalPencapaian += $pencapaianJukirMingguan;
                            $totalKompensasi += $kompensasiJukirMingguan;
                        }
                    }

                    if ($isHistoricalMonth && isset($existingWeekly[$korlap->id])) {
                        $existing = $existingWeekly[$korlap->id];
                        $lockedPotensi = (int) $existing->potensi;
                        $totalSetoran = $totalPencapaian + $totalKompensasi;
                        $kurangSetor = $totalSetoran - $lockedPotensi;
                        if ($kurangSetor > 0) {
                            $kurangSetor = 0;
                        }
                        $ach = $lockedPotensi > 0 ? ($totalSetoran / $lockedPotensi) * 100 : 0;

                        if (
                            (int) $existing->hijau !== $hijau ||
                            (int) $existing->kuning !== $kuning ||
                            (int) $existing->merah !== $merah ||
                            (int) $existing->pencapaian !== (int) $totalPencapaian ||
                            (int) $existing->kompensasi !== (int) $totalKompensasi ||
                            (int) $existing->kurang_setor !== (int) $kurangSetor
                        ) {
                            $existing->update([
                                'hijau' => $hijau,
                                'kuning' => $kuning,
                                'merah' => $merah,
                                'pencapaian' => $totalPencapaian,
                                'kompensasi' => $totalKompensasi,
                                'kurang_setor' => $kurangSetor,
                                'ach' => $ach,
                            ]);
                        }

                        continue;
                    }

                    $totalSetoran = $totalPencapaian + $totalKompensasi;
                    $kurangSetor = $totalSetoran - $totalPotensi;
                    if ($kurangSetor > 0) {
                        $kurangSetor = 0;
                    }

                    $ach = $totalPotensi > 0 ? ($totalSetoran / $totalPotensi) * 100 : 0;

                    SummaryKorlapWeekly::updateOrCreate(
                        [
                            'korlap_id' => $korlap->id,
                            'tahun' => $this->tahun,
                            'bulan' => $this->bulan,
                            'minggu' => $weekNum,
                        ],
                        [
                            'jml_jukir' => $jmlJukirAktif,
                            'jml_titik' => $jmlTitik,
                            'hijau' => $hijau,
                            'kuning' => $kuning,
                            'merah' => $merah,
                            'potensi' => $totalPotensi,
                            'pencapaian' => $totalPencapaian,
                            'kompensasi' => $totalKompensasi,
                            'kurang_setor' => $kurangSetor,
                            'ach' => $ach,
                        ]
                    );
                }
            }

            Log::info("Update Summary Korlap Weekly Success for Month: {$this->bulan}, Year: {$this->tahun}");
        } catch (\Throwable $e) {
            Log::error("Update Summary Korlap Weekly Failed for Month: {$this->bulan}, Year: {$this->tahun}. Error: {$e->getMessage()} on line {$e->getLine()}");
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Job UpdateSummaryKorlapWeekly truly failed: '.$exception->getMessage(), [
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
        ]);
    }
}
