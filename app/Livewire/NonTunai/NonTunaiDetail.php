<?php

namespace App\Livewire\NonTunai;

use App\Models\Merchant;
use App\Models\TransNonTunai;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Detail Transaksi Non-Tunai')]
class NonTunaiDetail extends Component
{
    use WithPagination;

    public $merchant_name;

    public $merchant_id;

    public $start_date;

    public $finish_date;

    public $perPage = 10;

    public function render()
    {
        $merchant = Merchant::where('id', $this->merchant_id)->first();

        $this->merchant_name = $merchant ? $merchant->merchant_name : 'Merchant '.$this->merchant_id;

        return view('livewire.non-tunai.non-tunai-detail', [
            'merchant_name' => $this->merchant_name,
        ]);
    }

    protected $rules = [
        'start_date' => 'date|before_or_equal:finish_date',
        'finish_date' => 'date|after_or_equal:start_date|before_or_equal:today',
    ];

    // pesan error khusus
    protected $messages = [
        'start_date.before_or_equal' => 'Tgl harus sebelum finish date',
        'finish_date.after_or_equal' => 'Tgl harus setelah start date',
        'finish_date.before_or_equal' => 'Tgl tidak boleh setelah hari ini',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function getQueryString()
    {
        return [];
    }

    public function detailNonTunai($merchant_id)
    {

        return view('non_tunai', [
            'merchant_id' => $merchant_id,
        ]);
    }

    public function mount($merchant_id = null)
    {
        if ($merchant_id) {
            $this->merchant_id = $merchant_id;
        }
        $this->finish_date = Carbon::today()->toDateString();
        $this->start_date = Carbon::today()->subDays(14)->toDateString();
    }

    public function detailTransNonTunai($merchant_id)
    {
        $start_date = Carbon::parse($this->start_date)->startOfDay();
        $finish_date = Carbon::parse($this->finish_date)->endOfDay();

        if ($merchant_id > 1000) {
            $nonTunai = TransNonTunai::select('tgl_transaksi', 'merchant_name', 'issuer_name', 'syslog', 'total_nilai', 'status', 'sender_name')
                ->where('merchant_id', '=', $merchant_id)
                ->whereBetween('tgl_transaksi', [$start_date, $finish_date])
                ->where('status', 'SUCCEED')
                ->orderBy('tgl_transaksi', 'Desc')
                ->paginate($this->perPage);
        } else {
            $nonTunai = null;
        }

        return $nonTunai;
    }
}
