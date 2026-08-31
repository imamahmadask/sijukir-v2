<?php

namespace App\Livewire\Merchant;

use App\Models\Area;
use App\Models\Merchant;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditMerchant extends Component
{
    use WithFileUploads;

    public $merchant_name;

    public $vendor;

    public $no_rekening;

    public $tgl_terdaftar;

    public $nmid;

    public $area;

    public $qris;

    public $merchantId;

    public function render()
    {
        $areas = Area::orderBy('id', 'asc')->get();

        return view('livewire.merchant.edit-merchant', ['areas' => $areas]);
    }

    protected $listeners = [
        'getMerchant' => 'showMerchant',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'no_rekening' => 'required',
        'tgl_terdaftar' => 'required|date',
        'merchantId' => 'required',
        'nmid' => 'required',
        'area' => 'required',
    ];

    public function showMerchant($merchant)
    {
        $this->merchantId = $merchant['id'];
        $this->nmid = $merchant['nmid'];
        $this->merchant_name = $merchant['merchant_name'];
        $this->vendor = $merchant['vendor'];
        $this->no_rekening = $merchant['no_rekening'];
        $this->tgl_terdaftar = $merchant['tgl_terdaftar'];
        $this->area = $merchant['area_id'];
        $this->qris = $merchant['qris'];
    }

    public function updatedQris()
    {
        $this->validate([
            'qris' => 'mimes:pdf|max:2000', // 2MB Max
        ]);
    }

    public function editMerchant()
    {
        $this->validate();

        if ($this->merchantId) {
            $merchant = Merchant::find($this->merchantId);

            // setting nama file document jukir
            if ($this->qris == $merchant->qris) {
                $file_qris = $merchant->qris;
            } else {
                $nama_qris = $this->merchant_name.'.'.$this->qris->extension();
                $file_qris = $this->qris->storeAs('qris', $nama_qris, 'public');
            }

            $merchant->update([
                'merchant_name' => $this->merchant_name,
                'vendor' => $this->vendor,
                'no_rekening' => $this->no_rekening,
                'tgl_terdaftar' => $this->tgl_terdaftar,
                'nmid' => $this->nmid,
                'area_id' => $this->area,
                'qris' => $file_qris,
                // 'id' => $this->merchantId,
            ]);

            $this->dispatch('merchantEdited');

            $this->clearForm();

            $this->dispatch('merchant-edited');
        }
    }

    public function clearForm()
    {
        $this->merchantId = '';
        $this->merchant_name = '';
        $this->vendor = '';
        $this->no_rekening = '';
        $this->tgl_terdaftar = '';
        $this->nmid = '';
        $this->area = '';
        $this->qris = '';
    }
}
