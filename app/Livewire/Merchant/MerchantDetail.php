<?php

namespace App\Livewire\Merchant;

use App\Models\Merchant;
use Livewire\Component;

class MerchantDetail extends Component
{
    public $merchant_name;

    public $vendor;

    public $no_rekening;

    public $tgl_terdaftar;

    public $merchantId;

    public $nmid;

    public $area;

    public function render()
    {
        return view('livewire.merchant.merchant-detail');
    }

    protected $listeners = [
        'detailMerchant' => 'showMerchant',
    ];

    public function showMerchant($merchant_id)
    {
        $merchant = Merchant::find($merchant_id);

        $this->merchantId = $merchant->id;
        $this->nmid = $merchant->nmid;
        $this->merchant_name = $merchant->merchant_name;
        $this->vendor = $merchant->vendor;
        $this->no_rekening = $merchant->no_rekening;
        $this->tgl_terdaftar = $merchant->tgl_terdaftar;
        $this->area = $merchant->area->Kecamatan;
    }
}
