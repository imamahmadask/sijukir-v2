<?php

namespace App\Livewire\Berlangganan;

use App\Models\ParkirBerlangganan;
use Livewire\Component;

class BerlanggananDetail extends Component
{
    public $jenis;

    public $nomor;

    public $nama;

    public $no_pol;

    public $alamat;

    public $masa_berlaku;

    public $awal_berlaku;

    public $akhir_berlaku;

    public $jumlah;

    public $tgl_dikeluarkan;

    public $status;

    public $keterangan;

    public function mount(?int $berlanggananId = null): void
    {
        if ($berlanggananId) {
            $berlangganan = ParkirBerlangganan::find($berlanggananId);
            if ($berlangganan) {
                $this->showBerlangganan($berlangganan);
            }
        }
    }

    public function render()
    {
        return view('livewire.berlangganan.berlangganan-detail');
    }

    protected $listeners = [
        'detailBerlangganan' => 'showBerlangganan',
    ];

    public function showBerlangganan($berlangganan)
    {
        $this->nomor = $berlangganan['nomor'];
        $this->jenis = $berlangganan['jenis'];
        $this->nama = $berlangganan['nama'];
        $this->no_pol = $berlangganan['no_pol'];
        $this->alamat = $berlangganan['alamat'];
        $this->masa_berlaku = $berlangganan['masa_berlaku'];
        $this->awal_berlaku = $berlangganan['awal_berlaku'];
        $this->akhir_berlaku = $berlangganan['akhir_berlaku'];
        $this->tgl_dikeluarkan = $berlangganan['tgl_dikeluarkan'];
        $this->jumlah = $berlangganan['jumlah'];
        $this->status = $berlangganan['status'];
        $this->keterangan = $berlangganan['keterangan'];
    }
}
