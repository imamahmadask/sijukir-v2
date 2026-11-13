<?php

namespace App\Livewire\Merchant;

use App\Models\Area;
use App\Models\Merchant;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditMerchant extends Component
{
    use WithFileUploads;

    public ?int $merchantId = null;

    public string $merchant_name = '';

    public string $vendor = '';

    public string $no_rekening = '';

    public string $tgl_terdaftar = '';

    public string $nmid = '';

    public ?int $area = null;

    public $qris;

    public ?string $qris_asli = null;

    public function mount(?int $merchantId = null): void
    {
        if ($merchantId) {
            $merchant = Merchant::find($merchantId);
            if ($merchant) {
                $this->showMerchant($merchant);
            }
        }
    }

    #[Computed]
    public function areas(): Collection
    {
        return Area::orderBy('Kecamatan', 'asc')->get();
    }

    public function render(): View
    {
        return view('livewire.merchant.edit-merchant');
    }

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    protected function rules(): array
    {
        return [
            'no_rekening' => 'required',
            'tgl_terdaftar' => 'required|date',
            'merchantId' => 'required|exists:merchant,id',
            'nmid' => 'required',
            'area' => 'required|exists:areas,id',
        ];
    }

    #[On('getMerchant')]
    public function showMerchant($merchant): void
    {
        $this->merchantId = (int) ($merchant['id'] ?? 0);
        $this->nmid = (string) ($merchant['nmid'] ?? '');
        $this->merchant_name = (string) ($merchant['merchant_name'] ?? '');
        $this->vendor = (string) ($merchant['vendor'] ?? '');
        $this->no_rekening = (string) ($merchant['no_rekening'] ?? '');
        $this->tgl_terdaftar = (string) ($merchant['tgl_terdaftar'] ?? '');
        $this->area = ! empty($merchant['area_id']) ? (int) $merchant['area_id'] : null;
        $this->qris_asli = $merchant['qris'] ?? null;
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
            $this->dispatch('notify', type: 'success', message: 'Data Merchant QRIS berhasil diperbarui!');
            session()->flash('message', 'Data merchant berhasil diperbarui!');
        }
    }

    public function clearForm(): void
    {
        $this->merchantId = null;
        $this->merchant_name = '';
        $this->vendor = '';
        $this->no_rekening = '';
        $this->tgl_terdaftar = '';
        $this->nmid = '';
        $this->area = null;
        $this->qris = '';
    }
}
