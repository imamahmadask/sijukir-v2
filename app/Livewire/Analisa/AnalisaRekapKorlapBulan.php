<?php

namespace App\Livewire\Analisa;

use App\Models\Area;
use App\Models\Jukir;
use App\Models\SummaryKorlap;
use App\Services\KorlapScoreService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Analisa Rekap Bulan')]
class AnalisaRekapKorlapBulan extends Component
{
    public $search = '';

    public $filterKecamatan;

    public $filterStatus;

    public $kecamatans;

    public $bulan;

    public $pecah_bulan;

    public $is_locked = false;

    public $version = 1;

    public $revision_reason = '';

    public $input_revision_reason = '';

    protected $rules = [
        'bulan' => 'required|after_or_equal:2022-01',
    ];

    protected function authorizeAdmin(): void
    {
        if (! Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }

    public function updated($field): void
    {
        // triggers live update
    }

    public function render()
    {
        $parts = explode('-', (string) $this->bulan);
        $tahun = isset($parts[0]) && is_numeric($parts[0]) ? (int) $parts[0] : (int) date('Y');
        $bulanAngka = isset($parts[1]) && is_numeric($parts[1]) ? (int) $parts[1] : (int) date('m');

        $this->pecah_bulan = [
            (string) $tahun,
            str_pad((string) $bulanAngka, 2, '0', STR_PAD_LEFT),
        ];

        $status_lock = SummaryKorlap::where('tahun', $tahun)
            ->where('bulan', $bulanAngka)
            ->first();

        $this->is_locked = $status_lock ? (bool) $status_lock->is_locked : false;
        $this->version = $status_lock ? (int) $status_lock->version : 1;
        $this->revision_reason = $status_lock ? (string) $status_lock->revision_reason : '';

        $maxJukir = KorlapScoreService::getMaxJukirForMonth($tahun, $bulanAngka);

        $data = SummaryKorlap::select(
            'summary_korlaps.id',
            'summary_korlaps.korlap_id',
            'korlaps.nama as korlap',
            'korlaps.status as status',
            DB::raw("COALESCE(areas.Kecamatan, '-') as wilayah"),
            'summary_korlaps.jml_jukir',
            'summary_korlaps.hijau',
            'summary_korlaps.kuning',
            'summary_korlaps.merah',
            'summary_korlaps.ach_hijau',
            'summary_korlaps.ach_kuning',
            'summary_korlaps.ach_merah'
        )
            ->join('korlaps', 'korlaps.id', '=', 'summary_korlaps.korlap_id')
            ->leftJoinSub(
                DB::table('lokasis')->select('korlap_id', DB::raw('MIN(area_id) as area_id'))->groupBy('korlap_id'),
                'klok',
                'klok.korlap_id',
                '=',
                'korlaps.id'
            )
            ->leftJoin('areas', 'areas.id', '=', 'klok.area_id')
            ->where('summary_korlaps.tahun', $tahun)
            ->where('summary_korlaps.bulan', $bulanAngka)
            ->when($this->search, function ($query): void {
                $query->where('korlaps.nama', 'like', '%'.$this->search.'%');
            })
            ->when($this->filterKecamatan, function ($query): void {
                $query->whereExists(function ($subQuery): void {
                    $subQuery->select(DB::raw(1))
                        ->from('lokasis')
                        ->join('areas as filter_areas', 'filter_areas.id', '=', 'lokasis.area_id')
                        ->whereColumn('lokasis.korlap_id', 'summary_korlaps.korlap_id')
                        ->where('filter_areas.kode', 'like', '%'.$this->filterKecamatan.'%');
                });
            })
            ->when($this->filterStatus, function ($query): void {
                $query->where('korlaps.status', $this->filterStatus);
            })
            ->get()
            ->map(function ($item) use ($maxJukir) {
                $scores = KorlapScoreService::calculateAll(
                    (int) $item->hijau,
                    (int) $item->kuning,
                    (int) $item->jml_jukir,
                    $maxJukir
                );

                $item->skor_mutu = $scores['skor_mutu'];
                $item->skor_beban = $scores['skor_beban'];
                $item->skor_akhir = $scores['skor_akhir'];

                return $item;
            })
            ->sort(function ($a, $b): int {
                return ($b->skor_akhir <=> $a->skor_akhir)
                    ?: ($b->skor_mutu <=> $a->skor_mutu)
                    ?: ((int) $b->jml_jukir <=> (int) $a->jml_jukir)
                    ?: strcmp((string) $a->korlap, (string) $b->korlap);
            })
            ->values();

        return view('livewire.analisa.analisa-rekap-korlap-bulan', [
            'data' => $data,
            'maxJukir' => $maxJukir,
        ]);
    }

    public function mount(): void
    {
        $this->bulan = Carbon::now()->format('Y-m');

        $this->kecamatans = Area::orderBy('Kecamatan')->get();
    }

    public function importSummaryKorlap($year, $month): void
    {
        $this->authorizeAdmin();

        $datas = Jukir::select('korlaps.id as korlap', 'areas.Kecamatan as wilayah',
            DB::raw('COUNT(summary_jukir_month.jukir_id) as Jml_Jukir'),
            DB::raw('COUNT(CASE WHEN (summary_jukir_month.non_tunai + COALESCE(summary_jukir_month.kompensasi, 0)) >= summary_jukir_month.potensi AND (summary_jukir_month.non_tunai + COALESCE(summary_jukir_month.kompensasi, 0)) > 0 THEN 1 END) as Hijau'),
            DB::raw('COUNT(CASE WHEN (summary_jukir_month.non_tunai + COALESCE(summary_jukir_month.kompensasi, 0)) < summary_jukir_month.potensi AND (summary_jukir_month.non_tunai + COALESCE(summary_jukir_month.kompensasi, 0)) > 0 THEN 1 END) as Kuning'),
            DB::raw('COUNT(CASE WHEN (summary_jukir_month.non_tunai + COALESCE(summary_jukir_month.kompensasi, 0)) = 0 THEN 1 END) as Merah'),
            DB::raw('(COUNT(CASE WHEN (summary_jukir_month.non_tunai + COALESCE(summary_jukir_month.kompensasi, 0)) >= summary_jukir_month.potensi AND (summary_jukir_month.non_tunai + COALESCE(summary_jukir_month.kompensasi, 0)) > 0 THEN 1 END) / NULLIF(COUNT(jukirs.id), 0) * 100) as PersentaseHijau'),
            DB::raw('(COUNT(CASE WHEN (summary_jukir_month.non_tunai + COALESCE(summary_jukir_month.kompensasi, 0)) < summary_jukir_month.potensi AND (summary_jukir_month.non_tunai + COALESCE(summary_jukir_month.kompensasi, 0)) > 0 THEN 1 END) / NULLIF(COUNT(jukirs.id), 0) * 100) as PersentaseKuning'),
            DB::raw('(COUNT(CASE WHEN (summary_jukir_month.non_tunai + COALESCE(summary_jukir_month.kompensasi, 0)) = 0 THEN 1 END) / NULLIF(COUNT(jukirs.id), 0) * 100) as PersentaseMerah')
        )
            ->leftJoin('lokasis', 'jukirs.lokasi_id', 'lokasis.id')
            ->leftJoin('merchant', 'jukirs.merchant_id', 'merchant.id')
            ->leftJoin('korlaps', 'korlaps.id', 'lokasis.korlap_id')
            ->leftJoin('areas', 'areas.id', 'lokasis.area_id')
            ->leftJoin('summary_jukir_month', 'jukirs.id', 'summary_jukir_month.jukir_id')
            ->where('summary_jukir_month.tahun', $year)
            ->where('summary_jukir_month.bulan', $month)
            ->where('summary_jukir_month.ket_jukir', 'Active')
            ->where('jukirs.status', 'Non-Tunai')
            ->groupBy('korlaps.id')
            ->groupBy('areas.Kecamatan')
            ->orderBy('PersentaseHijau', 'Desc')
            ->orderBy('PersentaseKuning', 'Desc')
            ->get();

        foreach ($datas as $data) {
            $latestSummary = SummaryKorlap::withoutGlobalScope('current')
                ->where('korlap_id', $data->korlap)
                ->where('bulan', $month)
                ->where('tahun', $year)
                ->orderBy('version', 'desc')
                ->first();

            if ($latestSummary && $latestSummary->is_current && $latestSummary->is_locked) {
                continue;
            }

            $version = $latestSummary ? $latestSummary->version : 1;

            SummaryKorlap::updateOrCreate(
                [
                    'korlap_id' => $data->korlap,
                    'bulan' => $month,
                    'tahun' => $year,
                    'version' => $version,
                ],
                [
                    'jml_jukir' => $data->Jml_Jukir,
                    'hijau' => $data->Hijau,
                    'kuning' => $data->Kuning,
                    'merah' => $data->Merah,
                    'ach_hijau' => $data->PersentaseHijau,
                    'ach_kuning' => $data->PersentaseKuning,
                    'ach_merah' => $data->PersentaseMerah,
                ]
            );
        }
    }

    public function lockBulan(): void
    {
        $this->authorizeAdmin();

        SummaryKorlap::where('bulan', $this->pecah_bulan[1])
            ->where('tahun', $this->pecah_bulan[0])
            ->update(['is_locked' => true]);

        $this->is_locked = true;
        session()->flash('success', 'Data laporan bulan ini berhasil dikunci.');
    }

    public function buatRevisi(): void
    {
        $this->authorizeAdmin();

        $this->validate([
            'input_revision_reason' => 'required|min:5',
        ], [
            'input_revision_reason.required' => 'Alasan revisi harus diisi.',
            'input_revision_reason.min' => 'Alasan revisi minimal 5 karakter.',
        ]);

        $summaries = SummaryKorlap::where('bulan', $this->pecah_bulan[1])
            ->where('tahun', $this->pecah_bulan[0])
            ->get();

        if ($summaries->isEmpty()) {
            session()->flash('error', 'Tidak ada data untuk direvisi.');

            return;
        }

        foreach ($summaries as $summary) {
            $summary->update(['is_current' => false]);

            $newSummary = $summary->replicate();
            $newSummary->version = $summary->version + 1;
            $newSummary->is_current = true;
            $newSummary->is_locked = false;
            $newSummary->revision_reason = $this->input_revision_reason;
            $newSummary->save();
        }

        $this->importSummaryKorlap($this->pecah_bulan[0], $this->pecah_bulan[1]);

        $this->input_revision_reason = '';
        session()->flash('success', 'Revisi berhasil dibuat. Data telah dikalkulasi ulang dengan versi terbaru.');
    }
}
