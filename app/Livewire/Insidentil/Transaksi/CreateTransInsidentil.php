<?php

namespace App\Livewire\Insidentil\Transaksi;

use App\Models\Insidentil;
use App\Models\TransInsidentil;
use Carbon\Carbon;
use Livewire\Component;

class CreateTransInsidentil extends Component
{
    public $insidentil_id;

    public $tgl_transaksi;

    public $trx_id;

    public $jumlah;

    public $issuer;

    public $status;

    public $array_bln = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    public function render()
    {
        return view('livewire.insidentil.transaksi.create-trans-insidentil');
    }

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'tgl_transaksi' => 'required',
        'trx_id' => 'required|unique:trans_insidentil',
        'issuer' => 'required',
        'jumlah' => 'required',
    ];

    public function addTransInsidentil()
    {
        $this->validate();
        $insidentil = Insidentil::find($this->insidentil_id);

        if ($insidentil->setoran == $this->jumlah) {
            $this->status = 'Succeed';
        } else {
            $this->status = 'Pending';
        }

        TransInsidentil::create([
            'tgl_transaksi' => $this->tgl_transaksi,
            'trx_id' => $this->trx_id,
            'jumlah' => $this->jumlah,
            'issuer' => $this->issuer,
            'status' => $this->status,
            'insidentil_id' => $this->insidentil_id,
        ]);

        if ($this->status == 'Succeed') {
            $insidentil->update([
                'status' => 'Succeed',
                'tgl_surat' => Carbon::parse($this->tgl_transaksi)->format('Y-m-d'),
                'no_surat' => sprintf('%04s', $insidentil->id).'/UPTDPP-INSIDENTIL-RTRBS/'.$this->array_bln[Carbon::parse($this->tgl_transaksi)->format('n')].'/'.Carbon::parse($this->tgl_transaksi)->format('Y'),
            ]);
        }

        $this->dispatch('transInsidentilAdded');

        $this->clearForm();

        $this->dispatch('transinsidentil-added');
    }

    public function clearForm()
    {
        $this->tgl_transaksi = '';
        $this->trx_id = '';
        $this->jumlah = '';
        $this->status = '';
        $this->insidentil_id = '';
    }

    // public function getRomawi($bln){
    //     switch ($bln){
    //         case 1:
    //             return "I";
    //             break;
    //         case 2:
    //             return "II";
    //             break;
    //         case 3:
    //             return "III";
    //             break;
    //         case 4:
    //             return "IV";
    //             break;
    //         case 5:
    //             return "V";
    //             break;
    //         case 6:
    //             return "VI";
    //             break;
    //         case 7:
    //             return "VII";
    //             break;
    //         case 8:
    //             return "VIII";
    //             break;
    //         case 9:
    //             return "IX";
    //             break;
    //         case 10:
    //             return "X";
    //             break;
    //         case 11:
    //             return "XI";
    //             break;
    //         case 12:
    //             return "XII";
    //             break;
    //     }
    //  }
}
