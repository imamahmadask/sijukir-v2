<?php

namespace App\Livewire\Klarifikasi;

use App\Models\SuratKlarifikasi;
use App\Models\SuratPeringatan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class CreateKlarifikasi extends Component
{
    public $tipe = 'Surat Kurang Setor';

    public $no_surat = '';

    public $selectedJukir;

    public $nama_jukir = '';

    public $tgl_klarifikasi;

    public $jml_kurang_setor = 0;

    public $total_bayar;

    public $batas_setor;

    public $cara_bayar = 'Lunas';

    public $ket = '';

    public $created_by;

    public $edited_by;

    public $banyak_cicilan = 2;

    public $is_lunas = 0;

    public $kompensasi = 0;

    public $kurang_setor_2022 = 0;

    public $kurang_setor_2023 = 0;

    public $kurang_setor_2024 = 0;

    public $kurang_setor_2025 = 0;

    public $kurang_setor_2026 = 0;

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

    public function render()
    {
        return view('livewire.klarifikasi.create-klarifikasi');
    }

    protected function rules(): array
    {
        return [
            'tipe' => 'required|string',
            'no_surat' => 'required|string',
            'selectedJukir' => 'required|exists:jukirs,id',
            'tgl_klarifikasi' => 'required|date',
            'kurang_setor_2022' => 'nullable|numeric|min:0',
            'kurang_setor_2023' => 'nullable|numeric|min:0',
            'kurang_setor_2024' => 'nullable|numeric|min:0',
            'kurang_setor_2025' => 'nullable|numeric|min:0',
            'kurang_setor_2026' => 'nullable|numeric|min:0',
            'kompensasi' => 'nullable|numeric|min:0',
            'jml_kurang_setor' => 'required|numeric|min:0',
            'batas_setor' => 'required|date',
            'cara_bayar' => 'required|in:Cicil,Lunas,Nihil',
            'banyak_cicilan' => $this->cara_bayar === 'Cicil' ? 'required|numeric|min:2|max:3' : 'nullable|numeric',
        ];
    }

    public function mount($peringatanId = null): void
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Admin dan User.');
        }

        $this->tgl_klarifikasi = date('Y-m-d');
        $this->batas_setor = Carbon::today()->addDays(14)->toDateString();
        $this->cara_bayar = 'Lunas';
        $this->banyak_cicilan = 2;
        $this->kompensasi = 0;

        if ($peringatanId) {
            $this->loadPeringatan($peringatanId);
        }
    }

    public function loadPeringatan($peringatanId): void
    {
        $peringatan = SuratPeringatan::with(['jukir.summaryJukirMonth', 'jukir.lokasi'])->find($peringatanId);
        if (! $peringatan) {
            return;
        }

        $this->showPeringatanModel($peringatan);
    }

    #[On('getPeringatan')]
    public function showPeringatan($peringatan): void
    {
        if (is_numeric($peringatan)) {
            $this->loadPeringatan($peringatan);

            return;
        }

        if (is_array($peringatan) && isset($peringatan['id'])) {
            $this->loadPeringatan($peringatan['id']);

            return;
        }

        if ($peringatan instanceof SuratPeringatan) {
            $this->showPeringatanModel($peringatan);
        }
    }

    protected function showPeringatanModel(SuratPeringatan $peringatan): void
    {
        $jukir = $peringatan->jukir;

        $this->peringatan_id = $peringatan->id;
        $this->tipe = $peringatan->tipe ?: 'Surat Kurang Setor';
        $this->no_surat = $peringatan->no_sp;
        $this->selectedJukir = $jukir?->id;
        $this->nama_jukir = $jukir ? "{$jukir->kode_jukir} - {$jukir->nama_jukir} (".($jukir->lokasi?->titik_parkir ?? '-').')' : '-';

        $sumDeficit = 0;
        foreach ($this->tahun as $th) {
            $deficit = 0;
            if ($jukir && $jukir->summaryJukirMonth) {
                $deficit = $jukir->summaryJukirMonth->where('tahun', (int) $th)->sum('kurang_setor');
                if ((int) $th < 2025) {
                    $deficit += $jukir->jmlKompensasi((int) $th);
                }
            }
            $val = max(0, (int) ($deficit * -1));
            $this->{'kurang_setor_'.$th} = $val;
            $sumDeficit += $val;
        }

        if ($sumDeficit > 0) {
            $this->jml_kurang_setor = $sumDeficit;
        } elseif ($peringatan->kurang_setor > 0) {
            $this->jml_kurang_setor = (int) $peringatan->kurang_setor;
            // Alokasikan ke tahun SP jika riwayat bulan bernilai 0
            $yearSp = Carbon::parse($peringatan->tanggal_sp ?? now())->year;
            if (in_array((string) $yearSp, $this->tahun)) {
                $this->{'kurang_setor_'.$yearSp} = $this->jml_kurang_setor;
            }
        } else {
            $this->jml_kurang_setor = 0;
        }

        if ($this->cara_bayar === 'Cicil') {
            $this->autoDistributeCicilan();
        }
    }

    public function updated($field): void
    {
        if (str_starts_with($field, 'kurang_setor_') || $field === 'kompensasi') {
            $total = 0;
            foreach ($this->tahun as $th) {
                $total += (float) ($this->{'kurang_setor_'.$th} ?? 0);
            }
            $kompensasi = (float) ($this->kompensasi ?? 0);
            $this->jml_kurang_setor = max(0, $total - $kompensasi);

            if ($this->cara_bayar === 'Cicil') {
                $this->autoDistributeCicilan();
            }
        }

        if ($field === 'cara_bayar') {
            if ($this->cara_bayar === 'Cicil') {
                $this->banyak_cicilan = $this->banyak_cicilan ?: 2;
                $this->autoDistributeCicilan();
            } else {
                $this->banyak_cicilan = 0;
            }
        }

        if ($field === 'banyak_cicilan' && $this->cara_bayar === 'Cicil') {
            $this->autoDistributeCicilan();
        }

        $this->validateOnly($field);
    }

    protected function autoDistributeCicilan(): void
    {
        $count = (int) $this->banyak_cicilan;
        if ($count < 2 || $count > 3 || ! $this->jml_kurang_setor) {
            return;
        }

        $perCicilan = floor($this->jml_kurang_setor / $count);
        $remainder = $this->jml_kurang_setor - ($perCicilan * $count);

        for ($i = 1; $i <= $count; $i++) {
            $this->{'jml_cicilan_'.$i} = $i === 1 ? ($perCicilan + $remainder) : $perCicilan;
            if (empty($this->{'tgl_cicilan_'.$i})) {
                $this->{'tgl_cicilan_'.$i} = Carbon::parse($this->tgl_klarifikasi ?? now())->addMonths($i)->endOfMonth()->toDateString();
            }
        }
    }

    public function addKlarifikasi(): void
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Admin dan User.');
        }

        $this->validate();

        $this->riwayat = [];
        foreach ($this->tahun as $tahun) {
            $this->riwayat[] = [
                'tahun' => (string) $tahun,
                'jumlah' => (float) ($this->{'kurang_setor_'.$tahun} ?? 0),
            ];
        }

        $this->cicilan = [];
        if ($this->cara_bayar === 'Cicil') {
            for ($i = 1; $i <= (int) $this->banyak_cicilan; $i++) {
                $this->cicilan[] = [
                    'tanggal' => $this->{'tgl_cicilan_'.$i} ?? null,
                    'jumlah' => (float) ($this->{'jml_cicilan_'.$i} ?? 0),
                ];
            }
        }

        $isLunas = ($this->cara_bayar === 'Nihil' || $this->jml_kurang_setor == 0) ? 1 : 0;

        SuratKlarifikasi::create([
            'tgl_klarifikasi' => $this->tgl_klarifikasi,
            'no_surat' => $this->no_surat,
            'tipe' => $this->tipe,
            'jukir_id' => $this->selectedJukir,
            'riwayat' => $this->riwayat,
            'kompensasi' => $this->kompensasi ?: 0,
            'jml_kurang_setor' => $this->jml_kurang_setor,
            'batas_setor' => $this->batas_setor,
            'cara_bayar' => $this->cara_bayar,
            'banyak_cicilan' => $this->cara_bayar === 'Cicil' ? $this->banyak_cicilan : null,
            'cicilan' => $this->cicilan,
            'ket' => $this->ket,
            'is_lunas' => $isLunas,
            'created_by' => Auth::user()->name,
            'surat_peringatan_id' => $this->peringatan_id,
        ]);

        if ($this->peringatan_id) {
            SuratPeringatan::where('id', $this->peringatan_id)
                ->update([
                    'is_confirmed' => 1,
                ]);
        }

        $this->clearForm();

        $this->dispatch('klarifikasiAdded');
        $this->dispatch('klarifikasi-added');
        $this->dispatch('closeModal');
        $this->dispatch('notify', type: 'success', message: 'Surat Klarifikasi berhasil diterbitkan!');
        session()->flash('message', 'Surat Klarifikasi berhasil diterbitkan!');
    }

    public function clearForm(): void
    {
        $this->peringatan_id = null;
        $this->selectedJukir = null;
        $this->nama_jukir = '';
        $this->no_surat = '';
        $this->tipe = 'Surat Kurang Setor';
        $this->tgl_klarifikasi = date('Y-m-d');
        $this->batas_setor = Carbon::today()->addDays(14)->toDateString();
        $this->cara_bayar = 'Lunas';
        $this->banyak_cicilan = 2;
        $this->kompensasi = 0;
        $this->jml_kurang_setor = 0;
        $this->ket = '';
        $this->riwayat = [];
        $this->cicilan = [];

        foreach ($this->tahun as $th) {
            $this->{'kurang_setor_'.$th} = 0;
        }

        for ($i = 1; $i <= 3; $i++) {
            $this->{'tgl_cicilan_'.$i} = null;
            $this->{'jml_cicilan_'.$i} = null;
        }
    }
}
