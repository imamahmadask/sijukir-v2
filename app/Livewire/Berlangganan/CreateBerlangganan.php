<?php

namespace App\Livewire\Berlangganan;

use App\Models\ParkirBerlangganan;
use App\Models\SummaryKategori;
use App\Models\SummaryMonth;
use App\Models\Target;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateBerlangganan extends Component
{
    public $jenis;

    public $nomor;

    public $nama;

    public $no_pol;

    public $alamat;

    public $awal_berlaku;

    public $akhir_berlaku;

    public $tgl_dikeluarkan;

    public $jumlah;

    public $status;

    public $keterangan;

    public $tahun;

    public $bulan;

    public $masa_berlaku = 6;

    public function render()
    {
        return view('livewire.berlangganan.create-berlangganan');
    }

    protected $rules = [
        'jenis' => 'required',
        'jumlah' => 'required|numeric|min:0',
        'nama' => 'required',
        'no_pol' => 'required',
        'alamat' => 'required',
        'status' => 'required',
        'tgl_dikeluarkan' => 'required|date|before_or_equal:today',
        'masa_berlaku' => 'required',
        'awal_berlaku' => 'required|date',
        'akhir_berlaku' => 'required|date',
    ];

    // realtime validation form
    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function addBerlangganan()
    {

        $this->validate();

        $this->tahun = Carbon::parse($this->tgl_dikeluarkan)->format('Y');
        $this->bulan = Carbon::parse($this->tgl_dikeluarkan)->format('m');

        ParkirBerlangganan::create([
            'nomor' => $this->nomor,
            'jenis' => $this->jenis,
            'nama' => $this->nama,
            'no_pol' => $this->no_pol,
            'alamat' => $this->alamat,
            'status' => $this->status,
            'jumlah' => $this->jumlah,
            'keterangan' => $this->keterangan,
            'masa_berlaku' => $this->masa_berlaku,
            'awal_berlaku' => $this->awal_berlaku,
            'akhir_berlaku' => $this->akhir_berlaku,
            'tgl_dikeluarkan' => $this->tgl_dikeluarkan,
        ]);

        $this->updateSummaryMonth();

        $this->updateTarget();

        $this->updateKategori($this->bulan, $this->tahun);

        $this->dispatch('berlanggananAdded');

        $this->clearForm();

        $this->dispatch('berlangganan-added');
        $this->dispatch('notify', type: 'success', message: 'Data Parkir Berlangganan berhasil ditambahkan!');
        session()->flash('message', 'Data Parkir Berlangganan berhasil ditambahkan!');
    }

    public function clearForm()
    {
        $this->jenis = '';
        $this->jumlah = '';
        $this->no_pol = '';
        $this->nama = '';
        $this->nomor = '';
        $this->alamat = '';
        $this->status = '';
        $this->keterangan = '';
        $this->awal_berlaku = null;
        $this->akhir_berlaku = null;
    }

    public function updatedJenis($value)
    {
        if ($value != 0) {
            if ($value == 'Mobil') {
                $this->jumlah = 50000;
            } elseif ($value == 'Truk') {
                $this->jumlah = 75000;
            } else {
                $this->jumlah = 0;
            }
        } elseif ($value == 0) {
            $this->jumlah = '';
        }
    }

    public function updatedStatus($value)
    {
        if ($value) {
            if ($value == 'Lainnya') {
                $this->masa_berlaku = 0;
            } else {
                $this->masa_berlaku = 6;
            }
        } else {
            $this->masa_berlaku = 6;
        }
    }

    public function updatedAwalBerlaku($value)
    {
        if ($this->masa_berlaku != '') {
            $this->akhir_berlaku = Carbon::parse($value)->addMonth($this->masa_berlaku)->toDateString();
        }
    }

    public function updatedTglDikeluarkan($value)
    {
        $this->awal_berlaku = $value;
        $this->akhir_berlaku = $value;
    }

    public function updateSummaryMonth()
    {
        $berlangganan = DB::table('parkir_berlangganans')
            ->selectRaw('DATE_FORMAT(tgl_dikeluarkan, "%m") as bln, DATE_FORMAT(tgl_dikeluarkan,"%Y") as thn,
                            sum(jumlah) as jumlah, max(tgl_dikeluarkan) as createdAt')
            ->groupBy('bln', 'thn')
            ->orderBy('createdAt', 'ASC')->get();

        foreach ($berlangganan as $data) {
            $tunai = SummaryMonth::where('bulan', $data->bln)->where('tahun', $data->thn)->value('tunai');
            $non_tunai = SummaryMonth::where('bulan', $data->bln)->where('tahun', $data->thn)->value('non_tunai');

            if (SummaryMonth::where('bulan', $data->bln)->where('tahun', $data->thn)->count() <= 0) {
                SummaryMonth::create([
                    'bulan' => $data->bln,
                    'tahun' => $data->thn,
                    'berlangganan' => $data->jumlah,
                    'total' => $non_tunai + $tunai + $data->jumlah,
                    'max_createdAt' => $data->createdAt,
                ]);
            } else {
                SummaryMonth::where('bulan', $data->bln)->where('tahun', $data->thn)
                    ->update([
                        'berlangganan' => $data->jumlah,
                        'total' => $non_tunai + $tunai + $data->jumlah,
                        'max_createdAt' => $data->createdAt,
                    ]);
            }
        }
    }

    public function updateTarget()
    {
        $pencapaian = SummaryMonth::where('tahun', $this->tahun)->sum('total');

        $target = Target::where('tahun', $this->tahun)->first();
        if ($target) {
            $sebelum = $target->penangguhan_year_before ?? 0;
            $setelah = $target->penangguhan_year_after ?? 0;
            $targetVal = $target->target ?: 1;

            $pencapaianAdjusted = ($pencapaian + $sebelum) - $setelah;
            $selisih = $pencapaianAdjusted - $target->target;
            $persentase = ($pencapaianAdjusted / $targetVal) * 100;

            $target->update([
                'pencapaian' => $pencapaian,
                'selisih' => $selisih,
                'persentase' => round($persentase, 2),
            ]);
        }
    }

    public function updateKategori($bulan, $tahun)
    {
        $totalBerlangganan = ParkirBerlangganan::whereYear('tgl_dikeluarkan', $tahun)
            ->whereMonth('tgl_dikeluarkan', $bulan)
            ->sum('jumlah');

        $summaryKategori = SummaryKategori::where('kategori', 'TJU')
            ->where('sub_kategori', 'Berlangganan')
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->first();

        if ($summaryKategori) {
            $summaryKategori->update([
                'berlangganan' => $totalBerlangganan,
                'total' => $totalBerlangganan,
            ]);
        } else {
            SummaryKategori::create([
                'tahun' => $tahun,
                'bulan' => $bulan,
                'kategori' => 'TJU',
                'sub_kategori' => 'Berlangganan',
                'tunai' => 0,
                'berlangganan' => $totalBerlangganan,
                'jml_trx' => 0,
                'non_tunai' => 0,
                'total' => $totalBerlangganan,
            ]);
        }
    }
}
