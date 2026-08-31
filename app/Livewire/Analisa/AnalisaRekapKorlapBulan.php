<?php

namespace App\Livewire\Analisa;

use App\Models\Area;
use App\Models\Jukir;
use App\Models\SummaryKorlap;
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

    public function render()
    {
        $this->pecah_bulan = explode('-', $this->bulan);

        $status_lock = SummaryKorlap::where('tahun', $this->pecah_bulan[0])
            ->where('bulan', $this->pecah_bulan[1])
            ->first();

        $this->is_locked = $status_lock ? $status_lock->is_locked : false;
        $this->version = $status_lock ? $status_lock->version : 1;
        $this->revision_reason = $status_lock ? $status_lock->revision_reason : '';

        // $data = SummaryKorlap::select(
        //     'korlaps.nama as korlap',
        //     'korlaps.status as status',
        //     'areas.Kecamatan as wilayah',
        //     'summary_korlaps.jml_jukir',
        //     'summary_korlaps.hijau',
        //     'summary_korlaps.kuning',
        //     'summary_korlaps.merah',
        //     'summary_korlaps.ach_hijau',
        //     'summary_korlaps.ach_kuning',
        //     'summary_korlaps.ach_merah'
        // )
        // ->join('korlaps', 'korlaps.id', '=', 'summary_korlaps.korlap_id')
        // ->join('lokasis', 'korlaps.id', '=', 'lokasis.korlap_id')
        // ->join('areas', 'areas.id', '=', 'lokasis.area_id')
        // ->where('summary_korlaps.tahun', $this->pecah_bulan[0])
        // ->where('summary_korlaps.bulan', $this->pecah_bulan[1])
        // ->where(function ($query) {
        //     $query->where('korlaps.nama', 'like', '%'.$this->search.'%');
        // })
        // ->where(function ($query) {
        //     $query->orWhere('areas.kode', 'like', '%'.$this->filterKecamatan.'%');
        // })
        // ->where(function ($query) {
        //     if ($this->filterStatus) {
        //         $query->where('korlaps.status', $this->filterStatus);
        //     }
        // })
        // ->orderBy('ach_hijau', 'Desc')
        // ->orderBy('ach_kuning', 'Desc')
        // ->orderBy('ach_merah', 'Desc')
        // ->distinct()
        // ->get();

        $data = SummaryKorlap::select(
            'korlaps.nama as korlap',
            'korlaps.status as status',
            'areas.Kecamatan as wilayah',
            'summary_korlaps.jml_jukir',
            'summary_korlaps.hijau',
            'summary_korlaps.kuning',
            'summary_korlaps.merah',
            'summary_korlaps.ach_hijau',
            'summary_korlaps.ach_kuning',
            'summary_korlaps.ach_merah'
        )
            ->selectRaw('
            (
                ((summary_korlaps.hijau * 9) +
                (summary_korlaps.kuning * 3))
                / NULLIF(summary_korlaps.jml_jukir, 0)
            ) as skor_akhir
        ')
            ->join('korlaps', 'korlaps.id', '=', 'summary_korlaps.korlap_id')
            ->join('lokasis', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->join('areas', 'areas.id', '=', 'lokasis.area_id')
            ->where('summary_korlaps.tahun', $this->pecah_bulan[0])
            ->where('summary_korlaps.bulan', $this->pecah_bulan[1])
            ->where(function ($query) {
                $query->where('korlaps.nama', 'like', '%'.$this->search.'%');
            })
            ->where(function ($query) {
                $query->orWhere('areas.kode', 'like', '%'.$this->filterKecamatan.'%');
            })
            ->where(function ($query) {
                if ($this->filterStatus) {
                    $query->where('korlaps.status', $this->filterStatus);
                }
            })
            ->orderByDesc('skor_akhir')
            ->distinct()
            ->get();

        return view('livewire.analisa.analisa-rekap-korlap-bulan', [
            'data' => $data,
        ]);
    }

    public function mount()
    {
        $this->bulan = Carbon::now()->format('Y-m');

        $this->kecamatans = Area::all();
    }

    public function importSummaryKorlap($year, $month)
    {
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
            ->where(function ($query) {
                $query->where('korlaps.nama', 'like', '%'.$this->search.'%');
            })
            ->where(function ($query) {
                $query->orWhere('areas.kode', 'like', '%'.$this->filterKecamatan.'%');
            })
            ->groupBy('korlaps.id')
            ->groupBy('areas.Kecamatan')
            ->orderBy('PersentaseHijau', 'Desc')
            ->orderBy('PersentaseKuning', 'Desc')
            ->get();

        foreach ($datas as $data) {
            // Check if current version is locked
            $latestSummary = SummaryKorlap::withoutGlobalScope('current')
                ->where('korlap_id', $data->korlap)
                ->where('bulan', $month)
                ->where('tahun', $year)
                ->orderBy('version', 'desc')
                ->first();

            if ($latestSummary && $latestSummary->is_current && $latestSummary->is_locked) {
                continue; // Laporan aktif sudah di-lock, lewati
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

    public function lockBulan()
    {
        SummaryKorlap::where('bulan', $this->pecah_bulan[1])
            ->where('tahun', $this->pecah_bulan[0])
            ->update(['is_locked' => true]);

        $this->is_locked = true;
        session()->flash('success', 'Data laporan bulan ini berhasil dikunci.');
    }

    public function buatRevisi()
    {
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

        // Jalankan import ulang (di background atau langsung)
        $this->importSummaryKorlap($this->pecah_bulan[0], $this->pecah_bulan[1]);

        $this->input_revision_reason = '';
        session()->flash('success', 'Revisi berhasil dibuat. Data telah dikalkulasi ulang dengan versi terbaru.');
    }
}
