<?php

namespace App\Services;

use App\Models\SummaryJukirMonth;
use App\Support\ComplianceBadge;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class JukirComplianceScoreService
{
    public function calculateJukirScore(int $jukirId, int $tahun, bool $excludeCurrentMonth = true): array
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('m');

        $query = SummaryJukirMonth::where('jukir_id', $jukirId)
            ->where('tahun', $tahun);

        if ($excludeCurrentMonth && $tahun === $currentYear) {
            $query->where('bulan', '<', $currentMonth);
        }

        $row = $query->selectRaw('
            SUM(potensi) as total_potensi,
            SUM(tunai) as total_tunai,
            SUM(non_tunai) as total_non_tunai,
            SUM(kompensasi) as total_kompensasi,
            SUM(total) as total_realisasi,
            SUM(jml_trx) as total_trx,
            COUNT(id) as bulan_count
        ')->first();

        $potensi = (float) ($row->total_potensi ?? 0);
        $tunai = (float) ($row->total_tunai ?? 0);
        $nonTunai = (float) ($row->total_non_tunai ?? 0);
        $kompensasi = (float) ($row->total_kompensasi ?? 0);
        $totalSetoran = $tunai + $nonTunai + $kompensasi;

        $score = ($potensi > 0) ? round(($totalSetoran / $potensi) * 100, 2) : 0.0;
        $badge = ComplianceBadge::fromScore($score);

        return [
            'jukir_id' => $jukirId,
            'tahun' => $tahun,
            'score' => $score,
            'badge' => $badge,
            'potensi' => $potensi,
            'tunai' => $tunai,
            'non_tunai' => $nonTunai,
            'kompensasi' => $kompensasi,
            'total_setoran' => $totalSetoran,
            'selisih' => $totalSetoran - $potensi,
            'bulan_count' => (int) ($row->bulan_count ?? 0),
        ];
    }

    public function getScoresForJukirIds(array $jukirIds, int $tahun): array
    {
        if (empty($jukirIds)) {
            return [];
        }

        $currentYear = (int) date('Y');
        $currentMonth = (int) date('m');

        $query = DB::table('summary_jukir_month')
            ->whereIn('jukir_id', $jukirIds)
            ->where('tahun', $tahun);

        if ($tahun === $currentYear) {
            $query->where('bulan', '<', $currentMonth);
        }

        $rows = $query->selectRaw('
            jukir_id,
            SUM(potensi) as total_potensi,
            SUM(tunai) as total_tunai,
            SUM(non_tunai) as total_non_tunai,
            SUM(kompensasi) as total_kompensasi
        ')
            ->groupBy('jukir_id')
            ->get();

        $scores = [];
        foreach ($rows as $r) {
            $potensi = (float) $r->total_potensi;
            $setoran = (float) $r->total_tunai + (float) $r->total_non_tunai + (float) $r->total_kompensasi;
            $score = ($potensi > 0) ? round(($setoran / $potensi) * 100, 2) : 0.0;
            $scores[$r->jukir_id] = [
                'score' => $score,
                'badge' => ComplianceBadge::fromScore($score),
                'potensi' => $potensi,
                'setoran' => $setoran,
            ];
        }

        // Fill missing
        foreach ($jukirIds as $id) {
            if (! isset($scores[$id])) {
                $scores[$id] = [
                    'score' => 0.0,
                    'badge' => ComplianceBadge::Pembinaan,
                    'potensi' => 0.0,
                    'setoran' => 0.0,
                ];
            }
        }

        return $scores;
    }

    public function getLeaderboard(int $tahun, ?string $badgeFilter = null, ?int $korlapId = null, ?int $areaId = null, int $limit = 50): Collection
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('m');

        $query = DB::table('summary_jukir_month')
            ->join('jukirs', 'jukirs.id', '=', 'summary_jukir_month.jukir_id')
            ->leftJoin('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->leftJoin('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->leftJoin('areas', 'areas.id', '=', 'lokasis.area_id')
            ->where('summary_jukir_month.tahun', $tahun)
            ->where('jukirs.ket_jukir', 'Active');

        if ($tahun === $currentYear) {
            $query->where('summary_jukir_month.bulan', '<', $currentMonth);
        }

        if ($korlapId) {
            $query->where('lokasis.korlap_id', $korlapId);
        }

        if ($areaId) {
            $query->where('lokasis.area_id', $areaId);
        }

        $rawRows = $query->selectRaw('
            jukirs.id as jukir_id,
            jukirs.nama_jukir,
            jukirs.kode_jukir,
            jukirs.status,
            lokasis.titik_parkir,
            lokasis.lokasi_parkir,
            korlaps.nama as korlap_nama,
            areas.Kecamatan as kecamatan,
            SUM(summary_jukir_month.potensi) as total_potensi,
            SUM(summary_jukir_month.tunai) as total_tunai,
            SUM(summary_jukir_month.non_tunai) as total_non_tunai,
            SUM(summary_jukir_month.kompensasi) as total_kompensasi,
            SUM(summary_jukir_month.total) as total_realisasi,
            SUM(summary_jukir_month.jml_trx) as total_trx
        ')
            ->groupBy('jukirs.id', 'jukirs.nama_jukir', 'jukirs.kode_jukir', 'jukirs.status', 'lokasis.titik_parkir', 'lokasis.lokasi_parkir', 'korlaps.nama', 'areas.Kecamatan')
            ->havingRaw('total_potensi > 0')
            ->get();

        $mapped = $rawRows->map(function ($row) {
            $potensi = (float) $row->total_potensi;
            $tunai = (float) $row->total_tunai;
            $nonTunai = (float) $row->total_non_tunai;
            $kompensasi = (float) $row->total_kompensasi;
            $setoran = $tunai + $nonTunai + $kompensasi;
            $score = ($potensi > 0) ? round(($setoran / $potensi) * 100, 2) : 0.0;
            $badge = ComplianceBadge::fromScore($score);

            $row->potensi = $potensi;
            $row->tunai = $tunai;
            $row->non_tunai = $nonTunai;
            $row->kompensasi = $kompensasi;
            $row->score = $score;
            $row->badge = $badge;
            $row->total_setoran = $setoran;
            $row->selisih = $setoran - $potensi;

            return $row;
        });

        if ($badgeFilter) {
            $mapped = $mapped->filter(fn ($item) => $item->badge->value === $badgeFilter);
        }

        return $mapped->sortByDesc('score')->values()->take($limit);
    }

    public function getDistribution(int $tahun): array
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('m');

        return Cache::remember("jukir_compliance_dist_{$tahun}", now()->addMinutes(15), function () use ($tahun, $currentYear, $currentMonth) {
            $query = DB::table('summary_jukir_month')
                ->where('tahun', $tahun)
                ->where('ket_jukir', '!=', 'Non Active');

            if ($tahun === $currentYear) {
                $query->where('bulan', '<', $currentMonth);
            }

            $rows = $query->selectRaw('
                jukir_id,
                SUM(potensi) as p,
                SUM(tunai) + SUM(non_tunai) + SUM(COALESCE(kompensasi, 0)) as s
            ')
                ->groupBy('jukir_id')
                ->havingRaw('p > 0')
                ->get();

            $dist = [
                ComplianceBadge::Platinum->value => 0,
                ComplianceBadge::Gold->value => 0,
                ComplianceBadge::Silver->value => 0,
                ComplianceBadge::Bronze->value => 0,
                ComplianceBadge::Pembinaan->value => 0,
            ];

            foreach ($rows as $r) {
                $score = ($r->p > 0) ? ($r->s / $r->p) * 100 : 0;
                $badge = ComplianceBadge::fromScore($score);
                $dist[$badge->value]++;
            }

            return [
                'total_jukirs' => $rows->count(),
                'distribution' => $dist,
                'Platinum' => $dist[ComplianceBadge::Platinum->value] ?? 0,
                'Gold' => $dist[ComplianceBadge::Gold->value] ?? 0,
                'Silver' => $dist[ComplianceBadge::Silver->value] ?? 0,
                'Bronze' => $dist[ComplianceBadge::Bronze->value] ?? 0,
                'Pembinaan' => $dist[ComplianceBadge::Pembinaan->value] ?? 0,
            ];
        });
    }
}
