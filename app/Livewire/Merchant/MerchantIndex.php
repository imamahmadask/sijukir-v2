<?php

namespace App\Livewire\Merchant;

use App\Imports\importMerchant;
use App\Models\Jukir;
use App\Models\Merchant;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

#[Title('Merchant Non-Tunai')]
class MerchantIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $fileMerchant;

    public $search = '';

    public $filter = '';

    public $perPage = 50;

    public $merchantUpdate;

    public $merchantDetail;

    public $merchantAdd;

    protected $rules = [
        'fileMerchant' => 'required|mimes:xlsx,xls,csv|max:5000',
    ];

    public function getQueryString()
    {
        return [];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilter()
    {
        $this->resetPage();
    }

    protected $listeners = [
        'merchantAdded',
        'merchantEdited',
    ];

    public function merchantAdded() {}

    public function merchantEdited() {}

    public function injectMerchant()
    {
        $this->validate();

        Excel::import(new importMerchant, $this->fileMerchant);

        $this->dispatch('merchantAdded');

        session()->flash('message', 'Data Transaksi Non-Tunai Berhasil Diinject!');

        return redirect()->route('merchant');
    }

    public function getMerchant($id)
    {
        $this->merchantUpdate = true;
        $this->merchantDetail = false;
        $this->merchantAdd = false;

        $merchant = Merchant::find($id);
        $this->dispatch('getMerchant', $merchant);
    }

    public function detailMerchant($id)
    {
        $this->merchantUpdate = false;
        $this->merchantAdd = false;
        $this->merchantDetail = true;

        $merchant_id = $id;
        $this->dispatch('detailMerchant', $merchant_id);
    }

    public function createMerchant()
    {
        $this->merchantUpdate = false;
        $this->merchantDetail = false;
        $this->merchantAdd = true;
    }

    public function render()
    {
        $merchants = Merchant::select('id', 'merchant_name', 'no_rekening', 'tgl_terdaftar', 'vendor', 'qris')
            ->where(function ($query) {
                $query->orWhere('merchant_name', 'like', '%'.$this->search.'%');
            })
            ->where(function ($query) {
                $query->where('vendor', 'like', '%'.$this->filter.'%');
            })
            ->orderBy('vendor', 'desc')
            ->orderBy('merchant_name', 'asc')
            ->paginate($this->perPage);

        return view('livewire.merchant.merchant-index', [
            'merchants' => $merchants,
        ]);
    }

    public function totalJumlah()
    {
        $totalJumlah = Merchant::count('id');

        return $totalJumlah;
    }

    // public function mount(){
    //     $this->updateArea();
    // }

    // public function updateArea(){
    //     $jukirs = Jukir::where('status', 'Non-Tunai')->get();

    //     foreach($jukirs as $jukir){
    //         if($jukir->merchant_id > 1000){

    //             $area_id = $jukir->lokasi->area_id;

    //             if($jukir->lokasi->area_id != $jukir->area_id){
    //                 $jukir->update([
    //                     'area_id' => $area_id
    //                 ]);

    //                 $jukir->merchant->update([
    //                     'area_id' => $area_id
    //                 ]);

    //                 //update on trans tunai
    //                 TransaksiTunai::where('jukir_id', $jukir->id)->update([
    //                     'area_id' => $this->kecamatan
    //                 ]);

    //                 TransNonTunai::where('merchant_id', $jukir->merchant_id)->update([
    //                     'area_id' => $area_id
    //                 ]);
    //             }
    //         }
    //     }
    // }
}
