<?php

namespace App\Livewire\Klarifikasi;

use App\Models\Jukir;
use App\Models\SuratKlarifikasi;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EditKlarifikasi extends Component
{
    public $tipe;

    public $no_surat;

    public $selectedJukir;

    public $tgl_klarifikasi;

    public $jml_kurang_setor;

    public $total_bayar;

    public $batas_setor;

    public $cara_bayar;

    public $ket;

    public $created_by;

    public $edited_by;

    public $banyak_cicilan;

    public $kompensasi;

    public $is_lunas = 0;

    // public $kurang_setor_2022, $kurang_setor_2023, $total_kurang_setor;
    // public $jml_cicilan_1, $jml_cicilan_2, $jml_cicilan_3, $tgl_cicilan_1, $tgl_cicilan_2, $tgl_cicilan_3;
    public $jukirs = [];

    public $riwayat = [];

    public $cicilan = [];

    public $existingCicilan = [];

    public $klarifikasiId;

    public function render()
    {
        return view('livewire.klarifikasi.edit-klarifikasi');
    }

    protected $listeners = [
        'getKlarifikasi' => 'showKlarifikasi',
    ];

    protected function rules()
    {
        return [
            'tipe' => 'required',
            'no_surat' => 'required',
            'selectedJukir' => 'required',
            'tgl_klarifikasi' => 'required|date',
            'jml_kurang_setor' => 'required|numeric',
            'batas_setor' => 'required|date',
            'cara_bayar' => 'required',
            'banyak_cicilan' => 'numeric',
        ];
    }

    // realtime validation form
    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function showKlarifikasi($klarifikasi)
    {
        $this->klarifikasiId = $klarifikasi['id'];
        $this->tipe = $klarifikasi['tipe'];
        $this->no_surat = $klarifikasi['no_surat'];
        $this->kompensasi = $klarifikasi['kompensasi'];
        $this->riwayat = $klarifikasi['riwayat'];
        $this->existingCicilan = $klarifikasi['cicilan'];
        $this->tgl_klarifikasi = $klarifikasi['tgl_klarifikasi'];
        $this->jml_kurang_setor = $klarifikasi['jml_kurang_setor'];
        $this->total_bayar = $klarifikasi['total_bayar'];
        $this->batas_setor = $klarifikasi['batas_setor'];
        $this->cara_bayar = $klarifikasi['cara_bayar'];
        $this->banyak_cicilan = $klarifikasi['banyak_cicilan'];
        $this->ket = $klarifikasi['ket'];
        $this->selectedJukir = Jukir::find($klarifikasi['jukir_id'])->nama_jukir;

        for ($i = 0; $i < $this->banyak_cicilan; $i++) {
            if (isset($this->existingCicilan[$i])) {
                $this->cicilan[$i] = $this->existingCicilan[$i];
            } else {
                $this->cicilan[$i] = ['tanggal' => null, 'jumlah' => null];
            }
        }
    }

    public function editKlarifikasi()
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Admin dan User.');
        }

        $this->validate();

        if ($this->klarifikasiId) {
            $klarifikasi = SuratKlarifikasi::find($this->klarifikasiId);

            if ($this->cara_bayar == 'Lunas') {
                $this->banyak_cicilan = 0;
                $this->cicilan = [];
            }

            if (! $klarifikasi->cicilan) {
                for ($i = 1; $i <= $this->banyak_cicilan; $i++) {
                    $this->cicilan[] = [
                        'tanggal' => $this->{'tgl_cicilan_'.$i},
                        'jumlah' => $this->{'jml_cicilan_'.$i},
                    ];
                }
            }

            if ($this->cara_bayar == 'Nihil' || $this->jml_kurang_setor == 0) {
                $this->is_lunas = 1;
            }

            $klarifikasi->update([
                'tgl_klarifikasi' => $this->tgl_klarifikasi,
                'no_surat' => $this->no_surat,
                'tipe' => $this->tipe,
                // 'jukir_id' => $this->selectedJukir,
                'riwayat' => $this->riwayat,
                'kompensasi' => $this->kompensasi,
                'jml_kurang_setor' => $this->jml_kurang_setor,
                'batas_setor' => $this->batas_setor,
                'cara_bayar' => $this->cara_bayar,
                'banyak_cicilan' => $this->banyak_cicilan,
                'cicilan' => $this->cicilan,
                'ket' => $this->ket,
                'is_lunas' => $this->is_lunas,
                'edited_by' => Auth::user()->name,
            ]);

            $this->dispatch('klarifikasiEdited');

            $this->clearForm();

            $this->dispatch('klarifikasi-edited');
            $this->dispatch('notify', type: 'success', message: 'Surat Klarifikasi berhasil diperbarui!');
            session()->flash('message', 'Surat Klarifikasi berhasil diperbarui!');
        }
    }

    public function mount()
    {
        $this->jukirs = Jukir::with('lokasi')
            ->where('ket_jukir', 'Active')
            ->where('status', 'Non-Tunai')
            ->get();
    }

    public function clearForm()
    {
        $this->tipe = '';
        $this->selectedJukir = '';
        $this->kompensasi = 0;
        $this->no_surat = '';
        $this->tgl_klarifikasi = '';
        $this->jml_kurang_setor = '';
        $this->total_bayar = '';
        $this->batas_setor = '';
        $this->cara_bayar = '';
        $this->ket = '';
        $this->is_lunas = 0;
        $this->banyak_cicilan = 0;
        $this->riwayat = [];
        $this->cicilan = [];
        $this->created_by = '';
    }

    public function updatedKompensasi($value)
    {
        if ($value) {
            $total = 0;

            foreach ($this->riwayat as $data) {
                $total += $data['jumlah'];
            }

            $this->jml_kurang_setor = $total - $value;
        }
    }

    public function updatedBanyakCicilan()
    {
        if ($this->banyak_cicilan > count($this->cicilan)) {
            $this->cicilan = array_pad($this->cicilan, $this->banyak_cicilan, ['tanggal' => null, 'jumlah' => null]);
        } elseif ($this->banyak_cicilan < count($this->cicilan)) {
            $this->cicilan = array_slice($this->cicilan, 0, $this->banyak_cicilan);
        }
    }

    public function updatedCaraBayar($value)
    {
        if ($value == 'Cicil') {
            $this->banyak_cicilan = 2;
        } elseif ($value == 'Lunas' || $value == 'Nihil') {
            $this->banyak_cicilan = 0;
        }
    }

    public function updatedRiwayat($value)
    {
        $total = 0;

        // Iterasi melalui array $riwayat untuk menjumlahkan nilai jumlah
        foreach ($this->riwayat as $data) {
            $total += $data['jumlah'];
        }

        // Set total ke dalam sebuah properti di komponen
        $this->jml_kurang_setor = $total;
    }
}
