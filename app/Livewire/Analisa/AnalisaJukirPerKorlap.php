<?php

namespace App\Livewire\Analisa;

use App\Exports\AnalisaKorlapExport;
use App\Models\Korlap;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Analisa Data Jukir')]
class AnalisaJukirPerKorlap extends Component
{
    use WithPagination;

    public $perPage = 100;

    public $filterKorlap;

    public $search = '';

    public $korlaps;

    public $bulan;

    public $pecah_bulan;

    public $namaKorlap;

    public $hijau;

    public $kuning;

    public $merah;

    public $total = 0;

    public $ach_hijau;

    public $ach_kuning;

    public $ach_merah = 0;

    public $sortField = 'Total';

    public $sortDirection = 'desc';

    public $sortOrder = 'total_desc';

    protected $rules = [
        'bulan' => 'nullable|string',
    ];

    // realtime validation form
    public function updated($field)
    {
        if ($field === 'bulan' && ! empty($this->bulan)) {
            $this->validateOnly($field);
        }
        $this->resetPage();
    }

    public function getQueryString()
    {
        return [];
    }

    public function updatingFilterKorlap()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingBulan()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function updatingSortOrder()
    {
        $this->resetPage();
    }

    public function updatedSortOrder($value)
    {
        $this->syncSortFromOrder();
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = ($field === 'Total') ? 'desc' : 'asc';
        }

        $mapping = [
            'Total_desc' => 'total_desc',
            'Total_asc' => 'total_asc',
            'lokasi_parkir_asc' => 'lokasi_asc',
            'lokasi_parkir_desc' => 'lokasi_desc',
            'titik_parkir_asc' => 'titik_asc',
            'titik_parkir_desc' => 'titik_desc',
            'nama_jukir_asc' => 'nama_asc',
            'nama_jukir_desc' => 'nama_desc',
        ];
        $key = $this->sortField.'_'.$this->sortDirection;
        $this->sortOrder = $mapping[$key] ?? '';
        $this->resetPage();
    }

    protected function syncSortFromOrder(): void
    {
        switch ($this->sortOrder) {
            case 'total_desc':
                $this->sortField = 'Total';
                $this->sortDirection = 'desc';
                break;
            case 'total_asc':
                $this->sortField = 'Total';
                $this->sortDirection = 'asc';
                break;
            case 'lokasi_asc':
                $this->sortField = 'lokasi_parkir';
                $this->sortDirection = 'asc';
                break;
            case 'lokasi_desc':
                $this->sortField = 'lokasi_parkir';
                $this->sortDirection = 'desc';
                break;
            case 'titik_asc':
                $this->sortField = 'titik_parkir';
                $this->sortDirection = 'asc';
                break;
            case 'titik_desc':
                $this->sortField = 'titik_parkir';
                $this->sortDirection = 'desc';
                break;
            case 'nama_asc':
                $this->sortField = 'nama_jukir';
                $this->sortDirection = 'asc';
                break;
            case 'nama_desc':
                $this->sortField = 'nama_jukir';
                $this->sortDirection = 'desc';
                break;
        }
    }

    public function render()
    {
        $this->syncSortFromOrder();

        $selectedBulan = ! empty($this->bulan) && str_contains($this->bulan, '-')
            ? $this->bulan
            : Carbon::now()->format('Y-m');

        $this->pecah_bulan = explode('-', $selectedBulan);
        $tahun = (int) $this->pecah_bulan[0];
        $bulanAngka = (int) ($this->pecah_bulan[1] ?? Carbon::now()->format('m'));

        $this->namaKorlap = Korlap::where('id', $this->filterKorlap)->value('nama') ?? 'Semua / Tidak Dipilih';

        $query = DB::table('jukirs')
            ->select(
                DB::raw("jukirs.id, jukirs.nama_jukir, jukirs.status, jukirs.kode_jukir,
                                lokasis.titik_parkir, lokasis.lokasi_parkir, lokasis.jenis_lokasi, korlaps.nama, merchant.merchant_name,
                                summary_jukir_month.potensi, summary_jukir_month.jml_trx, summary_jukir_month.non_tunai as Total,
                                summary_jukir_month.kurang_setor, summary_jukir_month.kompensasi,
                                IF(DATE_FORMAT(jukirs.tgl_pkh_upl, '%Y-%m') <= '{$selectedBulan}', jukirs.uji_petik, jukirs.potensi_harian) as PotensiHarian")
            )
            ->leftJoin('lokasis', 'jukirs.lokasi_id', 'lokasis.id')
            ->leftJoin('merchant', 'jukirs.merchant_id', 'merchant.id')
            ->leftJoin('korlaps', 'korlaps.id', 'lokasis.korlap_id')
            ->leftJoin('summary_jukir_month', function ($join) use ($tahun, $bulanAngka) {
                $join->on('jukirs.id', '=', 'summary_jukir_month.jukir_id')
                    ->where('summary_jukir_month.tahun', $tahun)
                    ->where('summary_jukir_month.bulan', $bulanAngka);
            })
            ->where(function ($query) {
                $query->where('jukirs.nama_jukir', 'like', '%'.$this->search.'%')
                    ->orWhere('merchant.merchant_name', 'like', '%'.$this->search.'%')
                    ->orWhere('lokasis.titik_parkir', 'like', '%'.$this->search.'%')
                    ->orWhere('lokasis.lokasi_parkir', 'like', '%'.$this->search.'%')
                    ->orWhere('jukirs.kode_jukir', 'like', '%'.$this->search.'%');
            })
            ->when($this->filterKorlap, function ($query) {
                $query->where('korlaps.id', $this->filterKorlap);
            })
            ->where('jukirs.status', 'Non-Tunai')
            ->where('summary_jukir_month.ket_jukir', 'Active');

        $direction = strtolower($this->sortDirection) === 'asc' ? 'asc' : 'desc';

        if ($this->sortField === 'lokasi_parkir') {
            $query->orderBy('lokasis.lokasi_parkir', $direction)
                ->orderBy('lokasis.titik_parkir', $direction)
                ->orderBy('jukirs.nama_jukir', 'asc');
        } elseif ($this->sortField === 'titik_parkir') {
            $query->orderBy('lokasis.titik_parkir', $direction)
                ->orderBy('lokasis.lokasi_parkir', $direction)
                ->orderBy('jukirs.nama_jukir', 'asc');
        } elseif ($this->sortField === 'nama_jukir') {
            $query->orderBy('jukirs.nama_jukir', $direction);
        } else {
            $query->orderBy('Total', $direction)
                ->orderBy('jukirs.nama_jukir', 'asc');
        }

        $jukirs = $this->perPage ? $query->take((int) $this->perPage)->get() : $query->get();

        $this->hijau = $jukirs->filter(function ($jukir) {
            return ($jukir->Total + $jukir->kompensasi) >= $jukir->potensi && ($jukir->Total + $jukir->kompensasi) > 0;
        })->count();

        $this->kuning = $jukirs->filter(function ($jukir) {
            return ($jukir->Total + $jukir->kompensasi) < $jukir->potensi && ($jukir->Total + $jukir->kompensasi) > 0;
        })->count();

        $this->merah = $jukirs->filter(function ($jukir) {
            return ($jukir->Total + $jukir->kompensasi) <= 0;
        })->count();

        $this->total = $this->merah + $this->kuning + $this->hijau;

        if ($this->total > 0) {
            $this->ach_hijau = number_format(($this->hijau / $this->total) * 100, 2);
            $this->ach_kuning = number_format(($this->kuning / $this->total) * 100, 2);
            $this->ach_merah = number_format(($this->merah / $this->total) * 100, 2);
        } else {
            $this->ach_hijau = number_format(0, 2);
            $this->ach_kuning = number_format(0, 2);
            $this->ach_merah = number_format(0, 2);
        }

        return view('livewire.analisa.analisa-jukir-per-korlap', [
            'jukirs' => $jukirs,
        ]);
    }

    public function mount()
    {
        $this->korlaps = Korlap::select('id', 'nama')->orderBy('nama', 'asc')->get();

        $this->filterKorlap = $this->korlaps->first()?->id;

        $this->bulan = Carbon::now()->format('Y-m');
    }

    public function exportAnalisaKorlap()
    {
        $selectedBulan = ! empty($this->bulan) && str_contains($this->bulan, '-')
            ? $this->bulan
            : Carbon::now()->format('Y-m');
        $pecah = explode('-', $selectedBulan);
        $tahun = (int) $pecah[0];

        return Excel::download(new AnalisaKorlapExport($tahun, $this->filterKorlap), 'analisa_korlap.xlsx');
    }
}
