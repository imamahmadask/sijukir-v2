<?php

namespace App\Livewire\Klarifikasi;

use App\Models\Jukir;
use App\Models\SuratKlarifikasi;
use App\Models\SuratPeringatan;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CreateKlarifikasiWithPeringatan extends Component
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

    public $is_lunas;

    public $kompensasi = 0;

    public $kurang_setor_2022;

    public $kurang_setor_2023;

    public $kurang_setor_2024;

    public $kurang_setor_2025;

    public $kurang_setor_2026;

    public $total_kurang_setor = 0;

    public $jml_cicilan_1;

    public $jml_cicilan_2;

    public $jml_cicilan_3;

    public $tgl_cicilan_1;

    public $tgl_cicilan_2;

    public $tgl_cicilan_3;

    public $jukirs = [];

    public $riwayat = [];

    public $cicilan = [];

    public $tahun = ['2022', '2023', '2024', '2025', '2026'];

    public $peringatan_id;

    public $jukir_id;

    public $kode;

    public $tanggal_sp;

    public $periode;

    public function render()
    {
        return view('livewire.klarifikasi.create-klarifikasi-with-peringatan');
    }

    protected function rules()
    {
        return [
            'tipe' => 'required',
            'no_surat' => 'required',
            'selectedJukir' => 'required',
            'tgl_klarifikasi' => 'required|date',
            'kurang_setor_2022' => 'required',
            'kurang_setor_2023' => 'required',
            'kurang_setor_2024' => 'required',
            'kurang_setor_2025' => 'required',
            'kurang_setor_2026' => 'required',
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

    public function mount()
    {
        $this->jukirs = Jukir::with('lokasi')
            ->whereNot('ket_jukir', 'Non-Active')
            ->where('status', 'Non-Tunai')
            ->orderBy('nama_jukir', 'Asc')
            ->orderBy('kode_jukir', 'Asc')
            ->get();

        $this->tipe = 'Surat Kurang Setor';
        $this->no_surat = SuratPeringatan::generateNextNoSurat($this->tipe);
    }

    public function addKlarifikasiPeringatan()
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Admin dan User.');
        }

        $this->validate();

        foreach ($this->tahun as $tahun) {
            $this->riwayat[] = [
                'tahun' => $tahun,
                'jumlah' => $this->{'kurang_setor_'.$tahun},
            ];
        }

        for ($i = 1; $i <= $this->banyak_cicilan; $i++) {
            $this->cicilan[] = [
                'tanggal' => $this->{'tgl_cicilan_'.$i},
                'jumlah' => $this->{'jml_cicilan_'.$i},
            ];
        }

        if ($this->cara_bayar == 'Nihil' || $this->jml_kurang_setor == 0) {
            $this->is_lunas = 1;
        } else {
            $this->is_lunas = 0;
        }

        $this->kode = $this->selectedJukir.'SKRS';

        $peringatan = SuratPeringatan::create([
            'kode' => $this->kode,
            'jukir_id' => $this->selectedJukir,
            'tipe' => $this->tipe,
            'no_sp' => $this->no_surat,
            'tanggal_sp' => $this->tgl_klarifikasi,
            'periode' => '-',
            'kurang_setor' => $this->jml_kurang_setor,
            'is_confirmed' => 1,
        ]);

        SuratKlarifikasi::create([
            'tgl_klarifikasi' => $this->tgl_klarifikasi,
            'no_surat' => $this->no_surat,
            'tipe' => $this->tipe,
            'jukir_id' => $this->selectedJukir,
            'riwayat' => $this->riwayat,
            'kompensasi' => $this->kompensasi,
            'jml_kurang_setor' => $this->jml_kurang_setor,
            'batas_setor' => $this->batas_setor,
            'cara_bayar' => $this->cara_bayar,
            'banyak_cicilan' => $this->banyak_cicilan,
            'cicilan' => $this->cicilan,
            'ket' => $this->ket,
            'is_lunas' => $this->is_lunas,
            'created_by' => Auth::user()->name,
            'surat_peringatan_id' => $peringatan->id,
        ]);

        $this->dispatch('klarifikasiPeringatanAdded');

        $this->clearForm();

        $this->dispatch('klarifikasi-peringatan-added');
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
    }

    public function updatedSelectedJukir($value)
    {
        $jukir = Jukir::find($value);
        $this->kurang_setor_2022 = $jukir->summaryJukirMonth->where('tahun', 2022)->sum('kurang_setor') * -1;
        $this->kurang_setor_2023 = $jukir->summaryJukirMonth->where('tahun', 2023)->sum('kurang_setor') * -1;
        $this->kurang_setor_2024 = $jukir->summaryJukirMonth->where('tahun', 2024)->sum('kurang_setor') * -1;
        $this->kurang_setor_2025 = $jukir->summaryJukirMonth->where('tahun', 2025)->sum('kurang_setor') * -1;
        $this->kurang_setor_2026 = $jukir->summaryJukirMonth->where('tahun', 2026)->sum('kurang_setor') * -1;
        $this->jml_kurang_setor = $this->kurang_setor_2022 + $this->kurang_setor_2023 + $this->kurang_setor_2024 + $this->kurang_setor_2025 + $this->kurang_setor_2026;
    }

    public function updatedKompensasi($value)
    {
        if ($value >= 0) {
            $this->jml_kurang_setor = $this->kurang_setor_2022 + $this->kurang_setor_2023 + $this->kurang_setor_2024 + $this->kurang_setor_2025 + $this->kurang_setor_2026 - $value;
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

    public function updatedKurangSetor2022($value)
    {
        $this->updateTotalKurangSetor('2022', $value);
    }

    public function updatedKurangSetor2023($value)
    {
        $this->updateTotalKurangSetor('2023', $value);
    }

    public function updatedKurangSetor2024($value)
    {
        $this->updateTotalKurangSetor('2024', $value);
    }

    public function updatedKurangSetor2025($value)
    {
        $this->updateTotalKurangSetor('2025', $value);
    }

    public function updatedKurangSetor2026($value)
    {
        $this->updateTotalKurangSetor('2026', $value);
    }

    private function updateTotalKurangSetor($year, $value)
    {
        if ($value >= 0) {
            $total = 0;
            foreach (['2022', '2023', '2024', '2025', '2026'] as $tahun) {
                $propertyName = "kurang_setor_$tahun";
                $total += ($tahun == $year) ? $value : $this->$propertyName;
            }
            $this->jml_kurang_setor = $total - $this->kompensasi;
        }
    }
}
