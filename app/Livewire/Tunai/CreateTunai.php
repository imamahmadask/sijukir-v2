<?php

namespace App\Livewire\Tunai;

use App\Jobs\SyncTunaiPeriodSummary;
use App\Models\Jukir;
use App\Models\TransaksiTunai;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateTunai extends Component
{
    use WithFileUploads;

    public $lokasis = [];

    public $trans_tunai_id;

    public $no_kwitansi = null;

    public $keterangan = '-';

    public $tgl_transaksi;

    public $jumlah_transaksi;

    public $jukir_id;

    public $selectedJukir;

    public $jml_bayar;

    public $tgl_terbit_qr;

    public $tgl_perjanjian;

    public $jml_hari_kerja;

    public $potensi_harian;

    public $hari_libur;

    public $type;

    public $bulan;

    public $tahun;

    /** @var array<int, string> */
    public array $array_bln = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    public string $ottPlatform = '';

    public $dokumen;

    public function render()
    {
        $jukirs = [];
        if ($this->type == 'Non-Migrasi') {
            $jukirs = Jukir::where('status', 'Tunai')
                ->with('lokasi')
                ->orderBy('nama_jukir', 'asc')
                ->get();
        } elseif ($this->type == 'Migrasi') {
            $jukirs = Jukir::where('status', 'Non-Tunai')
                ->where('ket_jukir', 'Pending')
                ->with(['merchant', 'lokasi'])
                ->orderBy('merchant_id', 'asc')
                ->get();
        }

        return view('livewire.tunai.create-tunai', [
            'jukirs' => $jukirs,
        ]);
    }

    /** @var array<string, string> */
    protected $rules = [
        'tgl_transaksi' => 'required|date|before_or_equal:today',
        'jumlah_transaksi' => 'required|numeric|min:0',
        'selectedJukir' => 'required',
        'no_kwitansi' => 'required',
        'type' => 'required',
        'dokumen' => 'required|mimes:pdf|max:2000',
    ];

    /** @var array<string, string> */
    protected $messages = [
        'tgl_terbit_qr.required' => 'Harap mengisi Tgl terbit QR terlebih dahulu pada menu jukir !',
        'tgl_transaksi.before_or_equal' => 'Tgl maksimal hari ini',
    ];

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    public function addTransTunai(): void
    {
        $this->validate();

        $this->jukir_id = $this->selectedJukir;

        $jukir = Jukir::with('lokasi')->find($this->jukir_id);
        $areaId = ($jukir && $jukir->lokasi) ? $jukir->lokasi->area_id : ($jukir->area_id ?? null);

        $this->bulan = Carbon::parse($this->tgl_transaksi)->format('m');
        $this->tahun = Carbon::parse($this->tgl_transaksi)->format('Y');

        $this->setDokumen();

        TransaksiTunai::create([
            'tgl_transaksi' => $this->tgl_transaksi,
            'jumlah_transaksi' => $this->jumlah_transaksi,
            'no_kwitansi' => $this->no_kwitansi,
            'jukir_id' => $this->jukir_id,
            'area_id' => $areaId,
            'keterangan' => $this->keterangan,
            'type' => $this->type,
            'dokumen' => $this->dokumen,
        ]);

        // set ket_jukir ke Active
        if ($this->type == 'Migrasi') {
            if ($jukir && $jukir->ket_jukir == 'Pending') {
                $jukir->update([
                    'ket_jukir' => 'Active',
                ]);
            }
        }

        SyncTunaiPeriodSummary::dispatch((int) $this->tahun, (int) $this->bulan, [(int) $this->jukir_id]);

        $this->clearForm();

        $this->dispatch('transTunaiAdded');
        $this->dispatch('transaksi-added');
        $this->dispatch('notify', type: 'success', message: 'Transaksi Setoran Tunai berhasil disimpan!');
        session()->flash('message', 'Transaksi Setoran Tunai berhasil disimpan!');
    }

    public function clearForm(): void
    {
        $this->tgl_transaksi = '';
        $this->jumlah_transaksi = '';
        $this->jukir_id = '';
        $this->type = '';
        $this->selectedJukir = 0;
        $this->no_kwitansi = '';
        $this->potensi_harian = null;
        $this->tgl_terbit_qr = null;
        $this->tgl_perjanjian = null;
        $this->jml_hari_kerja = null;
        $this->dokumen = '';
    }

    private function setDokumen(): void
    {
        $this->dokumen = $this->dokumen->store('document_tunai', 'local');
    }

    public function updatedType($value): void
    {
        if ($value == 'Non-Migrasi') {
            $this->potensi_harian = null;
            $this->tgl_terbit_qr = null;
            $this->tgl_perjanjian = null;
            $this->jml_hari_kerja = null;
        }
    }

    public function updatedSelectedJukir($value): void
    {
        if ($value != 0) {
            $jukir = Jukir::find($value);
            $this->hari_libur = $jukir ? json_decode((string) $jukir->hari_libur) : null;

            if ($jukir && $jukir->tgl_terbit_qr != null) {
                $this->tgl_perjanjian = $jukir->tgl_perjanjian;
                $this->tgl_terbit_qr = $jukir->tgl_terbit_qr;
                $this->potensi_harian = $jukir->potensi_harian;

                $start = Carbon::parse($this->tgl_perjanjian);
                $finish = Carbon::parse($this->tgl_terbit_qr);

                $this->jml_hari_kerja = $start->diffInDays($finish);
                $this->tgl_transaksi = $this->tgl_terbit_qr;
            } else {
                $this->tgl_terbit_qr = null;
                $this->potensi_harian = null;
                $this->tgl_perjanjian = null;
                $this->jml_bayar = null;
                $this->jml_hari_kerja = null;
            }
        } elseif ($value == 0) {
            $this->clearForm();
        }
    }
}
