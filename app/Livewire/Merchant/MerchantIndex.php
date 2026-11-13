<?php

namespace App\Livewire\Merchant;

use App\Imports\importMerchant;
use App\Models\Merchant;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Merchant')]
class MerchantIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Validate('required|file|extensions:xlsx,xls,csv|max:5000')]
    public $fileMerchant;

    #[Url]
    public string $search = '';

    #[Url]
    public string $filter = '';

    #[Url]
    public int $perPage = 50;

    public bool $merchantUpdate = false;

    public bool $merchantDetail = false;

    public bool $merchantAdd = false;

    public ?int $editMerchantId = null;

    public int $editMerchantNonce = 0;

    public ?int $detailMerchantId = null;

    public int $detailMerchantNonce = 0;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    #[On('merchantAdded')]
    public function merchantAdded(): void
    {
        $this->merchantAdd = false;
    }

    #[On('merchantEdited')]
    public function merchantEdited(): void
    {
        $this->merchantUpdate = false;
    }

    public function injectMerchant()
    {
        $this->validate();

        Excel::import(new importMerchant, $this->fileMerchant);

        $this->dispatch('merchantAdded');

        session()->flash('message', 'Data Transaksi Non-Tunai Berhasil Diinject!');

        return redirect()->route('merchant');
    }

    public function getMerchant(int $id): void
    {
        $this->merchantUpdate = true;
        $this->merchantDetail = false;
        $this->merchantAdd = false;
        $this->editMerchantId = $id;
        $this->editMerchantNonce++;
    }

    public function detailMerchant(int $id): void
    {
        $this->merchantUpdate = false;
        $this->merchantAdd = false;
        $this->merchantDetail = true;
        $this->detailMerchantId = $id;
        $this->detailMerchantNonce++;
    }

    public function createMerchant(): void
    {
        $this->merchantUpdate = false;
        $this->merchantDetail = false;
        $this->merchantAdd = true;
    }

    #[Computed]
    public function totalJumlah(): int
    {
        return Merchant::count('id');
    }

    public function render(): View
    {
        $merchants = Merchant::select('id', 'merchant_name', 'no_rekening', 'tgl_terdaftar', 'vendor', 'qris')
            ->when($this->search, function ($query) {
                $query->where('merchant_name', 'like', '%'.$this->search.'%');
            })
            ->when($this->filter, function ($query) {
                $query->where('vendor', 'like', '%'.$this->filter.'%');
            })
            ->orderBy('vendor', 'desc')
            ->orderBy('merchant_name', 'asc')
            ->paginate($this->perPage);

        return view('livewire.merchant.merchant-index', [
            'merchants' => $merchants,
            'totalJumlah' => $this->totalJumlah,
        ]);
    }
}
