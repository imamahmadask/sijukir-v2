<?php

namespace App\Livewire\Jukir\Histori;

use App\Models\HistoriJukir;
use App\Models\Jukir;
use App\Models\KurangSetor;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateHistoriJukir extends Component
{
    public $jukir_id;

    public $tgl_histori;

    public $jenis_histori;

    public $histori;

    public $created_by;

    public $edited_by;

    public $no_surat;

    public $tahun_libur;

    public $tgl_awal_libur;

    public $tgl_akhir_libur;

    public $bulan_libur;

    public $jml_hari_libur = 0;

    public $potensi_harian = 0;

    public $real_potensi_harian;

    public $kompensasi;

    public $kompensasi_pkh = 0;

    public $tahun;

    public $tgl_setor;

    public $jumlah;

    public function render()
    {
        return view('livewire.jukir.histori.create-histori-jukir');
    }

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'tgl_histori' => 'required|date',
        'jenis_histori' => 'required',
        'histori' => 'required',
        'no_surat' => 'required',
        'jml_hari_libur' => 'required_if:jenis_histori, Jukir Libur, Kompensasi PKH',
        'potensi_harian' => 'required_if:jenis_histori, Jukir Libur, Kompensasi PKH',
        'kompensasi' => 'required_if:jenis_histori, Jukir Libur, Kompensasi PKH',
        'tahun_libur' => 'required_if:jenis_histori, Jukir Libur, Kompensasi PKH',
        'bulan_libur' => 'required_if:jenis_histori, Jukir Libur, Kompensasi PKH',
        'tgl_awal_libur' => 'required_if:jenis_histori, Jukir Libur, Kompensasi PKH',
        'tgl_akhir_libur' => 'required_if:jenis_histori, Jukir Libur, Kompensasi PKH',
    ];

    // pesan error khusus
    protected $messages = [
        'jml_hari_libur.required_if' => 'Jumlah Hari Libur harus diisi',
        'tgl_awal_libur.required_if' => 'Tgl Awal Libur harus diisi',
        'tgl_akhir_libur.required_if' => 'Tgl Akhir Libur harus diisi',
        'tahun_libur.required_if' => 'Tahun Libur harus diisi',
        'bulan_libur.required_if' => 'Bulan Libur harus diisi',
        'potensi_harian.required_if' => 'Potensi Harian harus diisi',
        'kompensasi.required_if' => 'Kompensasi harus diisi',

    ];

    public function addHistori()
    {
        $this->validate();

        if ($this->jenis_histori != 'Jukir Libur' && $this->jenis_histori != 'Kompensasi PKH') {
            $this->jml_hari_libur = null;
            $this->tahun_libur = null;
            $this->bulan_libur = null;
            $this->tgl_awal_libur = null;
            $this->tgl_akhir_libur = null;
            $this->potensi_harian = null;
            $this->kompensasi = null;
        }

        if ($this->tahun_libur < '2025') {
            $this->bulan_libur = null;
        }

        HistoriJukir::create([
            'tgl_histori' => $this->tgl_histori,
            'no_surat' => $this->no_surat,
            'jenis_histori' => $this->jenis_histori,
            'histori' => $this->histori,
            'jml_hari_libur' => $this->jml_hari_libur,
            'tahun_libur' => $this->tahun_libur,
            'bulan_libur' => $this->bulan_libur,
            'tgl_awal_libur' => $this->tgl_awal_libur,
            'tgl_akhir_libur' => $this->tgl_akhir_libur,
            'potensi_harian' => $this->potensi_harian,
            'kompensasi' => $this->kompensasi,
            'jukir_id' => $this->jukir_id,
            'created_by' => Auth::user()->name,
            'edited_by' => Auth::user()->name,
        ]);

        if ($this->jenis_histori == 'Kompensasi PKH' || $this->jenis_histori == 'Jukir Libur') {

            if ($this->tahun_libur >= '2025') {
                $summaryJukirMonth = SummaryJukirMonth::where('jukir_id', $this->jukir_id)->where('bulan', $this->bulan_libur)
                    ->where('tahun', $this->tahun_libur)->first();

                if ($summaryJukirMonth) {
                    $totalKompensasi = HistoriJukir::where('jukir_id', $this->jukir_id)
                        ->where('bulan_libur', $this->bulan_libur)
                        ->where('tahun_libur', $this->tahun_libur)
                        ->sum('kompensasi');

                    $summaryJukirMonth->update([
                        'kompensasi' => $totalKompensasi,
                        'kurang_setor' => ($summaryJukirMonth->non_tunai + $totalKompensasi) - $summaryJukirMonth->potensi,
                        'total' => $summaryJukirMonth->non_tunai + $summaryJukirMonth->tunai,
                    ]);
                }
            }
        }

        if ($this->jenis_histori == 'Bayar Kurang Setor') {
            KurangSetor::create([
                'jukir_id' => $this->jukir_id,
                'tahun' => $this->tahun,
                'tgl_setor' => $this->tgl_setor,
                'jumlah' => $this->jumlah,
                'histori_jukir_id' => HistoriJukir::where('jukir_id', $this->jukir_id)
                    ->latest()
                    ->first()
                    ->id,
            ]);

            $summaryjukir = SummaryJukir::where('jukir_id', $this->jukir_id)
                ->where('tahun', $this->tahun)
                ->firstOrFail();

            $totalBayarKurangSetor = $summaryjukir->bayar_kurang_setor + $this->jumlah;

            $summaryjukir->update([
                'bayar_kurang_setor' => $totalBayarKurangSetor,
                'setoran_harian' => $summaryjukir->non_tunai - $totalBayarKurangSetor,
            ]);
        }

        $this->dispatch('historiAdded');

        $this->clearForm();

        $this->dispatch('histori-added');
    }

    public function clearForm()
    {
        $this->tgl_histori = '';
        $this->no_surat = '';
        $this->jenis_histori = '';
        $this->histori = '';
        $this->jml_hari_libur = 0;
        $this->tahun_libur = '';
        $this->bulan_libur = '';
        $this->tgl_awal_libur = '';
        $this->tgl_akhir_libur = '';
        $this->potensi_harian = 0;
        $this->kompensasi = 0;
        $this->tahun = '';
        $this->tgl_setor = '';
        $this->jumlah = 0;
    }

    public function mount()
    {
        $jukir = Jukir::find($this->jukir_id);

        $this->real_potensi_harian = $this->potensi_harian = ($jukir->uji_petik != null) ? $jukir->uji_petik : $jukir->potensi_harian;

        $this->potensi_harian = $this->real_potensi_harian;

        $this->kompensasi_pkh = $this->real_potensi_harian - $this->potensi_harian;
    }

    public function updatedJenisHistori($value)
    {
        if ($value == 'Bayar Kurang Setor') {
            $this->tahun = '';
            $this->tgl_setor = '';
            $this->jumlah = '';
        } elseif ($value == 'Jukir Libur' || $value == 'Kompensasi PKH') {
            $jukir = Jukir::find($this->jukir_id);

            $this->potensi_harian = ($jukir->uji_petik != null) ? $jukir->uji_petik : $jukir->potensi_harian;

            $this->kompensasi = $this->potensi_harian * $this->jml_hari_libur;
        } else {
            $this->jml_hari_libur = 0;
            $this->tahun_libur = 0;
            $this->bulan_libur = 0;
            $this->tgl_awal_libur = null;
            $this->tgl_akhir_libur = null;
            $this->potensi_harian = 0;
            $this->kompensasi = 0;
        }
    }

    public function updatedJmlHariLibur($value)
    {
        if ($value) {
            if ($this->jenis_histori == 'Jukir Libur') {
                $this->kompensasi = $this->potensi_harian * $value;
            } elseif ($this->jenis_histori == 'Kompensasi PKH') {
                $this->kompensasi_pkh = $this->real_potensi_harian - $this->potensi_harian;
                $this->kompensasi = $this->kompensasi_pkh * $value;
            }
        }

    }

    public function updatedPotensiHarian($value)
    {
        if ($value) {
            if ($this->jenis_histori == 'Jukir Libur') {
                $this->kompensasi = $this->jml_hari_libur * $value;
            } elseif ($this->jenis_histori == 'Kompensasi PKH') {
                if ($value != $this->real_potensi_harian) {
                    $this->kompensasi_pkh = $this->real_potensi_harian - $value;
                    $this->kompensasi = $this->jml_hari_libur * $this->kompensasi_pkh;
                } else {
                    $this->kompensasi = $this->jml_hari_libur * $value;
                }
            }
        }
    }

    public function updatedTglAkhirLibur($value)
    {
        if ($value) {
            $tgl_akhir = Carbon::parse($value);
            $this->jml_hari_libur = $tgl_akhir->diffInDays($this->tgl_awal_libur) + 1;
            $this->tahun_libur = $tgl_akhir->format('Y');

            if ($this->tahun_libur >= '2025') {
                $this->bulan_libur = (int) $tgl_akhir->format('m');
            }

            if ($this->jenis_histori == 'Jukir Libur') {
                $this->kompensasi = $this->jml_hari_libur * $this->potensi_harian;
            } elseif ($this->jenis_histori == 'Kompensasi PKH') {
                if ($this->potensi_harian != $this->real_potensi_harian) {
                    $this->kompensasi_pkh = $this->real_potensi_harian - $this->potensi_harian;
                    $this->kompensasi = $this->jml_hari_libur * $this->kompensasi_pkh;
                } else {
                    $this->kompensasi = $this->jml_hari_libur * $this->potensi_harian;
                }
            }
        }
    }

    public function updatedTglAwalLibur($value)
    {
        if ($value) {
            $tgl_awal = Carbon::parse($value);
            $this->jml_hari_libur = $tgl_awal->diffInDays($this->tgl_akhir_libur) + 1;
            $this->tahun_libur = $tgl_awal->format('Y');
            if ($this->tahun_libur >= '2025') {
                $this->bulan_libur = (int) $tgl_awal->format('m');
            }

            if ($this->jenis_histori == 'Jukir Libur') {
                $this->kompensasi = $this->jml_hari_libur * $this->potensi_harian;
            } elseif ($this->jenis_histori == 'Kompensasi PKH') {
                if ($this->potensi_harian != $this->real_potensi_harian) {
                    $this->kompensasi_pkh = $this->real_potensi_harian - $this->potensi_harian;
                    $this->kompensasi = $this->jml_hari_libur * $this->kompensasi_pkh;
                } else {
                    $this->kompensasi = $this->jml_hari_libur * $this->potensi_harian;
                }
            }
        }
    }
}
