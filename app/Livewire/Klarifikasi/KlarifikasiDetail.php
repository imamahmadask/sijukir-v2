<?php

namespace App\Livewire\Klarifikasi;

use App\Models\HistoriKlarifikasi;
use App\Models\SuratKlarifikasi;
use App\Models\SuratPeringatan;
use Illuminate\Support\Facades\Auth;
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

    protected $listeners = [
        'klarifikasiEdited',
        'historyEdited',
        'historyAdded',
    ];

    public function klarifikasiEdited() {}

    public function createHistoryKlarifikasi()
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            return;
        }

        $this->historyAdd = true;
        $this->historyUpdate = false;
    }

    public function historyAdded() {}

    public function historyEdited() {}

    public function getKlarifikasi($id)
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            return;
        }

        $this->klarifikasiUpdate = true;
        $this->klarifikasiDelete = false;

        $klarifikasi = SuratKlarifikasi::find($id);
        $this->dispatch('getKlarifikasi', $klarifikasi);
    }

    public function deleteKlarifikasi($id)
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            return;
        }

        $this->klarifikasiUpdate = false;
        $this->klarifikasiDelete = true;

        $this->klarifikasiId = $id;

        $jukir = SuratKlarifikasi::find($id);

        $this->nama_jukir = $jukir->jukir->nama_jukir;
    }

    public function destroy($id)
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Admin dan User.');
        }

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
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            return;
        }

        $this->historyUpdate = true;
        $this->historyAdd = false;

        $history = HistoriKlarifikasi::find($id);
        $this->dispatch('getHistory', $history);
    }
}
