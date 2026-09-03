<?php

namespace App\Livewire\Analisa;

use App\Exports\AnalisaTotalJukirExport;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Akumulasi Total Jukir')]
class AnalisaTotalJukir extends Component
{
    use WithPagination;

    public $search = '';

    public $perPage = 25;

    public $sortField = 'nama_jukir';

    public $sortDirection = 'asc';

    public function getQueryString()
    {
        return [];
    }

    public function updated($propertyName)
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    private function buildQuery()
    {
        // Subquery 1: Agregasi dari summary_jukir_month
        $sjmSub = DB::table('summary_jukir_month')
            ->select(
                'jukir_id',
                DB::raw('SUM(potensi) as total_potensi'),
                DB::raw('SUM(non_tunai) as total_non_tunai'),
                DB::raw('SUM(kurang_setor) as total_kurang_setor_sjm'),
                // Kurang setor hanya tahun < 2025 (untuk ditambahkan kompensasi histori)
                DB::raw('SUM(CASE WHEN tahun < 2025 THEN kurang_setor ELSE 0 END) as kurang_setor_before_2025'),
                // Kurang setor tahun >= 2025 (sudah include kompensasi)
                DB::raw('SUM(CASE WHEN tahun >= 2025 THEN kurang_setor ELSE 0 END) as kurang_setor_from_2025')
            )
            ->groupBy('jukir_id');

        // Subquery 2: Kompensasi dari histori_jukir (hanya yang tahun < 2025 untuk ditambahkan ke kurang setor)
        $historiSub = DB::table('histori_jukir')
            ->select(
                'jukir_id',
                DB::raw('SUM(COALESCE(kompensasi, 0)) as total_kompensasi_histori'),
                DB::raw('SUM(CASE WHEN tahun_libur < 2025 THEN COALESCE(kompensasi, 0) ELSE 0 END) as kompensasi_histori_before_2025')
            )
            ->groupBy('jukir_id');

        return DB::table('jukirs')
            ->leftJoin('lokasis', 'jukirs.lokasi_id', '=', 'lokasis.id')
            ->leftJoin('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->leftJoin('merchant', 'jukirs.merchant_id', '=', 'merchant.id')
            ->leftJoin('areas', 'areas.id', '=', 'lokasis.area_id')
            ->leftJoinSub($sjmSub, 'sjm', fn ($join) => $join->on('sjm.jukir_id', '=', 'jukirs.id'))
            ->leftJoinSub($historiSub, 'hj', fn ($join) => $join->on('hj.jukir_id', '=', 'jukirs.id'))
            ->where('jukirs.ket_jukir', '!=', 'Non Active')
            ->where('jukirs.status', 'Non-Tunai')
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($q) use ($search) {
                    $q->where('jukirs.nama_jukir', 'like', $search)
                        ->orWhere('jukirs.kode_jukir', 'like', $search)
                        ->orWhere('lokasis.titik_parkir', 'like', $search)
                        ->orWhere('lokasis.lokasi_parkir', 'like', $search)
                        ->orWhere('merchant.merchant_name', 'like', $search)
                        ->orWhere('korlaps.nama', 'like', $search)
                        ->orWhere('areas.Kecamatan', 'like', $search);
                });
            })
            ->select(
                'jukirs.id',
                'jukirs.nama_jukir',
                'jukirs.kode_jukir',
                'jukirs.status',
                'jukirs.ket_jukir',
                'lokasis.titik_parkir',
                'lokasis.lokasi_parkir',
                DB::raw("COALESCE(korlaps.nama, '-') as korlap"),
                DB::raw("COALESCE(merchant.merchant_name, '-') as merchant_name"),
                DB::raw("COALESCE(areas.Kecamatan, '-') as kecamatan"),
                DB::raw('COALESCE(sjm.total_potensi, 0) as total_potensi'),
                DB::raw('COALESCE(sjm.total_non_tunai, 0) as total_non_tunai'),
                // Kompensasi = hanya dari histori_jukir (sama seperti profil)
                DB::raw('COALESCE(hj.total_kompensasi_histori, 0) as kompensasi_all'),
                // Kurang Setor = (kurang_setor < 2025 + kompensasi_histori < 2025) + kurang_setor >= 2025
                DB::raw('(
                    (COALESCE(sjm.kurang_setor_before_2025, 0) + COALESCE(hj.kompensasi_histori_before_2025, 0))
                    + COALESCE(sjm.kurang_setor_from_2025, 0)
                ) as kurang_setor_all')
            )
            ->orderBy(
                $this->sortField === 'kurang_setor_all' ? 'kurang_setor_all' : 'jukirs.nama_jukir',
                $this->sortDirection
            );
    }

    public function render()
    {
        $query = $this->buildQuery();

        // Hitung ringkasan total (sebelum pagination)
        $summaryQuery = clone $query;
        $summary = DB::query()->fromSub($summaryQuery, 'sub')->selectRaw('
            SUM(total_potensi) as grand_potensi,
            SUM(total_non_tunai) as grand_non_tunai,
            SUM(kompensasi_all) as grand_kompensasi,
            SUM(kurang_setor_all) as grand_kurang_setor,
            COUNT(*) as grand_total_jukir
        ')->first();

        $jukirs = $query->paginate($this->perPage);

        return view('livewire.analisa.analisa-total-jukir', [
            'jukirs' => $jukirs,
            'summary' => $summary,
        ]);
    }

    public function mount()
    {
        //
    }

    public function exportExcel()
    {
        return Excel::download(
            new AnalisaTotalJukirExport($this->search, $this->sortField, $this->sortDirection),
            'analisa_total_jukir_'.date('Ymd_His').'.xlsx'
        );
    }
}
