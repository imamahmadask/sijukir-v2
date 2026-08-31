<?php

namespace App\Livewire\Klarifikasi\Histori;

use App\Models\HistoriKlarifikasi;
use App\Models\SuratKlarifikasi;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateHistoriKlarifikasi extends Component
{
    public $surat_klarifikasi_id;

    public $tanggal;

    public $jml_setor;

    public $deskripsi;

    public $keterangan;

    public function render()
    {
        return view('livewire.klarifikasi.histori.create-histori-klarifikasi');
    }

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'tanggal' => 'required|date',
        'jml_setor' => 'required',
        'deskripsi' => 'required',
    ];

    public function addHistory()
    {
        $this->validate();

        HistoriKlarifikasi::create([
            'tanggal' => $this->tanggal,
            'jml_setor' => $this->jml_setor,
            'deskripsi' => $this->deskripsi,
            'keterangan' => $this->keterangan,
            'surat_klarifikasi_id' => $this->surat_klarifikasi_id,
            'created_by' => Auth::user()->name,
        ]);

        $this->updateTotalSetor();

        $this->dispatch('historyAdded');

        $this->clearForm();

        $this->dispatch('history-added');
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
        }

        $klarifikasi->update([
            'total_bayar' => $total_bayar,
            'is_lunas' => $is_lunas,
        ]);
    }
}
