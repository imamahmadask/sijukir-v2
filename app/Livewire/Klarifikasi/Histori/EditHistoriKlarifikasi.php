<?php

namespace App\Livewire\Klarifikasi\Histori;

use App\Models\HistoriKlarifikasi;
use App\Models\SuratKlarifikasi;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EditHistoriKlarifikasi extends Component
{
    public $tanggal;

    public $jml_setor;

    public $deskripsi;

    public $keterangan;

    public $surat_klarifikasi_id;

    public $historyId;

    public function render()
    {
        return view('livewire.klarifikasi.histori.edit-histori-klarifikasi');
    }

    protected $listeners = [
        'getHistory' => 'showHistory',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'tanggal' => 'required|date',
        'jml_setor' => 'required',
        'deskripsi' => 'required',
    ];

    public function showHistory($history)
    {
        $this->historyId = $history['id'];
        $this->tanggal = $history['tanggal'];
        $this->jml_setor = $history['jml_setor'];
        $this->deskripsi = $history['deskripsi'];
        $this->keterangan = $history['keterangan'];
        $this->surat_klarifikasi_id = $history['surat_klarifikasi_id'];
    }

    public function editHistory()
    {
        $this->validate();

        $history = HistoriKlarifikasi::find($this->historyId);
        $history->update([
            'tanggal' => $this->tanggal,
            'jml_setor' => $this->jml_setor,
            'deskripsi' => $this->deskripsi,
            'keterangan' => $this->keterangan,
            'edited_by' => Auth::user()->name,
        ]);

        $this->updateTotalSetor();

        $this->dispatch('historyEdited');

        $this->clearForm();

        $this->dispatch('history-edited');
    }

    public function clearForm()
    {
        $this->tanggal = '';
        $this->jml_setor = '';
        $this->deskripsi = '';
        $this->keterangan = '';
    }

    public function updateTotalSetor()
    {
        $klarifikasi = SuratKlarifikasi::find($this->surat_klarifikasi_id);

        $total_bayar = 0;
        $is_lunas = $klarifikasi->is_lunas;

        foreach ($klarifikasi->histori_klarifikasi as $histori) {
            $total_bayar += $histori->jml_setor;
        }
        if ($total_bayar >= $klarifikasi->jml_kurang_setor) {
            $is_lunas = 1;
        } elseif ($total_bayar < $klarifikasi->jml_kurang_setor) {
            $is_lunas = 0;
        }

        $klarifikasi->update([
            'total_bayar' => $total_bayar,
            'is_lunas' => $is_lunas,
        ]);
    }
}
