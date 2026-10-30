<?php

namespace App\Services;

use App\Models\HistoriJukir;
use App\Models\Jukir;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AnomalyDetectionService
{
    public const RULE_STOP_PAYING = 'stop_paying';   // W = 0 && B > 0

    public const RULE_CHRONIC = 'chronic';           // W = 0 && B = 0

    public const RULE_DROP_50 = 'drop_50';           // W > 0 && W < 0.5 * (B / 4)

    public function getAnomalies(): array
    {
        return Cache::remember('jukir_anomalies_latest', now()->addHour(), function () {
            // Reference date: latest transaction date in DB (to account for batch import lag)
            $latestTrx = DB::table('trans_non_tunai')
                ->where('tgl_transaksi', '>=', now()->subDays(60))
                ->max('tgl_transaksi');

            $refDate = $latestTrx ? Carbon::parse($latestTrx) : Carbon::now();
            $wEnd = $refDate->copy()->endOfDay();
            $wStart = $refDate->copy()->subDays(6)->startOfDay();

            $bEnd = $refDate->copy()->subDays(7)->endOfDay();
            $bStart = $refDate->copy()->subDays(34)->startOfDay();

            // Aggregated transactions for Window W
            $wTotals = DB::table('trans_non_tunai')
                ->where('status', 'SUCCEED')
                ->whereBetween('tgl_transaksi', [$wStart, $wEnd])
                ->select('merchant_id', DB::raw('SUM(total_nilai) as total'), DB::raw('COUNT(*) as count'))
                ->groupBy('merchant_id')
                ->get()
                ->keyBy('merchant_id');

            // Aggregated transactions for Baseline B (4 weeks)
            $bTotals = DB::table('trans_non_tunai')
                ->where('status', 'SUCCEED')
                ->whereBetween('tgl_transaksi', [$bStart, $bEnd])
                ->select('merchant_id', DB::raw('SUM(total_nilai) as total'), DB::raw('COUNT(*) as count'))
                ->groupBy('merchant_id')
                ->get()
                ->keyBy('merchant_id');

            // Latest transaction per merchant
            $lastTrxDates = DB::table('trans_non_tunai')
                ->where('status', 'SUCCEED')
                ->where('tgl_transaksi', '>=', $refDate->copy()->subDays(90))
                ->select('merchant_id', DB::raw('MAX(tgl_transaksi) as last_trx'))
                ->groupBy('merchant_id')
                ->pluck('last_trx', 'merchant_id');

            // Active leave records overlapping with W
            $leaveJukirIds = HistoriJukir::whereNotNull('tgl_awal_libur')
                ->whereNotNull('tgl_akhir_libur')
                ->where('tgl_awal_libur', '<=', $wEnd->toDateString())
                ->where('tgl_akhir_libur', '>=', $wStart->toDateString())
                ->pluck('jukir_id')
                ->flip()
                ->toArray();

            // Query active Non-Tunai Jukirs
            $jukirs = Jukir::with(['lokasi.area', 'lokasi.korlap', 'merchant'])
                ->where('ket_jukir', 'Active')
                ->where('status', 'Non-Tunai')
                ->whereNotNull('merchant_id')
                ->get();

            $anomalies = [];
            $counts = [
                self::RULE_STOP_PAYING => 0,
                self::RULE_CHRONIC => 0,
                self::RULE_DROP_50 => 0,
            ];

            foreach ($jukirs as $j) {
                // Skip if currently on registered leave
                if (isset($leaveJukirIds[$j->id])) {
                    continue;
                }

                // Skip if QR was newly issued during or after Window W
                if (! empty($j->tgl_terbit_qr) && Carbon::parse($j->tgl_terbit_qr)->gt($wStart)) {
                    continue;
                }

                $mId = $j->merchant_id;
                $oldMId = $j->old_merchant_id;

                $wVal = (float) (($wTotals[$mId]->total ?? 0) + ($oldMId && isset($wTotals[$oldMId]) ? $wTotals[$oldMId]->total : 0));
                $wCount = (int) (($wTotals[$mId]->count ?? 0) + ($oldMId && isset($wTotals[$oldMId]) ? $wTotals[$oldMId]->count : 0));

                $bVal = (float) (($bTotals[$mId]->total ?? 0) + ($oldMId && isset($bTotals[$oldMId]) ? $bTotals[$oldMId]->total : 0));
                $bCount = (int) (($bTotals[$mId]->count ?? 0) + ($oldMId && isset($bTotals[$oldMId]) ? $bTotals[$oldMId]->count : 0));

                $bWeeklyAvg = $bVal / 4.0;
                $lastTrx = $lastTrxDates[$mId] ?? ($oldMId ? ($lastTrxDates[$oldMId] ?? null) : null);

                $rule = null;
                $severity = 'warning';
                $description = '';
                $pctChange = 0.0;

                if ($wVal == 0 && $bVal > 0) {
                    $rule = self::RULE_STOP_PAYING;
                    $severity = 'critical';
                    $pctChange = -100.0;
                    $description = 'Tidak ada setoran 7 hari terakhir (sebelumnya aktif rata-rata Rp '.number_format($bWeeklyAvg).'/minggu)';
                } elseif ($wVal == 0 && $bVal == 0) {
                    $rule = self::RULE_CHRONIC;
                    $severity = 'danger';
                    $pctChange = -100.0;
                    $description = 'Nihil transaksi selama lebih dari 35 hari terakhir (anomali kronis)';
                } elseif ($wVal > 0 && $bWeeklyAvg > 0 && $wVal < (0.5 * $bWeeklyAvg)) {
                    $rule = self::RULE_DROP_50;
                    $severity = 'warning';
                    $pctChange = round((($wVal - $bWeeklyAvg) / $bWeeklyAvg) * 100, 1);
                    $description = 'Penerimaan anjlok '.abs($pctChange).'% dibanding rata-rata 4 minggu sebelumnya';
                }

                if ($rule !== null) {
                    $counts[$rule]++;
                    $anomalies[] = [
                        'jukir_id' => $j->id,
                        'nama_jukir' => $j->nama_jukir,
                        'kode_jukir' => $j->kode_jukir,
                        'merchant_name' => $j->merchant->merchant_name ?? '-',
                        'titik_parkir' => $j->lokasi->titik_parkir ?? '-',
                        'lokasi_parkir' => $j->lokasi->lokasi_parkir ?? '-',
                        'korlap_nama' => $j->lokasi->korlap->nama ?? '-',
                        'korlap_id' => $j->lokasi->korlap_id ?? null,
                        'kecamatan' => $j->lokasi->area->Kecamatan ?? '-',
                        'area_id' => $j->lokasi->area_id ?? null,
                        'rule' => $rule,
                        'severity' => $severity,
                        'w_total' => $wVal,
                        'w_count' => $wCount,
                        'b_weekly_avg' => round($bWeeklyAvg),
                        'pct_change' => $pctChange,
                        'last_trx' => $lastTrx,
                        'description' => $description,
                        'potensi_harian' => $j->uji_petik > 0 ? $j->uji_petik : $j->potensi_harian,
                    ];
                }
            }

            // Sort by severity (critical first, then drop percentage)
            usort($anomalies, function ($a, $b) {
                $order = ['critical' => 1, 'warning' => 2, 'danger' => 3];
                $sevDiff = ($order[$a['severity']] ?? 9) <=> ($order[$b['severity']] ?? 9);
                if ($sevDiff !== 0) {
                    return $sevDiff;
                }

                return $b['b_weekly_avg'] <=> $a['b_weekly_avg'];
            });

            $counts['total'] = count($anomalies);
            $counts['total_weekly_risk'] = (float) array_sum(array_column($anomalies, 'b_weekly_avg'));

            return [
                'ref_date' => $refDate->toDateTimeString(),
                'w_start' => $wStart->toDateString(),
                'w_end' => $wEnd->toDateString(),
                'window' => [
                    'ref_date' => $refDate->format('d M Y'),
                    'window_start' => $wStart->format('d M Y'),
                    'window_end' => $wEnd->format('d M Y'),
                    'baseline_start' => $bStart->format('d M Y'),
                    'baseline_end' => $bEnd->format('d M Y'),
                ],
                'active_jukirs_count' => $jukirs->count(),
                'total_anomalies' => count($anomalies),
                'counts' => $counts,
                'items' => $anomalies,
                'anomalies' => $anomalies,
            ];
        });
    }

    public function clearCache(): void
    {
        Cache::forget('jukir_anomalies_latest');
    }
}
