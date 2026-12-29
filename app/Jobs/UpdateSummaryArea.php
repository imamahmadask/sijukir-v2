<?php

namespace App\Jobs;

use App\Models\Area;
use App\Models\Jukir;
use App\Models\SummaryArea;
use App\Models\SummaryAreaMonth;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class UpdateSummaryArea implements ShouldBeUniqueUntilProcessing, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 86400;

    public int $tries = 3;

    public int $timeout = 300;

    protected int $tahun;

    protected int $bulan;

    public function __construct($tahun, $bulan)
    {
        $this->tahun = (int) $tahun;
        $this->bulan = (int) $bulan;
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
        $areas = Area::all();

        $awal = Carbon::parse('2021-01-01')->startOfMonth();
        $akhir = Carbon::parse($this->tahun.'-'.$this->bulan.'-01')->endOfMonth();

        $periodYm = sprintf('%04d-%02d', $this->tahun, $this->bulan);

        $potensiMonth = Jukir::selectRaw(
            "area_id, SUM(IF(potensi_bulanan_upl > 0 AND tgl_pkh_upl IS NOT NULL AND DATE_FORMAT(tgl_pkh_upl, '%Y-%m') <= ?, potensi_bulanan_upl, potensi_bulanan)) as total_potensi",
            [$periodYm]
        )
            ->whereBetween('tgl_perjanjian', [$awal, $akhir])
            ->where('ket_jukir', '!=', 'Non Active')
            ->groupBy('area_id')
            ->pluck('total_potensi', 'area_id');

        $nonTunaiData = TransNonTunai::select('area_id', DB::raw('SUM(total_nilai) as nontunai'), DB::raw('COUNT(total_nilai) as jml_trx'))
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('status', 'SUCCEED')
            ->groupBy('area_id')
            ->get()
            ->keyBy('area_id');

        $tunaiData = TransaksiTunai::select('area_id', DB::raw('SUM(jumlah_transaksi) as total_tunai'))
            ->whereYear('tgl_transaksi', $this->tahun)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->groupBy('area_id')
            ->pluck('total_tunai', 'area_id');

        $isHistoricalMonth = Carbon::createFromDate($this->tahun, $this->bulan, 1)->format('Y-m') < Carbon::now()->format('Y-m');
        $existingAreaMonths = SummaryAreaMonth::where('tahun', $this->tahun)
            ->where('bulan', $this->bulan)
            ->get()
            ->keyBy('area_id');

        foreach ($areas as $data) {
            $potensi = (int) $potensiMonth->get($data->id, 0);
            $nontunai = isset($nonTunaiData[$data->id]) ? (int) $nonTunaiData[$data->id]->nontunai : 0;
            $jmlTrx = isset($nonTunaiData[$data->id]) ? (int) $nonTunaiData[$data->id]->jml_trx : 0;
            $tunai = (int) $tunaiData->get($data->id, 0);
            $total = $tunai + $nontunai;

            if ($isHistoricalMonth) {
                if (isset($existingAreaMonths[$data->id])) {
                    $existingSam = $existingAreaMonths[$data->id];
                    $lockedPotensi = (int) $existingSam->potensi;
                    $kurangSetor = $nontunai - $lockedPotensi;

                    if (
                        (int) $existingSam->tunai !== $tunai ||
                        (int) $existingSam->jml_trx !== $jmlTrx ||
                        (int) $existingSam->non_tunai !== $nontunai ||
                        (int) $existingSam->total !== $total ||
                        (int) $existingSam->kurang_setor !== $kurangSetor
                    ) {
                        $existingSam->update([
                            'tunai' => $tunai,
                            'jml_trx' => $jmlTrx,
                            'non_tunai' => $nontunai,
                            'total' => $total,
                            'kurang_setor' => $kurangSetor,
                        ]);
                    }
                } elseif ($total > 0 || $jmlTrx > 0) {
                    SummaryAreaMonth::create([
                        'area_id' => $data->id,
                        'bulan' => $this->bulan,
                        'tahun' => $this->tahun,
                        'potensi' => 0,
                        'tunai' => $tunai,
                        'jml_trx' => $jmlTrx,
                        'non_tunai' => $nontunai,
                        'total' => $total,
                        'kurang_setor' => 0,
                    ]);
                }

                continue;
            }

            SummaryAreaMonth::updateOrCreate(
                ['area_id' => $data->id, 'bulan' => $this->bulan, 'tahun' => $this->tahun],
                [
                    'potensi' => $potensi,
                    'tunai' => $tunai,
                    'jml_trx' => $jmlTrx,
                    'non_tunai' => $nontunai,
                    'total' => $total,
                    'kurang_setor' => $nontunai - $potensi,
                ]
            );
        }

        $summaryMonthAggregates = SummaryAreaMonth::select('area_id', DB::raw('SUM(jml_trx) as total_jml_trx'), DB::raw('SUM(non_tunai) as total_non_tunai'), DB::raw('SUM(tunai) as total_tunai'))
            ->where('tahun', $this->tahun)
            ->groupBy('area_id')
            ->get()
            ->keyBy('area_id');

        $endOfYear = "{$this->tahun}-12-31";

        $potensiYear = Jukir::selectRaw(
            'area_id, SUM(IF(potensi_bulanan_upl > 0 AND tgl_pkh_upl IS NOT NULL AND YEAR(tgl_pkh_upl) <= ?, potensi_bulanan_upl, potensi_bulanan)) as total_potensi',
            [$this->tahun]
        )
            ->whereNotNull('tgl_perjanjian')
            ->where('tgl_perjanjian', '<=', $endOfYear)
            ->where(function ($q) use ($endOfYear) {
                $q->whereNull('tgl_nonactive')
                    ->orWhere('tgl_nonactive', '>', $endOfYear);
            })
            ->groupBy('area_id')
            ->pluck('total_potensi', 'area_id');

        $jukirCount = Jukir::select('lokasis.area_id', DB::raw('COUNT(DISTINCT jukirs.id) as total_jukir'))
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->whereNotNull('jukirs.tgl_perjanjian')
            ->where('jukirs.tgl_perjanjian', '<=', $endOfYear)
            ->where(function ($q) use ($endOfYear) {
                $q->whereNull('jukirs.tgl_nonactive')
                    ->orWhere('jukirs.tgl_nonactive', '>', $endOfYear);
            })
            ->groupBy('lokasis.area_id')
            ->pluck('total_jukir', 'area_id');

        $titikCount = Jukir::select('lokasis.area_id', DB::raw('COUNT(DISTINCT lokasis.id) as total_titik'))
            ->join('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->whereNotNull('jukirs.tgl_perjanjian')
            ->where('jukirs.tgl_perjanjian', '<=', $endOfYear)
            ->where(function ($q) use ($endOfYear) {
                $q->whereNull('jukirs.tgl_nonactive')
                    ->orWhere('jukirs.tgl_nonactive', '>', $endOfYear);
            })
            ->groupBy('lokasis.area_id')
            ->pluck('total_titik', 'area_id');

        $isHistoricalYear = $this->tahun < (int) Carbon::now()->format('Y');
        $existingAreas = SummaryArea::where('tahun', $this->tahun)->get()->keyBy('area_id');

        foreach ($areas as $data) {
            $agg = $summaryMonthAggregates[$data->id] ?? null;
            $tunaiYear = $agg ? (int) $agg->total_tunai : 0;
            $jmlTrxYear = $agg ? (int) $agg->total_jml_trx : 0;
            $nonTunaiYear = $agg ? (int) $agg->total_non_tunai : 0;
            $totalYear = $nonTunaiYear + $tunaiYear;

            if (($isHistoricalYear || $isHistoricalMonth) && isset($existingAreas[$data->id])) {
                $existingSa = $existingAreas[$data->id];
                if (
                    (int) $existingSa->tunai !== $tunaiYear ||
                    (int) $existingSa->jml_trx !== $jmlTrxYear ||
                    (int) $existingSa->non_tunai !== $nonTunaiYear ||
                    (int) $existingSa->total !== $totalYear
                ) {
                    $existingSa->update([
                        'tunai' => $tunaiYear,
                        'jml_trx' => $jmlTrxYear,
                        'non_tunai' => $nonTunaiYear,
                        'total' => $totalYear,
                    ]);
                }

                continue;
            }

            SummaryArea::updateOrCreate(['area_id' => $data->id, 'tahun' => $this->tahun], [
                'area' => $data->Kecamatan,
                'potensi' => $potensiYear->get($data->id, 0),
                'tunai' => $tunaiYear,
                'jml_trx' => $jmlTrxYear,
                'non_tunai' => $nonTunaiYear,
                'total' => $totalYear,
                'jukirs' => $jukirCount->get($data->id, 0),
                'titik' => $titikCount->get($data->id, 0),
            ]);
        }

        info('Update Summary Area Success');
    }
}
