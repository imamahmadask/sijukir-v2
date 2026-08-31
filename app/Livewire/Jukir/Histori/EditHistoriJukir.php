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

class EditHistoriJukir extends Component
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

    public $historiId;

    public $jml_hari_libur = 0;

    public $potensi_harian = 0;

    public $real_potensi_harian;

    public $kompensasi;

    public $kompensasi_pkh = 0;

    public $tgl_setor;

    public $jumlah;

    public $tahun_kurang_setor;

    public $bayarKurangSetor;

    public function render()
    {
        return view('livewire.jukir.histori.edit-histori-jukir');
    }

    protected $listeners = [
        'getHistori' => 'showHistori',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'tgl_histori' => 'required|date',
        'jenis_histori' => 'required',
        'histori' => 'required',
        'no_surat' => 'required',
        'jml_hari_libur' => 'required_if:jenis_histori,Jukir Libur, Kompensasi PKH',
        'potensi_harian' => 'required_if:jenis_histori,Jukir Libur, Kompensasi PKH',
        'kompensasi' => 'required_if:jenis_histori,Jukir Libur, Kompensasi PKH',
        'tahun_libur' => 'required_if:jenis_histori,Jukir Libur, Kompensasi PKH',
        'bulan_libur' => 'required_if:jenis_histori,Jukir Libur, Kompensasi PKH',
        'tgl_awal_libur' => 'required_if:jenis_histori,Jukir Libur, Kompensasi PKH',
        'tgl_akhir_libur' => 'required_if:jenis_histori,Jukir Libur, Kompensasi PKH',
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

    public function showHistori($histori)
    {
        $this->historiId = $histori['id'];
        $this->tgl_histori = $histori['tgl_histori'];
        $this->jenis_histori = $histori['jenis_histori'];
        $this->histori = $histori['histori'];
        $this->no_surat = $histori['no_surat'];
        $this->jml_hari_libur = $histori['jml_hari_libur'];
        $this->tahun_libur = $histori['tahun_libur'];
        $this->bulan_libur = $histori['bulan_libur'];
        $this->tgl_awal_libur = $histori['tgl_awal_libur'];
        $this->tgl_akhir_libur = $histori['tgl_akhir_libur'];
        $this->kompensasi = $histori['kompensasi'];
        $this->jukir_id = $histori['jukir_id'];

        $jukir = Jukir::find($this->jukir_id);

        $this->real_potensi_harian = $this->potensi_harian = ($jukir->uji_petik != null) ? $jukir->uji_petik : $jukir->potensi_harian;

        $this->potensi_harian = ($histori['potensi_harian'] != null) ? $histori['potensi_harian'] : $this->real_potensi_harian;

        $this->kompensasi_pkh = $this->real_potensi_harian - $this->potensi_harian;

        if ($this->jenis_histori == 'Bayar Kurang Setor') {
            $this->bayarKurangSetor = KurangSetor::where('histori_jukir_id', $this->historiId)->first();
            $this->tgl_setor = $this->bayarKurangSetor->tgl_setor;
            $this->jumlah = $this->bayarKurangSetor->jumlah;
            $this->tahun_kurang_setor = $this->bayarKurangSetor->tahun;
        }
    }

    public function editHistori()
    {
        $this->validate();

        if ($this->historiId) {
            $histori = HistoriJukir::find($this->historiId);

            if ($this->jenis_histori != 'Jukir Libur' && $this->jenis_histori != 'Kompensasi PKH' && $this->jenis_histori != 'Bayar Kurang Setor') {
                $this->jml_hari_libur = null;
                $this->tahun_libur = null;
                $this->bulan_libur = null;
                $this->tgl_awal_libur = null;
                $this->tgl_akhir_libur = null;
                $this->potensi_harian = null;
                $this->kompensasi = null;
                $this->bayarKurangSetor = null;
            }

            if ($this->tahun_libur < '2025') {
                $this->bulan_libur = null;
            }

            $histori->update([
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
                'edited_by' => Auth::user()->name,
            ]);

            if ($this->jenis_histori == 'Bayar Kurang Setor') {
                $this->handleBayarKurangSetor();
            }

            if ($this->jenis_histori == 'Kompensasi PKH' || $this->jenis_histori == 'Jukir Libur') {
                if ($this->tahun_libur >= '2025') {
                    $summaryJukirMonth = SummaryJukirMonth::where('jukir_id', $this->jukir_id)->where('bulan', $this->bulan_libur)
                        ->where('tahun', $this->tahun_libur)->firstOrFail();

                    if ($summaryJukirMonth) {
                        $totalKompensasi = HistoriJukir::where('jukir_id', $this->jukir_id)
                            ->where('bulan_libur', $this->bulan_libur)
                            ->where('tahun_libur', $this->tahun_libur)
                            ->sum('kompensasi');

                        $summaryJukirMonth->update([
                            'kompensasi' => $totalKompensasi,
                            'kurang_setor' => ($summaryJukirMonth->non_tunai + $totalKompensasi) - $summaryJukirMonth->potensi,
                            'total' => $summaryJukirMonth->non_tunai + $summaryJukirMonth->tunai,
                            // 'kurang_setor' => $summaryJukirMonth->non_tunai - $summaryJukirMonth->potensi,
                        ]);
                    }
                }
            }

            $this->dispatch('historiEdited');

            $this->clearForm();

            $this->dispatch('histori-edited');
        }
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
        $this->kompensasi = '';
        $this->bayarKurangSetor = null;
        $this->tgl_setor = '';
        $this->jumlah = '';
        $this->tahun_kurang_setor = '';
    }

    public function updatedJenisHistori($value)
    {
        if ($value == 'Jukir Libur' || $value == 'Kompensasi PKH') {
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

    private function handleBayarKurangSetor()
    {
        $this->updateKurangSetor();

        $tahun_setor = Carbon::parse($this->tgl_setor)->format('Y');
        $jumlahBayarKurangSetor = $this->calculateKurangSetorAmount($this->tahun_kurang_setor);
        $jumlahBayarKurangSetorTotal = $this->calculateKurangSetorAmount($tahun_setor, 'year');

        $summaryjukir = $this->getSummaryJukir($this->tahun_kurang_setor);

        if ($tahun_setor == $this->tahun_kurang_setor) {
            $this->updateSummaryForSameYear($summaryjukir, $jumlahBayarKurangSetor, $jumlahBayarKurangSetorTotal);
        } else {
            $this->updateSummaryForDifferentYear(
                $summaryjukir,
                $jumlahBayarKurangSetor,
                $jumlahBayarKurangSetorTotal,
                $tahun_setor
            );
        }
    }

    private function updateKurangSetor()
    {
        $this->bayarKurangSetor->update([
            'tgl_setor' => $this->tgl_setor,
            'jumlah' => $this->jumlah,
            'tahun' => $this->tahun_kurang_setor,
        ]);
    }

    private function calculateKurangSetorAmount($year, $type = 'exact')
    {
        $query = KurangSetor::where('jukir_id', $this->jukir_id);

        if ($type === 'exact') {
            $query->where('tahun', $year);
        } else {
            $query->whereYear('tgl_setor', $year);
        }

        return $query->sum('jumlah');
    }

    private function getSummaryJukir($year)
    {
        return SummaryJukir::where('jukir_id', $this->jukir_id)
            ->where('tahun', $year)
            ->first();
    }

    private function updateSummaryForSameYear($summary, $jumlahBayarKurangSetor, $jumlahBayarKurangSetorTotal)
    {
        $summary->update([
            'bayar_kurang_setor' => $jumlahBayarKurangSetor,
            'setoran_harian' => $summary->non_tunai - $jumlahBayarKurangSetorTotal,
            'kurang_setor' => $this->calculateKurangSetor($summary, $jumlahBayarKurangSetor),
        ]);
    }

    private function updateSummaryForDifferentYear($summary, $jumlahBayarKurangSetor, $jumlahBayarKurangSetorTotal, $tahun_setor)
    {
        $summaryjukir_setor = $this->getSummaryJukir($tahun_setor);

        $query = KurangSetor::where('jukir_id', $this->jukir_id)->where('tahun', Carbon::parse($this->tgl_setor)->format('Y'))->sum('jumlah');
        $summaryjukir_setor->update([
            'setoran_harian' => $summaryjukir_setor->non_tunai - $jumlahBayarKurangSetorTotal,
            'kurang_setor' => $this->calculateKurangSetor($summaryjukir_setor, $query),
        ]);

        $summary->update([
            'bayar_kurang_setor' => $jumlahBayarKurangSetor,
            'setoran_harian' => $summary->non_tunai,
            'kurang_setor' => $this->calculateKurangSetor($summary, $jumlahBayarKurangSetor),
        ]);
    }

    private function calculateKurangSetor($summary, $jumlahBayarKurangSetor)
    {
        return ($summary->setoran_harian + $jumlahBayarKurangSetor + $summary->kompensasi) - $summary->potensi;
    }
}
