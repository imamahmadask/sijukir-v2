<?php

namespace Tests\Unit;

use App\Services\KorlapScoreService;
use PHPUnit\Framework\TestCase;

class KorlapScoreServiceTest extends TestCase
{
    public function test_score_constants_match_agreed_90_to_10_specification(): void
    {
        $this->assertSame(9.0, KorlapScoreService::WEIGHT_HIJAU);
        $this->assertSame(3.0, KorlapScoreService::WEIGHT_KUNING);
        $this->assertSame(0.0, KorlapScoreService::WEIGHT_MERAH);
        $this->assertSame(9.0, KorlapScoreService::MAX_SCORE);
        $this->assertSame(0.90, KorlapScoreService::RATIO_MUTU);
        $this->assertSame(0.10, KorlapScoreService::RATIO_BEBAN);
    }

    public function test_extreme_category_boundaries(): void
    {
        // 100% Hijau + max workload = 9.0
        $allGreen = KorlapScoreService::calculateAll(50, 0, 50, 50);
        $this->assertEqualsWithDelta(9.0, $allGreen['skor_mutu'], 0.0001);
        $this->assertEqualsWithDelta(9.0, $allGreen['skor_beban'], 0.0001);
        $this->assertEqualsWithDelta(9.0, $allGreen['skor_akhir'], 0.0001);

        // 100% Kuning -> mutu = 3.0
        $allYellow = KorlapScoreService::calculateAll(0, 50, 50, 50);
        $this->assertEqualsWithDelta(3.0, $allYellow['skor_mutu'], 0.0001);
        $this->assertEqualsWithDelta(9.0, $allYellow['skor_beban'], 0.0001);
        $this->assertEqualsWithDelta(3.6, $allYellow['skor_akhir'], 0.0001);

        // 100% Merah -> mutu = 0.0
        $allRed = KorlapScoreService::calculateAll(0, 0, 50, 50);
        $this->assertEqualsWithDelta(0.0, $allRed['skor_mutu'], 0.0001);
        $this->assertEqualsWithDelta(9.0, $allRed['skor_beban'], 0.0001);
        $this->assertEqualsWithDelta(0.9, $allRed['skor_akhir'], 0.0001);
    }

    public function test_january_2026_real_sample_scores_with_90_to_10_ratio(): void
    {
        // Ismawan Hadi: 44 jukir, 37H, 2K, 5M, max = 52
        $ismawan = KorlapScoreService::calculateAll(37, 2, 44, 52);
        $this->assertEqualsWithDelta(7.70, $ismawan['skor_mutu'], 0.01);
        $this->assertEqualsWithDelta(7.62, $ismawan['skor_beban'], 0.01);
        $this->assertEqualsWithDelta(7.70, $ismawan['skor_akhir'], 0.01);

        // Rino Pebriantara: 52 jukir (max), 20H, 29K, 3M, max = 52
        $rino = KorlapScoreService::calculateAll(20, 29, 52, 52);
        $this->assertEqualsWithDelta(5.13, $rino['skor_mutu'], 0.01);
        $this->assertEqualsWithDelta(9.00, $rino['skor_beban'], 0.01);
        $this->assertEqualsWithDelta(5.52, $rino['skor_akhir'], 0.01);

        // Alfian Indra Gazali: 45 jukir, 13H, 16K, 16M, max = 52
        $alfian = KorlapScoreService::calculateAll(13, 16, 45, 52);
        $this->assertEqualsWithDelta(3.67, $alfian['skor_mutu'], 0.01);
        $this->assertEqualsWithDelta(7.79, $alfian['skor_beban'], 0.01);
        $this->assertEqualsWithDelta(4.08, $alfian['skor_akhir'], 0.01);
    }

    public function test_zero_division_and_overflow_guards(): void
    {
        $zeroJukir = KorlapScoreService::calculateAll(0, 0, 0, 52);
        $this->assertSame(0.0, $zeroJukir['skor_mutu']);
        $this->assertSame(0.0, $zeroJukir['skor_beban']);
        $this->assertSame(0.0, $zeroJukir['skor_akhir']);

        $zeroMax = KorlapScoreService::calculateAll(10, 5, 20, 0);
        $this->assertEqualsWithDelta(5.25, $zeroMax['skor_mutu'], 0.0001);
        $this->assertSame(0.0, $zeroMax['skor_beban']);
        $this->assertEqualsWithDelta(4.725, $zeroMax['skor_akhir'], 0.0001);

        // Clamps skor_beban to MAX_SCORE if jmlJukir ever exceeds maxJukir
        $this->assertSame(9.0, KorlapScoreService::calculateSkorBeban(60, 50));
    }

    public function test_largest_remainder_percentage_rounding_always_sums_to_100(): void
    {
        // Ismawan Hadi Total 2026: 71.7489%, 16.1435%, 12.1076% -> 72%, 16%, 12% (sum 100%)
        $ismawan = KorlapScoreService::roundPercentagesToWhole(71.7489, 16.1435, 12.1076);
        $this->assertSame(['hijau' => 72, 'kuning' => 16, 'merah' => 12], $ismawan);
        $this->assertSame(100, array_sum($ismawan));

        // Puji Hariadi Mei-Sep 2026: 76.7241%, 22.8448%, 0.4310% -> min 1% for non-zero merah => 76%, 23%, 1% (sum 100%)
        $pujiMeiSep = KorlapScoreService::roundPercentagesToWhole(76.7241, 22.8448, 0.4310);
        $this->assertSame(['hijau' => 76, 'kuning' => 23, 'merah' => 1], $pujiMeiSep);
        $this->assertSame(100, array_sum($pujiMeiSep));

        // Zaenudin hypothetical 1 merah out of 216 (0.4630%): min 1% for merah => 48%, 51%, 1% (sum 100%)
        $zaenudinHyp = KorlapScoreService::roundPercentagesToWhole(48.6111, 50.9259, 0.4630);
        $this->assertSame(['hijau' => 48, 'kuning' => 51, 'merah' => 1], $zaenudinHyp);
        $this->assertSame(100, array_sum($zaenudinHyp));

        // Two sub-1% buckets pushing sum over 100 before trim: 99.2%, 0.4%, 0.4% -> 98%, 1%, 1% (sum 100%)
        $twoSubOne = KorlapScoreService::roundPercentagesToWhole(99.2, 0.4, 0.4);
        $this->assertSame(['hijau' => 98, 'kuning' => 1, 'merah' => 1], $twoSubOne);
        $this->assertSame(100, array_sum($twoSubOne));

        // Puji Hariadi Jun-Sep 2026: 77.8947%, 22.1053%, 0% -> genuine zero stays 0% => 78%, 22%, 0% (sum 100%)
        $pujiJunSep = KorlapScoreService::roundPercentagesToWhole(77.8947, 22.1053, 0.0);
        $this->assertSame(['hijau' => 78, 'kuning' => 22, 'merah' => 0], $pujiJunSep);
        $this->assertSame(100, array_sum($pujiJunSep));

        // Equal thirds: 33.3333 each -> 34%, 33%, 33% (sum 100%)
        $thirds = KorlapScoreService::roundPercentagesToWhole(100 / 3, 100 / 3, 100 / 3);
        $this->assertSame(['hijau' => 34, 'kuning' => 33, 'merah' => 33], $thirds);
        $this->assertSame(100, array_sum($thirds));

        // All zeros (empty month) -> 0%, 0%, 0%
        $empty = KorlapScoreService::roundPercentagesToWhole(0.0, 0.0, 0.0);
        $this->assertSame(['hijau' => 0, 'kuning' => 0, 'merah' => 0], $empty);
    }
}
