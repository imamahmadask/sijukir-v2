<?php

namespace App\Livewire\Tunai;

use App\Http\Controllers\PrivateDocumentController;
use App\Jobs\SyncTunaiPeriodSummary;
use App\Models\Jukir;
use App\Models\TransaksiTunai;
use Carbon\Carbon;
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

    /** @var array<string, string> */
    protected $listeners = [
        'getTransTunai' => 'showTransTunai',
    ];

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    /** @var array<string, string> */
    protected $rules = [
        'no_kwitansi' => 'required',
        'tgl_transaksi' => 'required|date|before_or_equal:today',
        'jumlah_transaksi' => 'required|numeric|min:0',
        'jukir_id' => 'required',
    ];

    /** @var array<string, string> */
    protected $messages = [
        'tgl_transaksi.before_or_equal' => 'Tgl maksimal hari ini',
    ];

    public function showTransTunai($transTunai): void
    {
        $this->jukir_id = $transTunai['jukir_id'];
        $this->tgl_transaksi = Carbon::parse($transTunai['tgl_transaksi'])->toDateString();
        $this->jumlah_transaksi = $transTunai['jumlah_transaksi'];
        $this->jumlah_awal = $transTunai['jumlah_transaksi'];
        $this->no_kwitansi = $transTunai['no_kwitansi'];
        $this->transTunaiId = $transTunai['id'];
        $this->keterangan = $transTunai['keterangan'];
        $this->type = $transTunai['type'];
        $this->dokumen = $transTunai['dokumen'];
    }

    public function mount(): void {}

    public function updatedDokumen(): void
    {
        $this->validate([
            'dokumen' => 'mimes:pdf|max:2000',
        ]);
    }

    public function editTransTunai(): void
    {
        $this->validate();

        $this->bulan = Carbon::parse($this->tgl_transaksi)->format('m');
        $this->tahun = Carbon::parse($this->tgl_transaksi)->format('Y');

        if ($this->transTunaiId) {
            $transTunai = TransaksiTunai::find($this->transTunaiId);

            if (! $transTunai) {
                return;
            }

            $oldDate = $transTunai->tgl_transaksi ? Carbon::parse($transTunai->tgl_transaksi)->toDateString() : null;
            $oldJukirId = (int) $transTunai->jukir_id;
            $oldAmount = (int) $transTunai->jumlah_transaksi;
            $newDate = Carbon::parse($this->tgl_transaksi)->toDateString();
            $newJukirId = (int) $this->jukir_id;
            $newAmount = (int) $this->jumlah_transaksi;

            if ($this->dokumen == $transTunai->dokumen || $this->dokumen == null) {
                $fileDokumen = $transTunai->dokumen;
            } else {
                PrivateDocumentController::deleteStoredFile($transTunai->dokumen);
                $fileDokumen = $this->dokumen->store('document_tunai', 'local');
            }

            $newJukir = Jukir::with('lokasi')->find($newJukirId);
            $newAreaId = $newJukir && $newJukir->lokasi ? $newJukir->lokasi->area_id : $transTunai->area_id;

            $transTunai->update([
                'no_kwitansi' => $this->no_kwitansi,
                'tgl_transaksi' => $this->tgl_transaksi,
                'jumlah_transaksi' => $this->jumlah_transaksi,
                'keterangan' => $this->keterangan,
                'jukir_id' => $newJukirId,
                'area_id' => $newAreaId,
                'dokumen' => $fileDokumen,
            ]);

            $amountChanged = ($oldAmount !== $newAmount);
            $dateChanged = ($oldDate !== $newDate);
            $jukirChanged = ($oldJukirId !== $newJukirId);

            if ($amountChanged || $dateChanged || $jukirChanged) {
                $periods = SyncTunaiPeriodSummary::resolveAffectedPeriodsAndJukirs(
                    $oldDate,
                    $oldJukirId,
                    $newDate,
                    $newJukirId
                );

                foreach ($periods as $period) {
                    SyncTunaiPeriodSummary::dispatch(
                        $period['tahun'],
                        $period['bulan'],
                        $period['jukir_ids']
                    );
                }
            }

            $this->dispatch('transTunaiEdited');

            $this->clearForm();

            $this->dispatch('transaksi-edited');
            $this->dispatch('notify', type: 'success', message: 'Transaksi Setoran Tunai berhasil diperbarui!');
            session()->flash('message', 'Transaksi Setoran Tunai berhasil diperbarui!');
        }
    }

    public function clearForm(): void
    {
        $this->tgl_transaksi = '';
        $this->no_kwitansi = '';
        $this->jumlah_transaksi = '';
        $this->jukir_id = '';
        $this->keterangan = '';
        $this->type = '';
        $this->dokumen = '';
    }
}
