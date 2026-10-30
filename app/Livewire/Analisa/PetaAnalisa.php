<?php

namespace App\Livewire\Analisa;

use App\Models\Area;
use App\Models\Lokasi;
use App\Services\AnomalyDetectionService;
use App\Services\JukirComplianceScoreService;
use App\Support\ComplianceBadge;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Peta GIS Analisa Wilayah & Kepatuhan')]
class PetaAnalisa extends Component
{
    public int $tahun;

    public function mount(): void
    {
        $this->tahun = (int) date('Y');
    }

    public function getMapDataProperty(AnomalyDetectionService $anomalyService, JukirComplianceScoreService $scoreService): array
    {
        $tahun = $this->tahun;

        return Cache::remember("admin_gis_map_data_{$tahun}", now()->addMinutes(15), function () use ($tahun, $anomalyService, $scoreService): array {
            // 1. Get Anomalies mapping by jukir_id
            $anomaliesRaw = $anomalyService->getAnomalies();
            $anomalyMap = [];
            foreach ($anomaliesRaw['anomalies'] ?? [] as $anom) {
                $anomalyMap[$anom['jukir_id']] = $anom;
            }

            // 2. Query Locations with active jukir
            $locations = Lokasi::with([
                'kelurahan:id,kelurahan',
                'area:id,Kecamatan',
                'korlap:id,nama',
                'jukir' => function ($q) {
                    $q->select('id', 'lokasi_id', 'merchant_id', 'nama_jukir', 'kode_jukir', 'status', 'ket_jukir')
                        ->where('ket_jukir', '!=', 'Non Active')
                        ->with('merchant:id,merchant_name');
                },
            ])
                ->whereNotNull('kord_lat')
                ->whereNotNull('kord_long')
                ->get();

            $jukirIds = $locations->flatMap(fn ($l) => $l->jukir->pluck('id'))->filter()->unique()->toArray();
            $scores = $scoreService->getScoresForJukirIds($jukirIds, $tahun);

            $markers = [];
            $stats = [
                'total' => 0,
                'patuh' => 0,
                'sedang' => 0,
                'pembinaan' => 0,
                'anomali' => 0,
            ];

            foreach ($locations as $loc) {
                $lat = is_numeric($loc->kord_lat) ? round((float) $loc->kord_lat, 6) : null;
                $lng = is_numeric($loc->kord_long) ? round((float) $loc->kord_long, 6) : null;

                if (! $lat || ! $lng || abs($lat) > 90 || abs($lng) > 180) {
                    continue;
                }

                $jukir = $loc->jukir->first();
                $jukirId = $jukir?->id;
                $scoreInfo = $jukirId ? ($scores[$jukirId] ?? null) : null;
                $score = $scoreInfo['score'] ?? 0.0;
                $badge = $scoreInfo['badge'] ?? ComplianceBadge::Pembinaan;
                $hasAnomaly = $jukirId && isset($anomalyMap[$jukirId]);
                $anomalyInfo = $hasAnomaly ? $anomalyMap[$jukirId] : null;

                // Color tier
                if ($score >= 90) {
                    $tier = 'green';
                    $stats['patuh']++;
                } elseif ($score >= 75) {
                    $tier = 'yellow';
                    $stats['sedang']++;
                } else {
                    $tier = 'red';
                    $stats['pembinaan']++;
                }

                if ($hasAnomaly) {
                    $stats['anomali']++;
                }

                $nameLower = strtolower(($loc->titik_parkir ?? '').' '.($loc->lokasi_parkir ?? ''));
                $categoryTag = 'Tepi Jalan Umum';
                if ($loc->jenis_lokasi === 'TKP') {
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
                    }
                }

                $stats['total']++;

                $markers[] = [
                    'id' => $loc->id,
                    'slug' => $loc->slug,
                    'titik_parkir' => $loc->titik_parkir,
                    'lokasi_parkir' => $loc->lokasi_parkir,
                    'lat' => $lat,
                    'lng' => $lng,
                    'kecamatan' => $loc->area->Kecamatan ?? '-',
                    'kelurahan' => $loc->kelurahan->kelurahan ?? '-',
                    'korlap' => $loc->korlap->nama ?? '-',
                    'jenis_lokasi' => $loc->jenis_lokasi,
                    'category_tag' => $categoryTag,
                    'jukir_id' => $jukirId,
                    'nama_jukir' => $jukir->nama_jukir ?? '-',
                    'merchant_name' => $jukir?->merchant?->merchant_name ?? '-',
                    'kode_jukir' => $jukir->kode_jukir ?? '-',
                    'jukir_status' => $jukir->status ?? '-',
                    'score' => $score,
                    'badge_label' => $badge->label(),
                    'tier' => $tier,
                    'potensi' => $scoreInfo['potensi'] ?? 0,
                    'setoran' => $scoreInfo['setoran'] ?? 0,
                    'has_anomaly' => $hasAnomaly,
                    'anomaly_rule' => $anomalyInfo['rule'] ?? null,
                    'anomaly_desc' => $anomalyInfo['description'] ?? null,
                ];
            }

            return [
                'markers' => $markers,
                'stats' => $stats,
            ];
        });
    }

    public function render()
    {
        return view('livewire.analisa.peta-analisa', [
            'mapPayload' => $this->mapData,
            'areas' => Area::orderBy('Kecamatan')->get(),
        ]);
    }
}
