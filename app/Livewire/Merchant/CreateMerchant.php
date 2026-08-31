<?php

namespace App\Livewire\Merchant;

use App\Models\Area;
use App\Models\Merchant;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateMerchant extends Component
{
    use WithFileUploads;

    public $merchant_id;

    public $merchant_name;

    public $vendor;

    public $nmid;

    public $no_rekening;

    public $tgl_terdaftar;

    public $area;

    public $qris;

    public function render()
    {
        $areas = Area::orderBy('id', 'asc')->get();

        return view('livewire.merchant.create-merchant', ['areas' => $areas]);
    }

    protected $rules = [
        'merchant_id' => 'required',
        'merchant_name' => 'required',
        'vendor' => 'required',
        'nmid' => 'required',
        'no_rekening' => 'required',
        'tgl_terdaftar' => 'required',
        'area' => 'required',
        'qris' => 'required|mimes:pdf|max:2000',
    ];

    public function addMerchant()
    {
        $this->validate();

        $this->setQris();

        Merchant::create([
            'id' => $this->merchant_id,
            'merchant_name' => $this->merchant_name,
            'vendor' => $this->vendor,
            'nmid' => $this->nmid,
            'no_rekening' => $this->no_rekening,
            'tgl_terdaftar' => $this->tgl_terdaftar,
            'area_id' => $this->area,
            'qris' => $this->qris,
        ]);

        $this->dispatch('merchantAdded');

        $this->clearForm();

        $this->dispatch('merchant-added');

        session()->flash('message', 'Data merchant berhasil diinput!');
    }

    public function clearForm()
    {
        $this->merchant_id = '';
        $this->nmid = '';
        $this->merchant_name = '';
        $this->vendor = '';
        $this->no_rekening = '';
        $this->tgl_terdaftar = '';
        $this->area = '';
        $this->qris = '';
    }

    private function setQris()
    {
        $nama_qris = $this->merchant_name.'.'.$this->qris->extension();
        $this->qris = $this->qris->storeAs('qris', $nama_qris, 'public');
    }
}
