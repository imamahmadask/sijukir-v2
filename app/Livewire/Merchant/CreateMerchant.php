<?php

namespace App\Livewire\Merchant;

use App\Models\Area;
use App\Models\Merchant;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateMerchant extends Component
{
    use WithFileUploads;

    public ?int $merchant_id = null;

    public string $merchant_name = '';

    public string $vendor = '';

    public string $nmid = '';

    public string $no_rekening = '';

    public string $tgl_terdaftar = '';

    public ?int $area = null;

    public $qris;

    #[Computed]
    public function areas(): Collection
    {
        return Area::orderBy('Kecamatan', 'asc')->get();
    }

    public function render(): View
    {
        return view('livewire.merchant.create-merchant');
    }

    protected function rules(): array
    {
        return [
            'merchant_id' => 'required|unique:merchant,id',
            'merchant_name' => 'required',
            'vendor' => 'required',
            'nmid' => 'required',
            'no_rekening' => 'required',
            'tgl_terdaftar' => 'required|date',
            'area' => 'required|exists:areas,id',
            'qris' => 'required|mimes:pdf,jpg,jpeg,png|max:2048',
        ];
    }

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
        $this->dispatch('notify', type: 'success', message: 'Data Merchant QRIS berhasil ditambahkan!');

        session()->flash('message', 'Data merchant berhasil diinput!');
    }

    public function clearForm(): void
    {
        $this->merchant_id = null;
        $this->nmid = '';
        $this->merchant_name = '';
        $this->vendor = '';
        $this->no_rekening = '';
        $this->tgl_terdaftar = '';
        $this->area = null;
        $this->qris = '';
    }

    private function setQris()
    {
        $nama_qris = $this->merchant_name.'.'.$this->qris->extension();
        $this->qris = $this->qris->storeAs('qris', $nama_qris, 'public');
    }
}
