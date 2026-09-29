<?php

namespace App\Livewire\Tunai;

use App\Http\Controllers\PrivateDocumentController;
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

class EditTunai extends Component
{
    use WithFileUploads;

    public $tgl_transaksi;

    public $jumlah_transaksi;

    public $no_kwitansi;

    public $jukir_id;

    public $keterangan;

    public $type;

    public $transTunaiId;

    public $transTunai;

    public $tahun;

    public $bulan;

    public $dokumen;

    public $jumlah_awal;

    public function render()
    {
        $jukirs = Jukir::when($this->jukir_id, function ($query) {
            return $query->where('id', $this->jukir_id);
        })->with('lokasi')->get();

        return view('livewire.tunai.edit-tunai', [
            'jukirs' => $jukirs,
        ]);
    }

    protected $listeners = [
        'getTransTunai' => 'showTransTunai',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'no_kwitansi' => 'required',
        'tgl_transaksi' => 'required|date|before_or_equal:today',
        'jumlah_transaksi' => 'required|numeric|min:0',
        'jukir_id' => 'required',
    ];

    // pesan error khusus
    protected $messages = [
        'tgl_transaksi.before_or_equal' => 'Tgl maksimal hari ini',
    ];

    public function showTransTunai($trans_tunai)
    {
        $this->jukir_id = $trans_tunai['jukir_id'];
        $this->tgl_transaksi = Carbon::parse($trans_tunai['tgl_transaksi'])->toDateString();
        $this->jumlah_transaksi = $trans_tunai['jumlah_transaksi'];
        $this->jumlah_awal = $trans_tunai['jumlah_transaksi'];
        $this->no_kwitansi = $trans_tunai['no_kwitansi'];
        $this->transTunaiId = $trans_tunai['id'];
        $this->keterangan = $trans_tunai['keterangan'];
        $this->type = $trans_tunai['type'];
        $this->dokumen = $trans_tunai['dokumen'];
    }

    public function mount() {}

    public function updatedDokumen()
    {
        $this->validate([
            'dokumen' => 'mimes:pdf|max:2000', // 2MB Max
        ]);
    }

    public function editTransTunai()
    {
        $this->validate();

        $this->bulan = Carbon::parse($this->tgl_transaksi)->format('m');
        $this->tahun = Carbon::parse($this->tgl_transaksi)->format('Y');

        if ($this->transTunaiId) {
            $transTunai = TransaksiTunai::find($this->transTunaiId);

            // setting nama file document jukir
            if ($this->dokumen == $transTunai->dokumen || $this->dokumen == null) {
                $file_dokumen = $transTunai->dokumen;
            } else {
                PrivateDocumentController::deleteStoredFile($transTunai->dokumen);
                $file_dokumen = $this->dokumen->store('document_tunai', 'local');
            }

            $transTunai->update([
                'no_kwitansi' => $this->no_kwitansi,
                'tgl_transaksi' => $this->tgl_transaksi,
                'jumlah_transaksi' => $this->jumlah_transaksi,
                'no_kwitansi' => $this->no_kwitansi,
                'keterangan' => $this->keterangan,
                'jukir_id' => $this->jukir_id,
                'dokumen' => $file_dokumen,
            ]);

            // Update hanya jika nominal berubah
            if ($this->jumlah_awal != $this->jumlah_transaksi) {
                $jukir = Jukir::find($this->jukir_id);
                $area_id = $jukir->lokasi->area_id;

                $this->updateSummaryArea($area_id);
                $this->updateSummaryMonth();
                $this->updateTarget();
                $this->updateSummaryJukir($this->jukir_id);
            }

            $this->dispatch('transTunaiEdited');

            $this->clearForm();

            $this->dispatch('transaksi-edited');
            $this->dispatch('notify', type: 'success', message: 'Transaksi Setoran Tunai berhasil diperbarui!');
            session()->flash('message', 'Transaksi Setoran Tunai berhasil diperbarui!');
        }
    }

    public function clearForm()
    {
        $this->tgl_transaksi = '';
        $this->no_kwitansi = '';
        $this->jumlah_transaksi = '';
        $this->jukir_id = '';
        $this->keterangan = '';
        $this->type = '';
        $this->dokumen = '';
    }

    public function updateSummaryArea($area_id)
    {
        $area = Area::find($area_id);

        $awal = Carbon::parse('2021-01')->startOfMonth();
        $akhir = Carbon::parse($this->tahun.'-'.$this->bulan)->endOfMonth();

        $tunai = TransaksiTunai::where('area_id', $area->id)
            ->whereYear('tgl_transaksi', $this->tahun)
            ->sum('jumlah_transaksi');

        $nontunai = SummaryArea::where('area_id', $area->id)
            ->where('tahun', $this->tahun)
            ->value('non_tunai');

        $total = $tunai + ($nontunai ?? 0);

        SummaryArea::updateOrCreate(
            [
                'area_id' => $area->id,
                'tahun' => $this->tahun,
            ],
            [
                'potensi' => Jukir::where('area_id', $area->id)
                    ->whereYear('tgl_perjanjian', '<=', $this->tahun)
                    ->where('ket_jukir', '!=', 'Non Active')
                    ->sum(DB::raw('IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan)')),
                'tunai' => $tunai,
                'total' => $total,
            ]);

        $monthTunai = TransaksiTunai::where('area_id', $area->id)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->whereYear('tgl_transaksi', $this->tahun)
            ->sum('jumlah_transaksi');

        $monthNonTunai = SummaryAreaMonth::where('area_id', $area->id)
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->value('non_tunai');

        $monthTotal = $monthTunai + ($monthNonTunai ?? 0);

        SummaryAreaMonth::updateOrCreate(
            [
                'area_id' => $area->id,
                'bulan' => $this->bulan,
                'tahun' => $this->tahun,
            ],
            [
                'potensi' => Jukir::where('area_id', $area->id)
                    ->whereBetween('tgl_perjanjian', [$awal, $akhir])
                    ->where('ket_jukir', '!=', 'Non Active')
                    ->sum(DB::raw('IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan)')),
                'tunai' => $monthTunai,
                'total' => $monthTotal,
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

        $monthData = SummaryMonth::firstOrCreate([
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
        ], [
            'berlangganan' => 0,
            'max_createdAt' => $latest_trans,
        ]);

        $monthData->tunai = $tunai;

        $non_tunai = TransNonTunai::where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('status', 'SUCCEED')
            ->sum('total_nilai');

        $berlangganan = ParkirBerlangganan::whereMonth('tgl_dikeluarkan', $this->bulan)
            ->whereYear('tgl_dikeluarkan', $this->tahun)
            ->sum('jumlah');

        $monthData->total = $non_tunai + $berlangganan + $tunai;
        $monthData->max_createdAt = $latest_trans;

        $monthData->save();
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

        $tunaiMonthYear = $jukir->trans_tunai()->where(DB::raw('(DATE_FORMAT(tgl_transaksi,"%Y"))'), $this->tahun)
            ->where(DB::raw('(DATE_FORMAT(tgl_transaksi,"%m"))'), $this->bulan)
            ->sum('jumlah_transaksi');

        if ($jukir->uji_petik > 0 && $jukir->tgl_pkh_upl) {
            $potensi = $jukir->potensi_bulanan_upl;
        } else {
            $potensi = $jukir->potensi_bulanan;
        }

        $summaryJukirMonth = SummaryJukirMonth::firstOrCreate(
            [
                'jukir_id' => $id,
                'tahun' => $this->tahun,
                'bulan' => $this->bulan],
            [
                'jukir_id' => $id,
                'tahun' => $this->tahun,
                'bulan' => $this->bulan,
                'potensi' => $potensi,
                'jml_trx' => 0,
                'non_tunai' => 0,
                'kurang_setor' => 0,
            ]
        );

        $summaryJukirMonth->update([
            'tunai' => $tunaiMonthYear,
        ]);

        $summaryJukir = SummaryJukir::firstOrCreate([
            'jukir_id' => $id,
        ], [
            'jukir_id' => $id,
        ]);

        $tunai = SummaryJukirMonth::where('jukir_id', $id)->sum('tunai');
        $summaryJukir->update(
            [
                'tunai' => $tunai,
            ]
        );

    }
}
