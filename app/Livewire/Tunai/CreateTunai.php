<?php

namespace App\Livewire\Tunai;

use App\Models\Area;
use App\Models\Jukir;
use App\Models\ParkirBerlangganan;
use App\Models\SummaryArea;
use App\Models\SummaryAreaMonth;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use App\Models\SummaryMonth;
use App\Models\Target;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateTunai extends Component
{
    use WithFileUploads;

    public $lokasis = [];

    public $trans_tunai_id;

    public $no_kwitansi = null;

    public $keterangan = '-';

    public $tgl_transaksi;

    public $jumlah_transaksi;

    public $jukir_id;

    public $selectedJukir;

    public $jml_bayar;

    public $tgl_terbit_qr;

    public $tgl_perjanjian;

    public $jml_hari_kerja;

    public $potensi_harian;

    public $hari_libur;

    public $type;

    public $bulan;

    public $tahun;

    public $array_bln = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    public $ottPlatform = '';

    public $dokumen;

    public function render()
    {
        $jukirs = [];
        if ($this->type == 'Non-Migrasi') {
            $jukirs = Jukir::where('status', 'Tunai')
                ->with('lokasi')
                ->orderBy('nama_jukir', 'asc')
                ->get();
        } elseif ($this->type == 'Migrasi') {
            $jukirs = Jukir::where('status', 'Non-Tunai')
                ->where('ket_jukir', 'Pending')
                ->with(['merchant', 'lokasi'])
                ->orderBy('merchant_id', 'asc')
                ->get();
        }

        return view('livewire.tunai.create-tunai', [
            'jukirs' => $jukirs,
        ]);
    }

    protected $rules = [
        'tgl_transaksi' => 'required|date|before_or_equal:today',
        'jumlah_transaksi' => 'required|numeric|min:0',
        'selectedJukir' => 'required',
        'no_kwitansi' => 'required',
        'type' => 'required',
        'dokumen' => 'required|mimes:pdf|max:2000',
        // 'tgl_terbit_qr' => 'required|date',
    ];

    // pesan error khusus
    protected $messages = [
        'tgl_terbit_qr.required' => 'Harap mengisi Tgl terbit QR terlebih dahulu pada menu jukir !',
        'tgl_transaksi.before_or_equal' => 'Tgl maksimal hari ini',
    ];

    // realtime validation form
    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function addTransTunai()
    {
        $this->validate();

        $this->jukir_id = $this->selectedJukir;

        $jukir = Jukir::find($this->jukir_id);
        $area_id = $jukir->lokasi->area_id;

        $this->bulan = Carbon::parse($this->tgl_transaksi)->format('m');
        $this->tahun = Carbon::parse($this->tgl_transaksi)->format('Y');

        $this->setDokumen();
        // $selisih = $this->jumlah_transaksi - $this->jml_bayar ;

        TransaksiTunai::create([
            'tgl_transaksi' => $this->tgl_transaksi,
            'jumlah_transaksi' => $this->jumlah_transaksi,
            'no_kwitansi' => $this->no_kwitansi,
            'jukir_id' => $this->jukir_id,
            'area_id' => $area_id,
            'keterangan' => $this->keterangan,
            'type' => $this->type,
            'dokumen' => $this->dokumen,
        ]);

        // set ket_jukir ke Active
        if ($this->type == 'Migrasi') {
            if ($jukir->ket_jukir == 'Pending') {
                $jukir->update([
                    'ket_jukir' => 'Active',
                ]);
            }
        }

        $this->updateSummaryArea($area_id);

        $this->updateSummaryMonth();

        $this->updateTarget();

        $this->updateSummaryJukir($this->jukir_id);

        $this->clearForm();

        $this->dispatch('transTunaiAdded');

        $this->dispatch('transaksi-added');
        $this->dispatch('notify', type: 'success', message: 'Transaksi Setoran Tunai berhasil disimpan!');
        session()->flash('message', 'Transaksi Setoran Tunai berhasil disimpan!');
    }

    public function clearForm()
    {
        $this->tgl_transaksi = '';
        $this->jumlah_transaksi = '';
        $this->jukir_id = '';
        $this->type = '';
        $this->selectedJukir = 0;
        $this->no_kwitansi = '';
        $this->potensi_harian = null;
        $this->tgl_terbit_qr = null;
        $this->tgl_perjanjian = null;
        $this->jml_hari_kerja = null;
        $this->dokumen = '';
    }

    private function setDokumen()
    {
        $nama_dokumen = $this->no_kwitansi.'.'.$this->dokumen->extension();
        $this->dokumen = $this->dokumen->storeAs('document_tunai', $nama_dokumen, 'public');
    }

    // public function mount(){

    //     if($this->trans_tunai_id == ""){
    //         $this->trans_tunai_id = TransaksiTunai::latest()->value('id') + 1;
    //         $this->no_kwitansi = sprintf("%04s", $this->trans_tunai_id)."/KWT/Tunai/".$this->array_bln[date('n')]."/".Carbon::now()->format('Y');
    //     }
    // }

    public function updatedType($value)
    {
        if ($value == 'Non-Migrasi') {
            $this->potensi_harian = null;
            $this->tgl_terbit_qr = null;
            $this->tgl_perjanjian = null;
            $this->jml_hari_kerja = null;
        }
    }

    public function updatedSelectedJukir($value)
    {
        if ($value != 0) {
            $jukir = Jukir::find($value);
            $this->hari_libur = json_decode($jukir->hari_libur);

            if ($jukir->tgl_terbit_qr != null) {
                $this->tgl_perjanjian = $jukir->tgl_perjanjian;
                $this->tgl_terbit_qr = $jukir->tgl_terbit_qr;
                $this->potensi_harian = $jukir->potensi_harian;

                $start = Carbon::parse($this->tgl_perjanjian);
                $finish = Carbon::parse($this->tgl_terbit_qr);

                // hitung jumlah hari kerja
                $this->jml_hari_kerja = $start->diffInDays($finish);

                $this->tgl_transaksi = $this->tgl_terbit_qr;
            } else {
                $this->tgl_terbit_qr = null;
                $this->potensi_harian = null;
                $this->tgl_perjanjian = null;
                $this->jml_bayar = null;
                $this->jml_hari_kerja = null;
            }
        } elseif ($value == 0) {
            $this->clearForm();
        }
    }

    public function updateSummaryArea($area_id)
    {
        $area = Area::find($area_id);

        $awal = Carbon::parse('2021-01')->startOfMonth();
        $akhir = Carbon::parse($this->tahun.'-'.$this->bulan)->endOfMonth();

        // summary Area Month Year
        $areaMonthSummary = SummaryAreaMonth::firstOrCreate([
            'area_id' => $area->id,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
        ], [
            'potensi' => Jukir::where('area_id', $area->id)
                ->whereBetween('tgl_perjanjian', [$awal, $akhir])
                ->where('ket_jukir', '!=', 'Non Active')
                ->sum(DB::raw('IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan)')),
            'non_tunai' => 0,
            'kurang_setor' => 0,
        ]);

        $tunaiAreaMonthYear = TransaksiTunai::where('area_id', $area->id)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->whereYear('tgl_transaksi', $this->tahun)
            ->sum('jumlah_transaksi');

        $nonTunaiAreaMonthYear = $areaMonthSummary->non_tunai;
        $totalAreaMonthYear = $tunaiAreaMonthYear + $nonTunaiAreaMonthYear;
        $areaMonthSummary->update([
            'tunai' => $tunaiAreaMonthYear,
            'total' => $totalAreaMonthYear,
        ]);

        // Summary Area Year
        $areaSummary = SummaryArea::firstOrCreate([
            'area_id' => $area->id,
            'tahun' => $this->tahun,
        ], [
            'area' => $area->Kecamatan,
            'potensi' => Jukir::where('area_id', $area->id)
                ->whereYear('tgl_perjanjian', '<=', $this->tahun)
                ->where('ket_jukir', '!=', 'Non Active')
                ->sum(DB::raw('IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan)')),
            'non_tunai' => 0,
            'jukirs' => 0,
        ]);

        $tunaiAreaYear = SummaryAreaMonth::where('area_id', $area->id)->where('tahun', $this->tahun)->sum('tunai');
        $nontunaiAreaYear = SummaryAreaMonth::where('area_id', $area->id)->where('tahun', $this->tahun)->sum('non_tunai');
        $totalAreaYear = $tunaiAreaYear + $nontunaiAreaYear;

        $areaSummary->update([
            'tunai' => $tunaiAreaYear,
            'total' => $totalAreaYear,
        ]);
    }

    public function updateSummaryMonth()
    {
        $tunai = TransaksiTunai::whereMonth('tgl_transaksi', $this->bulan)
            ->whereYear('tgl_transaksi', $this->tahun)
            ->sum('jumlah_transaksi');

        $latest_trans = TransaksiTunai::whereMonth('tgl_transaksi', $this->bulan)
            ->whereYear('tgl_transaksi', $this->tahun)
            ->latest('tgl_transaksi')
            ->value('tgl_transaksi');

        $cek = SummaryMonth::where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)->first();

        $non_tunai = TransNonTunai::where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('status', 'SUCCEED')
            ->sum('total_nilai');

        $berlangganan = ParkirBerlangganan::whereMonth('tgl_dikeluarkan', $this->bulan)
            ->whereYear('tgl_dikeluarkan', $this->tahun)
            ->sum('jumlah');

        $total = $non_tunai + $berlangganan + $tunai;

        if ($cek) {
            $cek->update([
                'tunai' => $tunai,
                'total' => $total,
                'max_createdAt' => $latest_trans,
            ]);
        } else {
            SummaryMonth::create([
                'bulan' => $this->bulan,
                'tahun' => $this->tahun,
                'tunai' => $tunai,
                'berlangganan' => $berlangganan,
                'total' => $total,
                'max_createdAt' => $latest_trans,
            ]);
        }
    }

    public function updateTarget()
    {
        $pencapaian = SummaryMonth::where('tahun', $this->tahun)->sum('total');

        $target = Target::where('tahun', $this->tahun)->first();
        if ($target) {
            $sebelum = $target->penangguhan_year_before ?? 0;
            $setelah = $target->penangguhan_year_after ?? 0;
            $targetVal = $target->target ?: 1;

            $pencapaianAdjusted = ($pencapaian + $sebelum) - $setelah;
            $selisih = $pencapaianAdjusted - $target->target;
            $persentase = ($pencapaianAdjusted / $targetVal) * 100;

            $target->update([
                'pencapaian' => $pencapaian,
                'selisih' => $selisih,
                'persentase' => round($persentase, 2),
            ]);
        }
    }

    public function updateSummaryJukir($id)
    {
        $jukir = Jukir::find($id);

        $tunai = $jukir->trans_tunai()->where(DB::raw('(DATE_FORMAT(tgl_transaksi,"%Y"))'), $this->tahun)
            ->where(DB::raw('(DATE_FORMAT(tgl_transaksi,"%m"))'), $this->bulan)
            ->sum('jumlah_transaksi');

        if ($jukir->uji_petik > 0 && $jukir->tgl_pkh_upl) {
            $potensi = $jukir->potensi_bulanan_upl;
        } else {
            $potensi = $jukir->potensi_bulanan;
        }

        $summaryJukirMonth = SummaryJukirMonth::firstOrCreate([
            'jukir_id' => $id,
            'tahun' => $this->tahun,
            'bulan' => $this->bulan,
        ], [
            'potensi' => $potensi,
            'jml_trx' => 0,
            'tunai' => $tunai,
            'non_tunai' => 0,
            'total' => 0,
            'kurang_setor' => 0,
        ]);

        $summaryJukirMonth->update([
            'tunai' => $tunai,
        ]);

        // $summaryJukir = SummaryJukir::firstOrCreate([
        //     'jukir_id' => $id,
        // ], [
        //     'tunai' => $tunai,
        //     'non_tunai' => 0,
        //     'jml_transaksi' => 0,
        //     'total' => $tunai,
        //     'tahun' => $this->tahun,
        // ]);

        // $summaryJukir->update([
        //     'tunai' => SummaryJukirMonth::where('jukir_id', $id)->sum('tunai'),
        //     'total' => $summaryJukir->non_tunai + SummaryJukirMonth::where('jukir_id', $id)->sum('tunai'),
        // ]);
    }
}
