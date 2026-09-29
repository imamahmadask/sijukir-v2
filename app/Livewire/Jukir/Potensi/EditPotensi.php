<?php

namespace App\Livewire\Jukir\Potensi;

use App\Models\Jukir;
use App\Models\SummaryJukirMonth;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;

class EditPotensi extends Component
{
    public $jukirId;

    public $potensi_harian;

    public $potensi_bulanan;

    public $jml_hari_kerja;

    public $hari_kerja_bulan;

    public $hari_libur;

    public $uji_petik;

    public $potensi_bulanan_upl;

    public $tgl_pkh_upl;

    public $opsi;

    public $periode_awal;

    public $periode_akhir;

    public $periode_now;

    public $potensi_periode;

    public $ket_opsi;

    public $dayList = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu',
    ];

    protected $rules = [
        'potensi_harian' => 'required|numeric|min:0',
        'potensi_bulanan' => 'required',
        'jml_hari_kerja' => 'required|numeric|min:1|max:7',
        'hari_kerja_bulan' => 'required|numeric|min:1|max:31',
        'opsi' => 'required',
        'periode_awal' => 'required_if:opsi,periode',
        'periode_akhir' => 'required_if:opsi,periode',
    ];

    protected $messages = [
        'periode_awal.required_if' => 'Periode Awal harus diisi',
        'periode_akhir.required_if' => 'Periode Akhir harus diisi',
    ];

    public function render()
    {
        return view('livewire.jukir.potensi.edit-potensi');
    }

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    #[On('getPotensi')]
    public function showPotensi($jukir)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->jukirId = $jukir['id'];
        $this->potensi_harian = $jukir['potensi_harian'];
        $this->potensi_bulanan = $jukir['potensi_bulanan'];
        $this->uji_petik = $jukir['uji_petik'];
        $this->potensi_bulanan_upl = $jukir['potensi_bulanan_upl'];
        $this->jml_hari_kerja = $jukir['jml_hari_kerja'];
        $this->hari_libur = json_decode($jukir['hari_libur']);
        $this->hari_kerja_bulan = $jukir['hari_kerja_bulan'];
        $this->tgl_pkh_upl = $jukir['tgl_pkh_upl'];
    }

    public function updatedJmlHariKerja($value)
    {
        if ($value) {
            $this->hari_kerja_bulan = $value * 4;
            $this->potensi_bulanan = $this->potensi_harian * $this->hari_kerja_bulan;
            $this->potensi_bulanan_upl = $this->uji_petik * $this->hari_kerja_bulan;
        }
    }

    public function updatedPotensiHarian($value)
    {
        if ($value) {
            $this->potensi_bulanan = $value * $this->hari_kerja_bulan;
        }
    }

    public function updatedUjiPetik($value)
    {
        if ($value) {
            $this->potensi_bulanan_upl = $value * $this->hari_kerja_bulan;
        }
    }

    public function updatedHariKerjaBulan($value)
    {
        if ($value > 0 && $this->potensi_harian > 0) {
            $this->potensi_bulanan = $value * $this->potensi_harian;
        }
        if ($value > 0 && $this->uji_petik > 0) {
            $this->potensi_bulanan_upl = $value * $this->uji_petik;
        }
    }

    public function mount()
    {
        $this->periode_now = Carbon::now()->format('Y-m');
    }

    public function editPotensi()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->validate();

        $jukir = Jukir::find($this->jukirId);

        $jukir->update([
            'potensi_harian' => $this->potensi_harian,
            'potensi_bulanan' => $this->potensi_bulanan,
            'uji_petik' => $this->uji_petik,
            'potensi_bulanan_upl' => $this->potensi_bulanan_upl,
            'tgl_pkh_upl' => $this->tgl_pkh_upl,
            'jml_hari_kerja' => $this->jml_hari_kerja,
            'hari_libur' => json_encode($this->hari_libur),
            'hari_kerja_bulan' => $this->hari_kerja_bulan,
        ]);

        $potensi = $this->potensi_bulanan;

        if ($jukir->tgl_pkh_upl) {
            $bulan_pkh = Carbon::parse($jukir->tgl_pkh_upl)->format('m');
            $tahun_pkh = Carbon::parse($jukir->tgl_pkh_upl)->format('Y');
        } else {
            $bulan_pkh = null;
            $tahun_pkh = null;
        }

        if ($this->opsi == 'now') {
            $summary = SummaryJukirMonth::where('jukir_id', $this->jukirId)->latest()->first();

            $potensi = ($this->potensi_bulanan_upl > 0 && $jukir->tgl_pkh_upl !== null) ? $this->potensi_bulanan_upl : $this->potensi_bulanan;

            $summary->update([
                'potensi' => $potensi,
                'kurang_setor' => $summary->non_tunai + $summary->kompensasi - $potensi,
            ]);
        } elseif ($this->opsi == 'periode') {
            $periode_awal = $this->periode_awal;
            $periode_akhir = $this->periode_akhir;

            $filteredData = SummaryJukirMonth::whereRaw('DATE_FORMAT(CONCAT(tahun, "-", LPAD(bulan, 2, "0"), "-01"), "%Y-%m") >= ?', [$periode_awal])
                ->whereRaw('DATE_FORMAT(CONCAT(tahun, "-", LPAD(bulan, 2, "0"), "-01"), "%Y-%m") <= ?', [$periode_akhir])
                ->where('jukir_id', $this->jukirId)
                ->get();

            foreach ($filteredData as $data) {
                if ($bulan_pkh >= $data->bulan && $tahun_pkh <= $data->tahun) {
                    $potensi = $this->potensi_bulanan_upl;
                }

                if ($this->periode_akhir < $this->periode_now) {
                    $potensi = $this->potensi_periode;
                }

                $data->potensi = $potensi;
                if ($data->tahun < 2025) {
                    $data->kurang_setor = $data->non_tunai - $potensi;
                } else {
                    $data->kurang_setor = $data->non_tunai + $data->kompensasi - $potensi;
                }
                $data->save(); // Simpan perubahan pada baris ini
            }
        } elseif ($this->opsi == 'all') {
            $summary = SummaryJukirMonth::where('jukir_id', $this->jukirId)->get();

            foreach ($summary as $data) {
                if ($data->bulan == $bulan_pkh && $tahun_pkh <= $data->tahun) {
                    $potensi = $this->potensi_bulanan_upl;
                }

                $data->potensi = $potensi;
                if ($data->tahun < 2025) {
                    $data->kurang_setor = $data->non_tunai - $potensi;
                } else {
                    $data->kurang_setor = $data->non_tunai + $data->kompensasi - $potensi;
                }

                $data->save(); // Simpan perubahan pada baris ini
            }
        }

        $this->dispatch('potensiEdited');

        $this->clearForm();

        $this->dispatch('potensi-edited');
        $this->dispatch('notify', type: 'success', message: 'Potensi Jukir berhasil diperbarui!');
        session()->flash('message', 'Potensi Jukir berhasil diperbarui!');
    }

    public function updatedOpsi($value)
    {
        if ($value == 'now') {
            $this->ket_opsi = 'Perubahan akan dilakukan hanya pada periode ini saja, tidak mempengaruhi periode sebelumnya.';
        } elseif ($value == 'periode') {
            $this->ket_opsi = 'Perubahan akan dilakukan pada periode awal hingga akhir saja, tidak mempengaruhi pada periode di luar dari periode yang dipilih.';
        } elseif ($value == 'all') {
            $this->ket_opsi = 'Perubahan akan dilakukan pada semua periode dari awal hingga periode saat ini.';
        }
    }

    public function clearForm()
    {
        $this->potensi_harian = '';
        $this->potensi_bulanan = '';
        $this->uji_petik = '';
        $this->potensi_bulanan_upl = '';
        $this->jml_hari_kerja = '';
        $this->hari_libur = '';
        $this->hari_kerja_bulan = '';
        $this->opsi = '';
        $this->periode_awal = '';
        $this->periode_akhir = '';
        $this->potensi_periode = '';
    }
}
