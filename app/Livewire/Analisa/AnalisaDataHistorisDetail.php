<?php

namespace App\Livewire\Analisa;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Halaman detail list data per tahun untuk Analisa Data Historis.
 *
 * Kriteria setiap tipe diselaraskan dengan perhitungan di
 * App\Jobs\UpdateSummaryJukirTitikTahun agar jumlah data pada list
 * sama dengan angka yang tampil pada chart.
 */
#[Title('Detail Data Historis Jukir & Titik')]
class AnalisaDataHistorisDetail extends Component
{
    use WithPagination;

    public const TIPE = [
        'jukir_terdaftar' => 'Jukir Terdaftar',
        'jukir_non_aktif' => 'Jukir Non-Aktif',
        'titik_baru' => 'Titik Baru',
        'titik_non_aktif' => 'Titik Dinonaktifkan',
    ];

    #[Url]
    public $tahun;

    #[Url]
    public $tipe = 'jukir_terdaftar';

    #[Url(except: '')]
    public $kecamatan = '';

    #[Url(except: '')]
    public $korlap = '';

    #[Url(except: '')]
    public $search = '';

    #[Url(except: 25)]
    public $perPage = 25;

    #[Url(except: '')]
    public $sort = '';

    public function mount(): void
    {
        $this->tahun = (int) ($this->tahun ?: date('Y'));
        if (! array_key_exists($this->tipe, self::TIPE)) {
            $this->tipe = 'jukir_terdaftar';
        }
        $this->normalizeSort();
    }

    public function updatedKecamatan(): void
    {
        $this->resetPage();
    }

    public function updatedKorlap(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function updatedTahun(): void
    {
        $this->resetPage();
    }

    public function updatedSort(): void
    {
        $this->normalizeSort();
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->search = '';
        $this->kecamatan = '';
        $this->korlap = '';
        $this->resetPage();
    }

    public function setTipe(string $tipe): void
    {
        if (array_key_exists($tipe, self::TIPE)) {
            $this->tipe = $tipe;
            $this->sort = $this->defaultSort();
            $this->resetPage();
        }
    }

    /**
     * Toggle sorting dari klik header kolom tanggal ('aktif' / 'nonaktif').
     */
    public function sortBy(string $field): void
    {
        [$currentField, $currentDir] = explode('_', $this->sort);
        $dir = ($currentField === $field && $currentDir === 'asc') ? 'desc' : 'asc';
        $this->sort = "{$field}_{$dir}";
        $this->normalizeSort();
        $this->resetPage();
    }

    /**
     * Opsi sorting yang tersedia sesuai tipe data.
     */
    public function getSortOptionsProperty(): array
    {
        $aktifLabel = $this->isJukir() ? 'Tgl Aktif (Perjanjian)' : 'Tgl Aktif (Registrasi)';
        $options = [
            'aktif_asc' => "{$aktifLabel} - Terlama",
            'aktif_desc' => "{$aktifLabel} - Terbaru",
        ];

        // Titik baru tidak memiliki tanggal non-aktif
        if ($this->tipe !== 'titik_baru') {
            $options['nonaktif_asc'] = 'Tgl Non-Aktif - Terlama';
            $options['nonaktif_desc'] = 'Tgl Non-Aktif - Terbaru';
        }

        return $options;
    }

    private function defaultSort(): string
    {
        return str_contains($this->tipe, 'non_aktif') ? 'nonaktif_asc' : 'aktif_asc';
    }

    private function normalizeSort(): void
    {
        if (! array_key_exists($this->sort, $this->sortOptions)) {
            $this->sort = $this->defaultSort();
        }
    }

    /**
     * Terapkan sorting tanggal; nilai NULL selalu ditempatkan di akhir.
     */
    private function applySort($query, string $aktifColumn, ?string $nonaktifColumn, string $nameColumn)
    {
        $this->normalizeSort();
        $parts = explode('_', $this->sort);
        $field = $parts[0] ?? 'aktif';
        $dir = ($parts[1] ?? 'asc') === 'desc' ? 'desc' : 'asc';
        $column = ($field === 'nonaktif' && $nonaktifColumn) ? $nonaktifColumn : $aktifColumn;

        return $query
            ->orderByRaw("{$column} IS NULL")
            ->orderBy($column, $dir)
            ->orderBy($nameColumn);
    }

    public function getYearsProperty(): array
    {
        return range(2022, max(2026, (int) date('Y')));
    }

    public function isJukir(): bool
    {
        return str_starts_with($this->tipe, 'jukir');
    }

    private function jukirQuery()
    {
        $year = (int) $this->tahun;
        $dateColumn = $this->tipe === 'jukir_non_aktif' ? 'jukirs.tgl_nonactive' : 'jukirs.tgl_perjanjian';

        $query = DB::table('jukirs')
            ->leftJoin('lokasis', 'lokasis.id', '=', 'jukirs.lokasi_id')
            ->leftJoin('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->leftJoin('areas', 'areas.id', '=', 'lokasis.area_id')
            ->leftJoin('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
            ->whereNotNull($dateColumn)
            ->whereYear($dateColumn, $year)
            ->when($this->kecamatan, function ($query) {
                $query->where('lokasis.area_id', $this->kecamatan);
            })
            ->when($this->korlap, function ($query) {
                $query->where('lokasis.korlap_id', $this->korlap);
            })
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($q) use ($search) {
                    $q->where('jukirs.nama_jukir', 'like', $search)
                        ->orWhere('jukirs.kode_jukir', 'like', $search)
                        ->orWhere('merchant.merchant_name', 'like', $search)
                        ->orWhere('lokasis.titik_parkir', 'like', $search)
                        ->orWhere('lokasis.lokasi_parkir', 'like', $search)
                        ->orWhere('korlaps.nama', 'like', $search);
                });
            })
            ->select(
                'jukirs.id',
                'jukirs.kode_jukir',
                'merchant.merchant_name',
                'jukirs.nama_jukir',
                'jukirs.status',
                'jukirs.ket_jukir',
                'jukirs.tgl_perjanjian',
                'jukirs.tgl_nonactive',
                'jukirs.lokasi_id',
                DB::raw('CASE WHEN jukirs.potensi_bulanan_upl IS NOT NULL AND jukirs.potensi_bulanan_upl > 0
                    THEN jukirs.potensi_bulanan_upl ELSE jukirs.potensi_bulanan END as potensi_bulanan'),
                'lokasis.titik_parkir',
                'lokasis.lokasi_parkir',
                DB::raw("COALESCE(korlaps.nama, '-') as korlap"),
                DB::raw("COALESCE(areas.Kecamatan, '-') as kecamatan")
            );

        return $this->applySort($query, 'jukirs.tgl_perjanjian', 'jukirs.tgl_nonactive', 'jukirs.nama_jukir');
    }

    private function titikQuery()
    {
        $year = (int) $this->tahun;

        $jumlahJukirQuery = DB::table('jukirs');
        $potJukirQuery = DB::table('jukirs');

        // Untuk titik non-aktif, hanya hitung jukir yang dinonaktifkan pada tahun berjalan
        if ($this->tipe === 'titik_non_aktif') {
            $jumlahJukirQuery->whereNotNull('tgl_nonactive')->whereYear('tgl_nonactive', $year);
            $potJukirQuery->whereNotNull('tgl_nonactive')->whereYear('tgl_nonactive', $year);
        }

        $jumlahJukirSub = $jumlahJukirQuery
            ->select('lokasi_id', DB::raw('COUNT(*) as jumlah_jukir'))
            ->groupBy('lokasi_id');

        $potJukirSub = $potJukirQuery
            ->select('lokasi_id', DB::raw('SUM(CASE WHEN potensi_bulanan_upl IS NOT NULL AND potensi_bulanan_upl > 0 THEN potensi_bulanan_upl ELSE potensi_bulanan END) as total_potensi_titik'))
            ->groupBy('lokasi_id');

        $query = DB::table('lokasis')
            ->leftJoin('korlaps', 'korlaps.id', '=', 'lokasis.korlap_id')
            ->leftJoin('areas', 'areas.id', '=', 'lokasis.area_id')
            ->leftJoinSub($jumlahJukirSub, 'jj', fn ($join) => $join->on('jj.lokasi_id', '=', 'lokasis.id'))
            ->leftJoinSub($potJukirSub, 'pjs', fn ($join) => $join->on('pjs.lokasi_id', '=', 'lokasis.id'));

        if ($this->tipe === 'titik_non_aktif') {
            // Sama dengan kriteria titik_non_aktif di UpdateSummaryJukirTitikTahun:
            // semua jukir di lokasi sudah Non Active dan tgl_nonactive terakhir jatuh pada tahun terpilih.
            $deactivatedSub = DB::table('lokasis as l')
                ->join('jukirs as j', 'j.lokasi_id', '=', 'l.id')
                ->whereNotExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('jukirs as j2')
                        ->whereColumn('j2.lokasi_id', 'l.id')
                        ->where('j2.ket_jukir', '!=', 'Non Active');
                })
                ->whereNotNull('j.tgl_nonactive')
                ->groupBy('l.id')
                ->select('l.id', DB::raw('MAX(j.tgl_nonactive) as max_nonactive'));

            $query->joinSub($deactivatedSub, 'dl', fn ($join) => $join->on('dl.id', '=', 'lokasis.id'))
                ->whereYear('dl.max_nonactive', $year)
                ->addSelect('dl.max_nonactive as tgl_nonaktif');
        } else {
            $query->whereNotNull('lokasis.tgl_registrasi')
                ->whereYear('lokasis.tgl_registrasi', $year)
                ->addSelect(DB::raw('NULL as tgl_nonaktif'));
        }

        $query
            ->when($this->kecamatan, function ($q) {
                $q->where('lokasis.area_id', $this->kecamatan);
            })
            ->when($this->korlap, function ($q) {
                $q->where('lokasis.korlap_id', $this->korlap);
            })
            ->when($this->search, function ($query) use ($year) {
                $search = '%'.$this->search.'%';
                $query->where(function ($q) use ($search, $year) {
                    $q->where('lokasis.titik_parkir', 'like', $search)
                        ->orWhere('lokasis.lokasi_parkir', 'like', $search)
                        ->orWhere('korlaps.nama', 'like', $search)
                        ->orWhere('areas.Kecamatan', 'like', $search)
                        ->orWhereExists(function ($sq) use ($search, $year) {
                            $sq->select(DB::raw(1))
                                ->from('jukirs')
                                ->leftJoin('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
                                ->whereColumn('jukirs.lokasi_id', 'lokasis.id')
                                ->when($this->tipe === 'titik_non_aktif', function ($jq) use ($year) {
                                    $jq->whereNotNull('jukirs.tgl_nonactive')
                                        ->whereYear('jukirs.tgl_nonactive', $year);
                                })
                                ->where(function ($jq) use ($search) {
                                    $jq->where('jukirs.nama_jukir', 'like', $search)
                                        ->orWhere('jukirs.kode_jukir', 'like', $search)
                                        ->orWhere('merchant.merchant_name', 'like', $search);
                                });
                        });
                });
            })
            ->addSelect(
                'lokasis.id',
                'lokasis.titik_parkir',
                'lokasis.lokasi_parkir',
                'lokasis.jenis_lokasi',
                'lokasis.tgl_registrasi',
                DB::raw("COALESCE(korlaps.nama, '-') as korlap"),
                DB::raw("COALESCE(areas.Kecamatan, '-') as kecamatan"),
                DB::raw('COALESCE(jj.jumlah_jukir, 0) as jumlah_jukir'),
                DB::raw('COALESCE(pjs.total_potensi_titik, 0) as potensi_bulanan')
            );

        return $this->applySort(
            $query,
            'lokasis.tgl_registrasi',
            $this->tipe === 'titik_non_aktif' ? 'dl.max_nonactive' : null,
            'lokasis.titik_parkir'
        );
    }

    public function render()
    {
        $this->normalizeSort();
        $query = $this->isJukir() ? $this->jukirQuery() : $this->titikQuery();

        // Hitung total potensi bulanan dan tahunan dari list (sebelum pagination)
        $summaryTotals = DB::query()->fromSub(clone $query, 'sub_summary')->selectRaw('
            COUNT(*) as total_items,
            SUM(potensi_bulanan) as grand_potensi_bulanan
        ')->first();

        $totalCount = (int) ($summaryTotals->total_items ?? 0);
        $totalPotensiBulanan = (int) ($summaryTotals->grand_potensi_bulanan ?? 0);
        $totalPotensiTahunan = $totalPotensiBulanan * 12;

        $rows = $query->paginate($this->perPage);

        // Jika tab Titik, ambil list data jukir untuk lokasi yang tampil di halaman saat ini
        $jukirByLokasi = collect();
        if (! $this->isJukir()) {
            $lokasiIds = collect($rows->items())->pluck('id')->filter()->all();
            if (! empty($lokasiIds)) {
                $jukirByLokasi = DB::table('jukirs')
                    ->leftJoin('merchant', 'merchant.id', '=', 'jukirs.merchant_id')
                    ->whereIn('jukirs.lokasi_id', $lokasiIds)
                    ->when($this->tipe === 'titik_non_aktif', function ($q) {
                        $q->whereNotNull('jukirs.tgl_nonactive')
                            ->whereYear('jukirs.tgl_nonactive', (int) $this->tahun);
                    })
                    ->select('jukirs.id', 'jukirs.lokasi_id', 'jukirs.nama_jukir', 'jukirs.kode_jukir', 'merchant.merchant_name', 'jukirs.status', 'jukirs.ket_jukir', 'jukirs.tgl_nonactive')
                    ->orderBy('jukirs.nama_jukir')
                    ->get()
                    ->groupBy('lokasi_id');
            }
        }

        return view('livewire.analisa.analisa-data-historis-detail', [
            'rows' => $rows,
            'tipeList' => self::TIPE,
            'years' => $this->years,
            'isJukir' => $this->isJukir(),
            'sortOptions' => $this->sortOptions,
            'summary' => DB::table('summary_jukir_titik_tahun')->where('tahun', $this->tahun)->first(),
            'cardSummary' => [
                'total_count' => $totalCount,
                'potensi_bulanan' => $totalPotensiBulanan,
                'potensi_tahunan' => $totalPotensiTahunan,
            ],
            'jukirByLokasi' => $jukirByLokasi,
            'kecamatanList' => DB::table('areas')->select('id', 'Kecamatan')->orderBy('Kecamatan')->get(),
            'korlapList' => DB::table('korlaps')->select('id', 'nama')->orderBy('nama')->get(),
        ]);
    }
}
