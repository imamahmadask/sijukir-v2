<?php

namespace App\Livewire\Jukir\Potensi;

use App\Jobs\UpdateSummaryArea;
use App\Jobs\UpdateSummaryKorlap;
use App\Jobs\UpdateSummaryKorlap2;
use App\Models\HistoriJukir;
use App\Models\Jukir;
use App\Models\KurangSetor;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use App\Services\PotensiService;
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

    /** @var string[] */
    public array $dayList = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu',
    ];

    /** @var array<string, string> */
    protected $rules = [
        'potensi_harian' => 'required|numeric|min:0',
        'potensi_bulanan' => 'required',
        'jml_hari_kerja' => 'required|numeric|min:1|max:7',
        'hari_kerja_bulan' => 'required|numeric|min:1|max:31',
        'opsi' => 'required',
        'periode_awal' => 'required_if:opsi,periode',
        'periode_akhir' => 'required_if:opsi,periode',
        'uji_petik' => 'nullable|integer|min:0',
        'potensi_bulanan_upl' => 'nullable|integer|min:0',
        'tgl_pkh_upl' => 'nullable|date',
    ];

    /** @var array<string, string> */
    protected $messages = [
        'periode_awal.required_if' => 'Periode Awal harus diisi',
        'periode_akhir.required_if' => 'Periode Akhir harus diisi',
    ];

    public function render()
    {
        return view('livewire.jukir.potensi.edit-potensi');
    }

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    #[On('getPotensi')]
    public function showPotensi($jukir): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $id = is_array($jukir) ? ($jukir['id'] ?? null) : (is_object($jukir) ? $jukir->id : $jukir);
        $model = $id ? Jukir::find($id) : null;
        if (! $model) {
            return;
        }

        $this->resetErrorBag();

        $this->jukirId = $model->id;
        $this->potensi_harian = $model->potensi_harian;
        $this->potensi_bulanan = $model->potensi_bulanan;
        $this->uji_petik = $model->uji_petik;
        $this->potensi_bulanan_upl = $model->potensi_bulanan_upl;
        $this->jml_hari_kerja = $model->jml_hari_kerja;
        $this->hari_libur = is_array($model->hari_libur) ? $model->hari_libur : json_decode((string) $model->hari_libur, true);
        $this->hari_kerja_bulan = $model->hari_kerja_bulan;
        $this->tgl_pkh_upl = $model->tgl_pkh_upl;
    }

    public function updatedJmlHariKerja($value): void
    {
        if (is_numeric($value) && $value > 0) {
            $this->hari_kerja_bulan = (int) $value * 4;
            $this->potensi_bulanan = (int) ($this->potensi_harian ?: 0) * $this->hari_kerja_bulan;
            $this->potensi_bulanan_upl = (int) ($this->uji_petik ?: 0) * $this->hari_kerja_bulan;
        }
    }

    public function updatedPotensiHarian($value): void
    {
        if (is_numeric($value) && is_numeric($this->hari_kerja_bulan)) {
            $this->potensi_bulanan = (int) $value * (int) $this->hari_kerja_bulan;
        }
    }

    public function updatedUjiPetik($value): void
    {
        if ($value === '' || $value === null) {
            $this->uji_petik = 0;
            $this->potensi_bulanan_upl = 0;

            return;
        }
        if (is_numeric($value) && is_numeric($this->hari_kerja_bulan)) {
            $this->potensi_bulanan_upl = (int) $value * (int) $this->hari_kerja_bulan;
        }
    }

    public function updatedHariKerjaBulan($value): void
    {
        if (is_numeric($value) && $value > 0 && is_numeric($this->potensi_harian) && $this->potensi_harian > 0) {
            $this->potensi_bulanan = (int) $value * (int) $this->potensi_harian;
        }
        if (is_numeric($value) && $value > 0 && is_numeric($this->uji_petik) && $this->uji_petik > 0) {
            $this->potensi_bulanan_upl = (int) $value * (int) $this->uji_petik;
        }
    }

    public function mount($jukirId = null): void
    {
        $this->periode_now = Carbon::now()->format('Y-m');
        if ($jukirId) {
            $this->showPotensi($jukirId);
        }
    }

    public function editPotensi(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->validate();

        $jukir = Jukir::find($this->jukirId);

        if (! $jukir) {
            return;
        }

        $ujiPetik = ($this->uji_petik === '' || $this->uji_petik === null) ? 0 : (int) $this->uji_petik;
        $potensiBulananUpl = ($this->potensi_bulanan_upl === '' || $this->potensi_bulanan_upl === null) ? 0 : (int) $this->potensi_bulanan_upl;
        $tglPkhUpl = ($this->tgl_pkh_upl === '' || $this->tgl_pkh_upl === null) ? null : $this->tgl_pkh_upl;

        $jukir->update([
            'potensi_harian' => $this->potensi_harian,
            'potensi_bulanan' => $this->potensi_bulanan,
            'uji_petik' => $ujiPetik,
            'potensi_bulanan_upl' => $potensiBulananUpl,
            'tgl_pkh_upl' => $tglPkhUpl,
            'jml_hari_kerja' => $this->jml_hari_kerja,
            'hari_libur' => json_encode($this->hari_libur),
            'hari_kerja_bulan' => $this->hari_kerja_bulan,
        ]);

        $affectedPeriods = [];
        $affectedYears = [];

        $recordAffected = function (int $tahun, int $bulan) use (&$affectedPeriods, &$affectedYears): void {
            $affectedPeriods["{$tahun}-{$bulan}"] = [$tahun, $bulan];
            $affectedYears[$tahun] = $tahun;
        };

        $recalcKurangSetor = function (object $row, int $potensi): int {
            if ($potensi === 0 && (string) ($row->ket_jukir ?? 'Active') === 'Non Active') {
                return 0;
            }
            if ((int) $row->tahun < 2025) {
                return (int) $row->non_tunai - $potensi;
            }

            return (int) $row->non_tunai + (int) ($row->kompensasi ?? 0) - $potensi;
        };

        if ($this->opsi == 'now') {
            $nowYear = (int) Carbon::now()->format('Y');
            $nowMonth = (int) Carbon::now()->format('n');

            // Hanya targetkan periode bulan berjalan, jangan pernah fallback ke bulan historis
            $summary = SummaryJukirMonth::where('jukir_id', $this->jukirId)
                ->where('tahun', $nowYear)
                ->where('bulan', $nowMonth)
                ->first();

            if ($summary && $summary->ket_jukir !== 'Non Active') {
                $potensi = PotensiService::resolveMonthlyPotensi(
                    $jukir,
                    (int) $summary->tahun,
                    (int) $summary->bulan
                );

                $summary->update([
                    'potensi' => $potensi,
                    'kurang_setor' => $recalcKurangSetor($summary, $potensi),
                ]);

                $recordAffected((int) $summary->tahun, (int) $summary->bulan);
            }
        } elseif ($this->opsi == 'periode') {
            $periodeAwal = $this->periode_awal;
            $periodeAkhir = $this->periode_akhir;

            $filteredData = SummaryJukirMonth::whereRaw('DATE_FORMAT(CONCAT(tahun, "-", LPAD(bulan, 2, "0"), "-01"), "%Y-%m") >= ?', [$periodeAwal])
                ->whereRaw('DATE_FORMAT(CONCAT(tahun, "-", LPAD(bulan, 2, "0"), "-01"), "%Y-%m") <= ?', [$periodeAkhir])
                ->where('jukir_id', $this->jukirId)
                ->orderBy('tahun')
                ->orderBy('bulan')
                ->get();

            foreach ($filteredData as $data) {
                if ($data->ket_jukir === 'Non Active' && (int) $data->potensi === 0) {
                    continue;
                }

                if ($this->periode_akhir < $this->periode_now && $this->potensi_periode !== null && $this->potensi_periode !== '') {
                    $potensi = (int) $this->potensi_periode;
                } else {
                    $potensi = PotensiService::resolveMonthlyPotensi(
                        $jukir,
                        (int) $data->tahun,
                        (int) $data->bulan
                    );
                }

                $data->potensi = $potensi;
                $data->kurang_setor = $recalcKurangSetor($data, $potensi);
                $data->save();

                $recordAffected((int) $data->tahun, (int) $data->bulan);
            }
        } elseif ($this->opsi == 'all') {
            $minYm = ((int) $jukir->potensi_bulanan_upl > 0 && ! empty($jukir->tgl_pkh_upl))
                ? Carbon::parse($jukir->tgl_pkh_upl)->format('Y-m')
                : Carbon::now()->format('Y-m');

            $summary = SummaryJukirMonth::where('jukir_id', $this->jukirId)
                ->orderBy('tahun')
                ->orderBy('bulan')
                ->get();

            foreach ($summary as $data) {
                if ($data->ket_jukir === 'Non Active' && (int) $data->potensi === 0) {
                    continue;
                }

                $rowYm = sprintf('%04d-%02d', (int) $data->tahun, (int) $data->bulan);
                if ($rowYm < $minYm) {
                    continue;
                }

                $potensi = PotensiService::resolveMonthlyPotensi(
                    $jukir,
                    (int) $data->tahun,
                    (int) $data->bulan
                );

                if ((int) $data->potensi !== $potensi) {
                    $data->potensi = $potensi;
                    $data->kurang_setor = $recalcKurangSetor($data, $potensi);
                    $data->save();

                    $recordAffected((int) $data->tahun, (int) $data->bulan);
                }
            }
        }

        foreach ($affectedYears as $year) {
            $this->recalculateSummaryJukirYear((int) $jukir->id, (int) $year);
        }

        foreach ($affectedPeriods as [$y, $m]) {
            UpdateSummaryArea::dispatch($y, $m);
            UpdateSummaryKorlap::dispatch($m, $y);
            UpdateSummaryKorlap2::dispatch($m, $y);
        }

        $this->dispatch('potensiEdited');

        $this->clearForm();

        $this->dispatch('potensi-edited');
        $this->dispatch('notify', type: 'success', message: 'Potensi Jukir berhasil diperbarui!');
        session()->flash('message', 'Potensi Jukir berhasil diperbarui!');
    }

    protected function recalculateSummaryJukirYear(int $jukirId, int $tahun): void
    {
        $summaryAll = SummaryJukirMonth::selectRaw('
                COALESCE(SUM(tunai), 0) as tunai,
                COALESCE(SUM(non_tunai), 0) as non_tunai,
                COALESCE(SUM(jml_trx), 0) as jml_trx,
                COALESCE(SUM(potensi), 0) as potensi,
                COALESCE(SUM(kurang_setor), 0) as kurang_setor
            ')
            ->where('jukir_id', $jukirId)
            ->where('tahun', $tahun)
            ->first();

        if (! $summaryAll) {
            return;
        }

        $potensiYear = (int) $summaryAll->potensi;
        $nonTunaiYear = (int) $summaryAll->non_tunai;
        $tunaiYear = (int) $summaryAll->tunai;
        $jmlTrxYear = (int) $summaryAll->jml_trx;

        $bayarKurangSetor = (int) KurangSetor::where('jukir_id', $jukirId)->where('tahun', $tahun)->sum('jumlah');
        $setoranHarian = $nonTunaiYear - $bayarKurangSetor;
        $kompensasiTotal = (int) HistoriJukir::where('jukir_id', $jukirId)->where('tahun_libur', $tahun)->sum('kompensasi');

        $kurangSetorYear = (int) $summaryAll->kurang_setor;
        if ($kurangSetorYear > 0) {
            $kurangSetorYear = 0;
        }

        $persentase = ($potensiYear > 0) ? round(($nonTunaiYear / $potensiYear) * 100, 2) : 0;

        SummaryJukir::updateOrCreate(
            [
                'jukir_id' => $jukirId,
                'tahun' => $tahun,
            ],
            [
                'potensi' => $potensiYear,
                'tunai' => $tunaiYear,
                'non_tunai' => $nonTunaiYear,
                'setoran_harian' => $setoranHarian,
                'bayar_kurang_setor' => $bayarKurangSetor,
                'kompensasi' => $kompensasiTotal,
                'jml_transaksi' => $jmlTrxYear,
                'total' => $tunaiYear + $nonTunaiYear,
                'kurang_setor' => $kurangSetorYear,
                'persentase' => $persentase,
            ]
        );
    }

    public function updatedOpsi($value): void
    {
        if ($value == 'now') {
            $this->ket_opsi = 'Perubahan akan dilakukan hanya pada periode ini saja, tidak mempengaruhi periode sebelumnya.';
        } elseif ($value == 'periode') {
            $this->ket_opsi = 'Perubahan akan dilakukan pada periode awal hingga akhir saja, tidak mempengaruhi pada periode di luar dari periode yang dipilih.';
        } elseif ($value == 'all') {
            $this->ket_opsi = 'Perubahan akan dilakukan pada semua periode dari awal hingga periode saat ini.';
        }
    }

    public function clearForm(): void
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
