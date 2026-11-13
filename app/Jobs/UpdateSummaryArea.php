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
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class UpdateSummaryArea implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $uniqueFor = 1800;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $tahun;

    protected $bulan;

    public function __construct($tahun, $bulan)
    {
        $this->tahun = $tahun;
        $this->bulan = $bulan;
    }

    public function uniqueId(): string
    {
        return "{$this->tahun}-{$this->bulan}";
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $areas = Area::all();

        $awal = Carbon::parse('2021-01-01')->startOfMonth();
        $akhir = Carbon::parse($this->tahun.'-'.$this->bulan.'-01')->endOfMonth();

        // 1. Grouped Potensi (Month Specific) - Filtering by tgl_perjanjian like original
        $potensiMonth = Jukir::select('area_id', DB::raw('SUM(IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan)) as total_potensi'))
            ->whereBetween('tgl_perjanjian', [$awal, $akhir])
            ->where('ket_jukir', '!=', 'Non Active')
            ->groupBy('area_id')
            ->pluck('total_potensi', 'area_id');

        // 2. Grouped NonTunai & jml_trx
        $nonTunaiData = TransNonTunai::select('area_id', DB::raw('SUM(total_nilai) as nontunai'), DB::raw('COUNT(total_nilai) as jml_trx'))
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('status', 'SUCCEED')
            ->groupBy('area_id')
            ->get()
            ->keyBy('area_id');

        // 3. Grouped Tunai
        $tunaiData = TransaksiTunai::select('area_id', DB::raw('SUM(jumlah_transaksi) as total_tunai'))
            ->whereYear('tgl_transaksi', $this->tahun)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->groupBy('area_id')
            ->pluck('total_tunai', 'area_id');

        foreach ($areas as $data) {
            $potensi = $potensiMonth->get($data->id, 0);
            $nontunai = isset($nonTunaiData[$data->id]) ? $nonTunaiData[$data->id]->nontunai : 0;
            $jml_trx = isset($nonTunaiData[$data->id]) ? $nonTunaiData[$data->id]->jml_trx : 0;
            $tunai = $tunaiData->get($data->id, 0);

            SummaryAreaMonth::updateOrCreate(
                ['area_id' => $data->id, 'bulan' => $this->bulan, 'tahun' => $this->tahun],
                [
                    'potensi' => $potensi,
                    'tunai' => $tunai,
                    'jml_trx' => $jml_trx,
                    'non_tunai' => $nontunai,
                    'total' => ($tunai + $nontunai),
                    'kurang_setor' => $nontunai - $potensi,
                ]
            );
        }

        // 4. Update SummaryArea (Year wide)
        $summaryMonthAggregates = SummaryAreaMonth::select('area_id', DB::raw('SUM(jml_trx) as total_jml_trx'), DB::raw('SUM(non_tunai) as total_non_tunai'), DB::raw('SUM(tunai) as total_tunai'))
            ->where('tahun', $this->tahun)
            ->groupBy('area_id')
            ->get()
            ->keyBy('area_id');

        $endOfYear = "$this->tahun-12-31";

        $potensiYear = Jukir::select('area_id', DB::raw('SUM(IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan)) as total_potensi'))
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

        foreach ($areas as $data) {
            $agg = isset($summaryMonthAggregates[$data->id]) ? $summaryMonthAggregates[$data->id] : null;

            SummaryArea::updateOrCreate(['area_id' => $data->id, 'tahun' => $this->tahun], [
                'area' => $data->Kecamatan,
                'potensi' => $potensiYear->get($data->id, 0),
                'jml_trx' => $agg ? $agg->total_jml_trx : 0,
                'non_tunai' => $agg ? $agg->total_non_tunai : 0,
                'total' => $agg ? ($agg->total_non_tunai + $agg->total_tunai) : 0,
                'jukirs' => $jukirCount->get($data->id, 0),
                'titik' => $titikCount->get($data->id, 0),
            ]);
        }

        info('Update Summary Area Success');
    }
}
