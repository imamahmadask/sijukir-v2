<?php

namespace App\Livewire\Klarifikasi;

use App\Models\HistoriKlarifikasi;
use App\Models\SuratKlarifikasi;
use App\Models\SuratPeringatan;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Surat Klarifikasi')]
class KlarifikasiDetail extends Component
{
    public $suratKlarifikasi;

    public $historyAdd;

    public $historyUpdate = false;

    public $klarifikasiAdd;

    public $klarifikasiUpdate;

    public $klarifikasiDelete;

    public $klarifikasiId;

    public $nama_jukir;

    public $peringatan_id;

    public function mount(?SuratKlarifikasi $suratKlarifikasi = null)
    {
        if ($suratKlarifikasi && $suratKlarifikasi->exists) {
            $this->suratKlarifikasi = $suratKlarifikasi;
        }
    }

    public function render()
    {
        return view('livewire.klarifikasi.klarifikasi-detail');
    }

    public function detailKlarifikasi(SuratKlarifikasi $suratKlarifikasi)
    {
        $this->suratKlarifikasi = $suratKlarifikasi;

        return view('klarifikasi', ['suratKlarifikasi' => $this->suratKlarifikasi]);
    }

    protected $listeners = [
        'klarifikasiEdited',
        'historyEdited',
        'historyAdded',
    ];

    public function klarifikasiEdited() {}

    public function createHistoryKlarifikasi()
    {
        $this->historyAdd = true;
        $this->historyUpdate = false;
    }

    public function historyAdded() {}

    public function historyEdited() {}

    public function getKlarifikasi($id)
    {
        $this->klarifikasiUpdate = true;
        $this->klarifikasiDelete = false;

        $klarifikasi = SuratKlarifikasi::find($id);
        $this->dispatch('getKlarifikasi', $klarifikasi);
    }

    public function deleteKlarifikasi($id)
    {
        $this->klarifikasiUpdate = false;
        $this->klarifikasiDelete = true;

        $this->klarifikasiId = $id;

        $jukir = SuratKlarifikasi::find($id);

        $this->nama_jukir = $jukir->jukir->nama_jukir;
    }

    public function destroy($id)
    {
        if ($id) {
            $data = SuratKlarifikasi::find($id);

            SuratPeringatan::where('id', $data->surat_peringatan_id)
                ->update([
                    'is_confirmed' => 0,
                ]);

            $data->delete();
        }

        $this->dispatch('klarifikasi-deleted');

        return redirect()->route('peringatan.index');
    }

    public function getHistory($id)
    {
        $this->historyUpdate = true;
        $this->historyAdd = false;

        $history = HistoriKlarifikasi::find($id);
        $this->dispatch('getHistory', $history);
    }
}
