<?php

namespace App\Livewire\Merchant;

use App\Models\Merchant;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class MerchantDetail extends Component
{
    public ?int $merchantId = null;

    public string $merchant_name = '';

    public string $vendor = '';

    public string $no_rekening = '';

    public string $tgl_terdaftar = '';

    public string $nmid = '';

    public string $area = '';

    public function mount(?int $merchantId = null): void
    {
        if ($merchantId) {
            $this->showMerchant($merchantId);
        }
    }

    public function render(): View
    {
        return view('livewire.merchant.merchant-detail');
    }

    #[On('detailMerchant')]
    public function showMerchant($merchant_id): void
    {
        $merchant = Merchant::with('area')->find($merchant_id);

        if (! $merchant) {
            return;
        }

        $this->merchantId = $merchant->id;
        $this->nmid = (string) $merchant->nmid;
        $this->merchant_name = (string) $merchant->merchant_name;
        $this->vendor = (string) $merchant->vendor;
        $this->no_rekening = (string) $merchant->no_rekening;
        $this->tgl_terdaftar = (string) $merchant->tgl_terdaftar;
        $this->area = $merchant->area?->Kecamatan ?? '-';
    }
}
