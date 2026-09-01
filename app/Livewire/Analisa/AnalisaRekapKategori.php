<?php

namespace App\Livewire\Analisa;

use App\Exports\AnalisaRekapKategoriExport;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Rekap Jukir per Kategori')]
class AnalisaRekapKategori extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public $tahun;

    public $bulan;

    public $search = '';

    public $selectedJenis = null;

    public $selectedKategori = null;

    public function mount()
    {
        $this->tahun = (int) date('Y');
        $this->bulan = date('m');
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['tahun', 'bulan', 'search'])) {
            $this->resetPage();
        }
    }

    public function updatingTahun()
    {
        $this->resetPage();
    }

    public function updatingBulan()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function selectGroup($jenis, $kategori = null)
    {
        if ($this->selectedJenis === $jenis && $this->selectedKategori === $kategori) {
            $this->selectedJenis = null;
            $this->selectedKategori = null;
        } else {
            $this->selectedJenis = $jenis;
            $this->selectedKategori = $kategori;
        }
        $this->resetPage();
    }

    public function exportKategori()
    {
        $bulanLabel = $this->bulan === 'ALL' ? 'Tahunan' : date('F', mktime(0, 0, 0, (int) $this->bulan, 1));
        $jenisLabel = $this->selectedJenis ?? 'Semua';
        $kategoriLabel = $this->selectedKategori ? '_'.str_replace('/', '-', $this->selectedKategori) : '';
        $filename = "rekap_kategori_{$jenisLabel}{$kategoriLabel}_{$this->tahun}_{$bulanLabel}.xlsx";

        return Excel::download(
            new AnalisaRekapKategoriExport(
                $this->tahun,
                $this->bulan,
                $this->selectedJenis,
                $this->selectedKategori
            ),
            $filename,
            \Maatwebsite\Excel\Excel::XLSX
        );
    }

    public function render()
    {
        $selectedYear = ! empty($this->tahun) ? (int) $this->tahun : (int) date('Y');
        $targetBulan = $this->bulan;
        if ($targetBulan === 'ALL') {
            $targetBulan = DB::table('summary_kategori_2')->where('tahun', $selectedYear)->max('bulan') ?? (int) date('m');
        }

        $tanggalAkhirBulan = Carbon::createFromDate($selectedYear, (int) $targetBulan, 1)->endOfMonth()->format('Y-m-d');
        $kategoriCase = $this->kategoriCaseSql();

        $summaryData = $this->baseQuery($tanggalAkhirBulan)
            ->select(
                'lokasis.jenis_lokasi',
                DB::raw("{$kategoriCase} as custom_kategori"),
                DB::raw('COALESCE(SUM(sjm_summary.potensi), 0) as potensi'),
                DB::raw('COALESCE(SUM(sjm_summary.total), 0) as pendapatan'),
                DB::raw('COALESCE(SUM(sjm_summary.kurang_setor), 0) as kurang_setor'),
                DB::raw('COALESCE(SUM(sjm_summary.kompensasi), 0) as kompensasi')
            )
            ->groupBy('lokasis.jenis_lokasi', DB::raw($kategoriCase))
            ->get();

        $sk2 = DB::table('summary_kategori_2')
            ->where('tahun', $this->tahun)
            ->where('bulan', $targetBulan)
            ->get();

        $sk2Map = [];
        foreach ($sk2 as $row) {
            $jenslok = $row->kategori;
            $cat = '';
            if ($jenslok == 'TKP') {
                if (stripos($row->sub_kategori, 'Pasar-TKP') !== false) {
                    $cat = 'Pasar-TKP';
                } elseif (stripos($row->sub_kategori, 'Taman-TKP') !== false) {
                    $cat = 'Taman-TKP';
                } else {
                    $cat = 'Pelataran Toko/Bangunan';
                }
            } elseif ($jenslok == 'TJU') {
                $cat = 'TJU';
            }

            if ($cat) {
                if (! isset($sk2Map[$jenslok][$cat])) {
                    $sk2Map[$jenslok][$cat] = ['jukir' => 0, 'titik' => 0];
                }
                $sk2Map[$jenslok][$cat]['jukir'] += $row->jml_jukir;
                $sk2Map[$jenslok][$cat]['titik'] += $row->jml_titik;
            }
        }

        $summary = $summaryData->groupBy('jenis_lokasi')->map(function ($itemsByJenis, $jenslok) use ($sk2Map) {
            return $itemsByJenis->keyBy('custom_kategori')->map(function ($item, $cat) use ($sk2Map, $jenslok) {
                return [
                    'jumlah_jukir' => $sk2Map[$jenslok][$cat]['jukir'] ?? 0,
                    'jumlah_titik' => $sk2Map[$jenslok][$cat]['titik'] ?? 0,
                    'potensi' => $item->potensi,
                    'pendapatan' => $item->pendapatan,
                    'kurang_setor' => $item->kurang_setor,
                    'kompensasi' => $item->kompensasi,
                ];
            });
        });

        $details = collect();
        if ($this->selectedJenis) {
            $details = $this->baseQuery($tanggalAkhirBulan)
                ->when($this->selectedJenis, function ($query) {
                    $query->where('lokasis.jenis_lokasi', $this->selectedJenis);
                })
                ->when($this->selectedKategori, function ($query) {
                    $this->applyKategoriFilter($query, $this->selectedKategori);
                })
                ->select(
                    'jukirs.id',
                    'lokasis.jenis_lokasi',
                    'lokasis.titik_parkir',
                    'lokasis.lokasi_parkir',
                    'lokasis.kategori',
                    'jukirs.nama_jukir',
                    'jukirs.ket_jukir',
                    DB::raw("COALESCE(areas.Kecamatan, '-') as area"),
                    DB::raw("COALESCE(korlaps.nama, '-') as korlap"),
                    DB::raw("COALESCE(merchant.merchant_name, '-') as merchant_name"),
                    DB::raw("{$kategoriCase} as custom_kategori"),
                    DB::raw('COALESCE(sjm_summary.potensi, 0) as potensi'),
                    DB::raw('COALESCE(sjm_summary.total, 0) as pendapatan'),
                    DB::raw('COALESCE(sjm_summary.kurang_setor, 0) as kurang_setor'),
                    DB::raw('COALESCE(sjm_summary.kompensasi, 0) as kompensasi')
                )
                ->orderBy('jukirs.ket_jukir', 'asc')
                ->orderBy('areas.Kecamatan', 'asc')
                ->orderBy('lokasis.titik_parkir', 'asc')
                ->orderBy('jukirs.nama_jukir', 'asc')
                ->paginate(100);
        }

        return view('livewire.analisa.analisa-rekap-kategori', [
            'summary' => $summary,
            'details' => $details,
        ]);
    }

    private function baseQuery($tanggalAkhirBulan)
    {
        return DB::table('jukirs')
            ->join('lokasis', 'jukirs.lokasi_id', '=', 'lokasis.id')
            ->leftJoinSub($this->summaryJukirMonthQuery(), 'sjm_summary', function ($join) {
                $join->on('sjm_summary.jukir_id', '=', 'jukirs.id');
            })
            ->leftJoin('merchant', 'jukirs.merchant_id', '=', 'merchant.id')
            ->leftJoin('areas', 'lokasis.area_id', '=', 'areas.id')
            ->leftJoin('korlaps', 'lokasis.korlap_id', '=', 'korlaps.id')
            ->where('jukirs.tgl_perjanjian', '<=', $tanggalAkhirBulan)
            ->where('jukirs.ket_jukir', '<>', 'Non Active')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('jukirs.nama_jukir', 'like', '%'.$this->search.'%')
                        ->orWhere('lokasis.titik_parkir', 'like', '%'.$this->search.'%')
                        ->orWhere('merchant.merchant_name', 'like', '%'.$this->search.'%')
                        ->orWhere('areas.Kecamatan', 'like', '%'.$this->search.'%');
                });
            });
    }

    private function summaryJukirMonthQuery()
    {
        $selectedYear = ! empty($this->tahun) ? (int) $this->tahun : (int) date('Y');

        return DB::table('summary_jukir_month')
            ->select(
                'jukir_id',
                DB::raw('SUM(potensi) as potensi'),
                DB::raw('SUM(total) as total'),
                DB::raw('SUM(kurang_setor) as kurang_setor'),
                DB::raw('SUM(kompensasi) as kompensasi')
            )
            ->where('tahun', $selectedYear)
            ->when($this->bulan !== 'ALL', function ($query) {
                $query->where('bulan', (int) $this->bulan);
            })
            ->groupBy('jukir_id');
    }

    private function kategoriCaseSql()
    {
        return "CASE
            WHEN lokasis.jenis_lokasi = 'TKP' AND lokasis.kategori LIKE '%Pasar-TKP%' THEN 'Pasar-TKP'
            WHEN lokasis.jenis_lokasi = 'TKP' AND lokasis.kategori LIKE '%Taman-TKP%' THEN 'Taman-TKP'
            WHEN lokasis.jenis_lokasi = 'TKP' THEN 'Pelataran Toko/Bangunan'
            WHEN lokasis.jenis_lokasi = 'TJU' THEN 'TJU'
            ELSE 'Pelataran Toko/Bangunan'
        END";
    }

    private function applyKategoriFilter($query, $kategori)
    {
        if ($kategori === 'Pasar-TKP') {
            $query->where('lokasis.kategori', 'like', '%Pasar-TKP%');
        } elseif ($kategori === 'Taman-TKP') {
            $query->where('lokasis.kategori', 'like', '%Taman-TKP%');
        } elseif ($kategori === 'Pelataran Toko/Bangunan') {
            $query->where('lokasis.jenis_lokasi', 'TKP')
                ->where('lokasis.kategori', 'not like', '%Pasar-TKP%')
                ->where('lokasis.kategori', 'not like', '%Taman-TKP%');
        } elseif ($kategori === 'TJU') {
            $query->where('lokasis.jenis_lokasi', 'TJU');
        }
    }
}
