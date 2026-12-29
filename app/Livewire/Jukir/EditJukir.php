<?php

namespace App\Livewire\Jukir;

use App\Http\Controllers\PrivateDocumentController;
use App\Jobs\UpdateSummaryArea;
use App\Jobs\UpdateSummaryJukir;
use App\Jobs\UpdateSummaryJukirTitikTahun;
use App\Jobs\UpdateSummaryKategori;
use App\Jobs\UpdateSummaryKorlap;
use App\Jobs\UpdateSummaryKorlap2;
use App\Jobs\UpdateSummaryKorlapWeekly;
use App\Models\HistoriJukir;
use App\Models\HistoriMerchant;
use App\Models\Jukir;
use App\Models\KurangSetor;
use App\Models\Lokasi;
use App\Models\Merchant;
use App\Models\SummaryArea;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use App\Services\PotensiService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditJukir extends Component
{
    use WithFileUploads;

    public $areas = null;

    public ?string $kode_jukir = null;

    public ?string $nik_jukir = null;

    public ?string $nama_jukir = null;

    public ?string $tempat_lahir = null;

    public ?string $tgl_lahir = null;

    public ?string $alamat = null;

    public ?string $kel_alamat = null;

    public ?string $kec_alamat = null;

    public ?string $kab_kota_alamat = null;

    public ?string $telepon = null;

    public ?string $agama = null;

    public ?string $jenis_jukir = null;

    public $foto;

    public ?int $lokasi_id = null;

    public ?string $status = null;

    public ?int $merchant_id = null;

    public ?string $jenis_kelamin = null;

    public ?string $no_perjanjian = null;

    public ?string $tgl_perjanjian = null;

    public ?string $tgl_akhir_perjanjian = null;

    public ?string $tgl_terbit_qr = null;

    public ?string $ket_jukir = 'Active';

    public $document;

    public ?string $waktu_kerja = null;

    public $jukir;

    public ?int $jukirId = null;

    public ?int $lokasi_id_lama = null;

    public ?int $area_id = null;

    public ?string $foto_asli = null;

    public ?string $tgl_nonactive = null;

    public ?string $old_tgl_nonactive = null;

    public ?string $old_bulan_mulai_nonactive = null;

    public $year;

    public $bulan;

    public bool $migrasi_qr = false;

    public $merchants_baru;

    public ?int $merchant_baru = null;

    public ?string $tgl_migrasi_qr = null;

    public ?int $merchant_lama = null;

    public bool $is_migration = false;

    public ?int $old_merchant_id = null;

    public bool $to_active = false;

    public ?string $old_ket_jukir = null;

    public ?string $last_trx_date = null;

    public int $zero_months_count = 0;

    public ?string $zero_months_range_label = null;

    public ?string $suggested_bulan_nonactive = null;

    public ?string $bulan_mulai_nonactive = null;

    public bool $hapus_kurang_setor_bulan_kosong = true;

    #[Computed]
    public function lokasis(): Collection
    {
        return Lokasi::select('id', 'titik_parkir', 'lokasi_parkir')
            ->orderBy('titik_parkir', 'asc')
            ->get();
    }

    #[Computed]
    public function merchants(): Collection
    {
        return Merchant::select('id', 'merchant_name')
            ->orderBy('merchant_name', 'asc')
            ->get();
    }

    public function mount(?int $jukirId = null): void
    {
        if ($jukirId) {
            $jukir = Jukir::find($jukirId);
            if ($jukir) {
                $this->showJukir($jukir);
            }
        }
    }

    public function render(): View
    {
        return view('livewire.jukir.edit-jukir');
    }

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected function rules()
    {
        return [
            'lokasi_id' => 'required',
            'kode_jukir' => 'required|min:7',
            'nik_jukir' => 'required|min:16|numeric',
            'nama_jukir' => 'required',
            'tempat_lahir' => 'required',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
            'kel_alamat' => 'required',
            'kec_alamat' => 'required',
            'kab_kota_alamat' => 'required',
            'telepon' => 'required|numeric',
            'agama' => 'required',
            'jenis_jukir' => 'required',
            'jenis_kelamin' => 'required',
            'no_perjanjian' => 'required',
            'ket_jukir' => 'required',
            'tgl_perjanjian' => 'required|date',
            'status' => 'required',
            'waktu_kerja' => 'required',
            'tgl_nonactive' => 'required_if:ket_jukir,Non Active',
        ];

    }

    // pesan error khusus
    protected $messages = [
        'lokasi_id.required' => 'Lokasi Parkir wajib dipilih',
        'merchant_id.unique' => 'Merchant sudah dipakai oleh jukir lain',
    ];

    #[On('getJukir')]
    public function showJukir($jukir)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        if ($jukir['merchant_id'] <= 1000) {
            $this->merchant_id = 0;
        } else {
            $this->merchant_id = $jukir['merchant_id'];
        }

        $this->lokasi_id = $jukir['lokasi_id'];
        $this->kode_jukir = $jukir['kode_jukir'];
        $this->nik_jukir = $jukir['nik_jukir'];
        $this->nama_jukir = $jukir['nama_jukir'];
        $this->tempat_lahir = $jukir['tempat_lahir'];
        $this->tgl_lahir = $jukir['tgl_lahir'];
        $this->alamat = $jukir['alamat'];
        $this->kel_alamat = $jukir['kel_alamat'];
        $this->kec_alamat = $jukir['kec_alamat'];
        $this->kab_kota_alamat = $jukir['kab_kota_alamat'];
        $this->telepon = $jukir['telepon'];
        $this->agama = $jukir['agama'];
        $this->jenis_jukir = $jukir['jenis_jukir'];
        $this->status = $jukir['status'];
        $this->jenis_kelamin = $jukir['jenis_kelamin'];
        $this->no_perjanjian = $jukir['no_perjanjian'];
        $this->tgl_perjanjian = $jukir['tgl_perjanjian'];
        $this->foto_asli = $jukir['foto'];
        $this->document = $jukir['document'];
        $this->jukirId = $jukir['id'];
        $this->lokasi_id_lama = $jukir['lokasi_id'];
        $this->tgl_terbit_qr = $jukir['tgl_terbit_qr'];
        $this->waktu_kerja = $jukir['waktu_kerja'];
        $this->ket_jukir = $jukir['ket_jukir'];
        $this->old_ket_jukir = $jukir['ket_jukir'];
        $this->tgl_nonactive = $jukir['tgl_nonactive'];
        $this->old_tgl_nonactive = $jukir['tgl_nonactive'];
        $this->old_bulan_mulai_nonactive = ! empty($jukir['tgl_nonactive'])
            ? Carbon::parse($jukir['tgl_nonactive'])->format('Y-m')
            : null;

        $this->is_migration = (bool) ($jukir['is_migration'] ?? false);
        $this->migrasi_qr = (bool) ($jukir['is_migration'] ?? false);
        if ($this->migrasi_qr == true) {
            $histori = HistoriMerchant::where('jukir_id', $this->jukirId)->first();

            $this->merchant_baru = $histori?->new_merchant_id;
            $this->merchant_lama = $histori?->old_merchant_id;
            $this->tgl_migrasi_qr = $histori?->tanggal_perubahan;
            // dd($this->merchant_lama);
        }

        $this->detectNonActiveInfo($jukir);
        if ($this->ket_jukir == 'Non Active') {
            if (! empty($this->tgl_nonactive)) {
                $existingYm = Carbon::parse($this->tgl_nonactive)->format('Y-m');
                $this->bulan_mulai_nonactive = ($this->zero_months_count > 0 && $this->suggested_bulan_nonactive < $existingYm)
                    ? $this->suggested_bulan_nonactive
                    : $existingYm;
            } else {
                $this->bulan_mulai_nonactive = $this->suggested_bulan_nonactive ?: Carbon::now()->format('Y-m');
                $this->syncTglNonactiveFromBulan($this->bulan_mulai_nonactive);
            }
            $this->hapus_kurang_setor_bulan_kosong = ($this->zero_months_count > 0 && $this->bulan_mulai_nonactive <= $this->suggested_bulan_nonactive);
        } else {
            $this->bulan_mulai_nonactive = $this->suggested_bulan_nonactive ?: Carbon::now()->format('Y-m');
            $this->hapus_kurang_setor_bulan_kosong = true;
        }
        // $this->areas = Area::select('*')->where('Kecamatan', $this->selectedKecamatan)->get();
    }

    public function updatedFoto()
    {
        $this->validate([
            'foto' => 'image|mimes:jpg,jpeg,png|max:2000', // 2MB Max
        ]);
    }

    public function updatedDocument()
    {
        $this->validate([
            'document' => 'mimes:pdf|max:5000', // 2MB Max
        ]);
    }

    public function editJukir()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        if ($this->ket_jukir == 'Non Active') {
            $effectiveYm = $this->bulan_mulai_nonactive ?: Carbon::now()->format('Y-m');
            if (empty($this->tgl_nonactive) || Carbon::parse($this->tgl_nonactive)->format('Y-m') > $effectiveYm) {
                $this->syncTglNonactiveFromBulan($effectiveYm);
            }
        } else {
            $this->tgl_nonactive = null;
        }

        $this->validate();

        $this->year = Carbon::parse($this->tgl_perjanjian)->format('Y');
        $this->bulan = Carbon::parse($this->tgl_perjanjian)->format('m');

        // setting tanggal akhir 6 bulan dari tgl perjanjian
        $this->tgl_akhir_perjanjian = Carbon::create($this->tgl_perjanjian)->addMonths(6);

        // update is_jukir di lokasi lama
        $this->changeIsJukirLokasiLama($this->lokasi_id_lama);

        if ($this->jukirId) {
            $jukir = Jukir::find($this->jukirId);

            // setting nama file foto jukir
            if ($this->foto == $jukir->foto || $this->foto == null) {
                $file_foto = $jukir->foto;
            } else {
                PrivateDocumentController::deleteStoredFile($jukir->foto);
                $file_foto = $this->foto->store('foto_jukir', 'public');
            }

            // setting nama file document jukir
            if ($this->document == $jukir->document || $this->document == null) {
                $file_document = $jukir->document;
            } else {
                PrivateDocumentController::deleteStoredFile($jukir->document);
                $file_document = $this->document->store('document_jukir', 'local');
            }

            if ($this->status == 'Non-Tunai' && $this->merchant_id < 1000) {
                $this->status = $jukir->status;
                $this->merchant_id = $jukir->merchant_id;
                $this->tgl_terbit_qr = $jukir->tgl_terbit_qr;
            } elseif ($this->status == 'Non-Tunai' && $this->tgl_terbit_qr == null) {
                $this->status = $jukir->status;
                $this->merchant_id = $jukir->merchant_id;
                $this->tgl_terbit_qr = $jukir->tgl_terbit_qr;
            }

            if ($this->lokasi_id != $this->lokasi_id_lama) {
                $this->area_id = Lokasi::find($this->lokasi_id)?->area_id;
                // update summary Area
                $this->updateCountJukirsByArea();
            } else {
                $this->area_id = $jukir->area_id;
            }

            // update summary Jukir
            if ($jukir->tgl_perjanjian != $this->tgl_perjanjian) {
                $this->updateTahunJukir($this->jukirId);
            }

            // //update potensi month
            // if($jukir->potensi_harian != $this->potensi_harian || $jukir->uji_petik != $this->uji_petik){
            //     $this->updatePotensiJukirMonth($this->jukirId);
            // }

            if ($this->migrasi_qr == true) {
                $this->old_merchant_id = $this->merchant_lama;
                $this->merchant_id = $this->merchant_baru;
                $this->is_migration = $this->migrasi_qr;
                $this->updateHistoriMerchant();
            } else {
                $this->old_merchant_id = null;
                HistoriMerchant::where('jukir_id', $this->jukirId)->delete();
            }

            $this->tgl_nonactive = ($this->ket_jukir == 'Active') ? null : $this->tgl_nonactive;

            $jukir->update([
                'lokasi_id' => $this->lokasi_id,
                'kode_jukir' => $this->kode_jukir,
                'nik_jukir' => $this->nik_jukir,
                'nama_jukir' => $this->nama_jukir,
                'tempat_lahir' => $this->tempat_lahir,
                'tgl_lahir' => $this->tgl_lahir,
                'alamat' => $this->alamat,
                'kel_alamat' => $this->kel_alamat,
                'kec_alamat' => $this->kec_alamat,
                'kab_kota_alamat' => $this->kab_kota_alamat,
                'telepon' => $this->telepon,
                'agama' => $this->agama,
                'jenis_jukir' => $this->jenis_jukir,
                'jenis_kelamin' => $this->jenis_kelamin,
                'no_perjanjian' => $this->no_perjanjian,
                'tgl_perjanjian' => $this->tgl_perjanjian,
                'tgl_akhir_perjanjian' => $this->tgl_akhir_perjanjian,
                'merchant_id' => $this->merchant_id,
                'status' => $this->status,
                'foto' => $file_foto,
                'document' => $file_document,
                'tgl_terbit_qr' => $this->tgl_terbit_qr,
                'waktu_kerja' => $this->waktu_kerja,
                'ket_jukir' => $this->ket_jukir,
                'area_id' => $this->area_id,
                'tgl_nonactive' => $this->tgl_nonactive,
                'old_merchant_id' => $this->old_merchant_id,
                'is_migration' => $this->migrasi_qr,
            ]);

            // update is_Jukir di lokasi baru menjadi 1 di tabel lokasi
            $this->changeIsJukirLokasiBaru($this->lokasi_id);

            // update status lokasi di
            $this->updateStatusLokasi($this->lokasi_id);

            // Update Jumlah Jukir di Summary Area
            if ($this->ket_jukir != $this->old_ket_jukir) {
                $this->updateJukirsByArea($jukir->id);
            }

            $statusChanged = ($this->ket_jukir != $this->old_ket_jukir);
            $newNonActiveYm = ($this->ket_jukir == 'Non Active')
                ? ($this->bulan_mulai_nonactive ?: (! empty($this->tgl_nonactive) ? Carbon::parse($this->tgl_nonactive)->format('Y-m') : null))
                : null;
            $nonActivePeriodChanged = ($this->ket_jukir == 'Non Active')
                && ($this->old_bulan_mulai_nonactive !== $newNonActiveYm || $this->old_tgl_nonactive != $this->tgl_nonactive);

            if ($statusChanged || $nonActivePeriodChanged) {
                $this->syncSummaryAfterStatusChange($jukir);
            }

            $this->dispatch('jukirEdited');

            $this->clearForm();

            $this->dispatch('jukir-edited');
            $this->dispatch('notify', type: 'success', message: 'Data Jukir berhasil diperbarui!');
            session()->flash('message', 'Data Jukir berhasil diperbarui!');
        }
    }

    public function updateHistoriMerchant()
    {
        HistoriMerchant::updateOrCreate(
            [
                'jukir_id' => $this->jukirId,
            ],
            [
                'old_merchant_id' => $this->merchant_lama,
                'new_merchant_id' => $this->merchant_id,
                'tanggal_perubahan' => Carbon::parse($this->tgl_migrasi_qr)->format('Y-m-d H:i:s'),
            ]
        );
    }

    public function updatedMigrasiQr($value)
    {
        if ($value) {
            if ($this->is_migration) {
                $histori = HistoriMerchant::where('jukir_id', $this->jukirId)->first();
                $this->merchant_baru = $histori->new_merchant_id;
                $this->merchant_lama = $histori->old_merchant_id;
                $this->tgl_migrasi_qr = $histori->tanggal_perubahan;
            } else {
                $this->merchant_lama = $this->merchant_id;
                $this->merchant_baru = '';
                $this->tgl_migrasi_qr = '';
            }
        } else {
            $this->merchant_lama = '';
            $this->merchant_baru = '';
            $this->tgl_migrasi_qr = '';

        }
    }

    public function updateJukirsByArea($id)
    {
        $jukir = Jukir::find($id);

        if ($jukir && $jukir->lokasi && $jukir->lokasi->area) {
            $area_id = $jukir->lokasi->area->id;

            $summaryArea = SummaryArea::where('area_id', $area_id)
                ->where('tahun', date('Y'));

            if ($this->to_active) {
                $summaryArea->increment('jukirs');
            } else {
                $summaryArea->decrement('jukirs');
            }
        }
    }

    public function updatedKetJukir($value)
    {
        if ($value == 'Active') {
            $this->to_active = true;
            $this->tgl_nonactive = null;
        } elseif ($value == 'Non Active') {
            $this->to_active = false;
            $this->detectNonActiveInfo();
            $this->hapus_kurang_setor_bulan_kosong = true;
            $this->bulan_mulai_nonactive = $this->suggested_bulan_nonactive ?: Carbon::now()->format('Y-m');
            $this->syncTglNonactiveFromBulan($this->bulan_mulai_nonactive);
        }
    }

    public function updatedHapusKurangSetorBulanKosong($value): void
    {
        if ($value) {
            $this->bulan_mulai_nonactive = $this->suggested_bulan_nonactive ?: Carbon::now()->format('Y-m');
        } else {
            $this->bulan_mulai_nonactive = Carbon::now()->format('Y-m');
        }
        $this->syncTglNonactiveFromBulan($this->bulan_mulai_nonactive);
    }

    public function updatedBulanMulaiNonactive($value): void
    {
        if (! empty($value)) {
            $this->hapus_kurang_setor_bulan_kosong = (bool) ($this->suggested_bulan_nonactive && $value <= $this->suggested_bulan_nonactive);
            $this->syncTglNonactiveFromBulan($value);
        }
    }

    protected function syncTglNonactiveFromBulan(?string $ym): void
    {
        if (empty($ym)) {
            $ym = Carbon::now()->format('Y-m');
        }
        $currentYm = Carbon::now()->format('Y-m');
        if ($ym < $currentYm) {
            if (! empty($this->last_trx_date) && Carbon::parse($this->last_trx_date)->format('Y-m') === $ym) {
                $this->tgl_nonactive = Carbon::parse($this->last_trx_date)->format('Y-m-d');
            } else {
                $this->tgl_nonactive = $ym.'-01';
            }
        } else {
            if (empty($this->tgl_nonactive) || Carbon::parse($this->tgl_nonactive)->format('Y-m') !== $ym) {
                $this->tgl_nonactive = Carbon::now()->format('Y-m-d');
            }
        }
    }

    protected function detectNonActiveInfo($jukirData = null): void
    {
        $this->last_trx_date = null;
        $this->zero_months_count = 0;
        $this->zero_months_range_label = null;
        $this->suggested_bulan_nonactive = Carbon::now()->format('Y-m');

        if (! $this->jukirId) {
            return;
        }

        $merchantIds = array_unique(array_filter([
            $this->merchant_id,
            $this->old_merchant_id,
            $jukirData['merchant_id'] ?? null,
            $jukirData['old_merchant_id'] ?? null,
        ], fn ($id) => ! empty($id) && (int) $id > 1000));

        $lastNonTunai = null;
        if (! empty($merchantIds)) {
            $lastNonTunai = TransNonTunai::whereIn('merchant_id', $merchantIds)
                ->where('status', 'SUCCEED')
                ->max('tgl_transaksi');
        }

        $lastTunai = TransaksiTunai::where('jukir_id', $this->jukirId)->max('tgl_transaksi');

        if ($lastNonTunai && $lastTunai) {
            $this->last_trx_date = ($lastNonTunai >= $lastTunai) ? $lastNonTunai : $lastTunai;
        } else {
            $this->last_trx_date = $lastNonTunai ?: $lastTunai;
        }

        // Deteksi bulan tanpa setoran (Rp 0) berturut-turut dari bulan terbaru ke belakang
        $summaries = SummaryJukirMonth::where('jukir_id', $this->jukirId)
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        $zeroMonths = [];
        foreach ($summaries as $row) {
            if (($row->non_tunai + $row->tunai) <= 0) {
                $zeroMonths[] = sprintf('%04d-%02d', $row->tahun, $row->bulan);
            } else {
                break;
            }
        }

        if (! empty($zeroMonths)) {
            $earliestZeroYm = end($zeroMonths);
            $latestZeroYm = reset($zeroMonths);
            $this->zero_months_count = count($zeroMonths);
            $this->suggested_bulan_nonactive = $earliestZeroYm;

            $startFormatted = Carbon::createFromFormat('Y-m', $earliestZeroYm)->translatedFormat('F Y');
            $endFormatted = Carbon::createFromFormat('Y-m', $latestZeroYm)->translatedFormat('F Y');
            $this->zero_months_range_label = ($earliestZeroYm === $latestZeroYm)
                ? $startFormatted
                : "{$startFormatted} s/d {$endFormatted}";
        }
    }

    protected function syncSummaryAfterStatusChange(Jukir $jukir): void
    {
        $nowYm = Carbon::now()->format('Y-m');
        $nowYear = (int) date('Y');
        $nowMonth = (int) date('m');

        if ($this->ket_jukir == 'Non Active') {
            $effectiveYm = $this->bulan_mulai_nonactive
                ?: ($this->tgl_nonactive ? Carbon::parse($this->tgl_nonactive)->format('Y-m') : $nowYm);

            [$startYear, $startMonth] = array_map('intval', explode('-', $effectiveYm));

            // 1. Update seluruh baris summary_jukir_month sejak bulan efektif non-aktif
            SummaryJukirMonth::where('jukir_id', $jukir->id)
                ->where(function ($q) use ($startYear, $startMonth) {
                    $q->where('tahun', '>', $startYear)
                        ->orWhere(function ($sq) use ($startYear, $startMonth) {
                            $sq->where('tahun', $startYear)
                                ->where('bulan', '>=', $startMonth);
                        });
                })
                ->update([
                    'potensi' => 0,
                    'kurang_setor' => 0,
                    'ket_jukir' => 'Non Active',
                ]);

            // 2. Rekalkulasi SummaryJukir tahunan untuk setiap tahun yang terdampak
            for ($y = $startYear; $y <= $nowYear; $y++) {
                $this->recalculateSummaryJukirYear($jukir->id, $y);
                UpdateSummaryJukirTitikTahun::dispatch($y);
            }

            // 3. Rekalkulasi SummaryKorlap, SummaryKorlap2, Weekly, Area, dan Kategori untuk periode terdampak
            $cursor = Carbon::createFromDate($startYear, $startMonth, 1)->startOfMonth();
            $endCursor = Carbon::createFromDate($nowYear, $nowMonth, 1)->startOfMonth();

            while ($cursor->lte($endCursor)) {
                $m = (int) $cursor->format('n');
                $y = (int) $cursor->format('Y');

                (new UpdateSummaryKorlap($m, $y))->handle();
                (new UpdateSummaryKorlap2($m, $y))->handle();
                UpdateSummaryKorlapWeekly::dispatch($m, $y);
                UpdateSummaryArea::dispatch($y, $m);
                UpdateSummaryKategori::dispatch($m, $y);

                $cursor->addMonth();
            }
        } elseif ($this->ket_jukir == 'Active' && $this->old_ket_jukir == 'Non Active') {
            $potensi = PotensiService::resolveMonthlyPotensi($jukir, $nowYear, $nowMonth);

            $currentSummary = SummaryJukirMonth::where('jukir_id', $jukir->id)
                ->where('bulan', $nowMonth)
                ->where('tahun', $nowYear)
                ->first();

            if ($currentSummary) {
                $currentSummary->update([
                    'potensi' => $potensi,
                    'kurang_setor' => ($currentSummary->non_tunai + $currentSummary->kompensasi) - $potensi,
                    'ket_jukir' => 'Active',
                ]);
            }

            (new UpdateSummaryJukir($jukir->id, $nowMonth, $nowYear))->handle();
            $this->recalculateSummaryJukirYear($jukir->id, $nowYear);

            (new UpdateSummaryKorlap($nowMonth, $nowYear))->handle();
            (new UpdateSummaryKorlap2($nowMonth, $nowYear))->handle();
            UpdateSummaryKorlapWeekly::dispatch($nowMonth, $nowYear);
            UpdateSummaryArea::dispatch($nowYear, $nowMonth);
            UpdateSummaryKategori::dispatch($nowMonth, $nowYear);
            UpdateSummaryJukirTitikTahun::dispatch($nowYear);
        }
    }

    protected function recalculateSummaryJukirYear($jukirId, $tahun): void
    {
        $summaryAll = SummaryJukirMonth::selectRaw('
                SUM(tunai) as tunai,
                SUM(non_tunai) as non_tunai,
                SUM(jml_trx) as jml_trx,
                SUM(potensi) as potensi,
                SUM(kurang_setor) as kurang_setor
            ')
            ->where('jukir_id', $jukirId)
            ->where('tahun', $tahun)
            ->first();

        if (! $summaryAll) {
            return;
        }

        $potensiYear = (int) ($summaryAll->potensi ?? 0);
        $nonTunaiYear = (int) ($summaryAll->non_tunai ?? 0);
        $tunaiYear = (int) ($summaryAll->tunai ?? 0);
        $jmlTrxYear = (int) ($summaryAll->jml_trx ?? 0);

        $bayarKurangSetor = (int) KurangSetor::where('jukir_id', $jukirId)->where('tahun', $tahun)->sum('jumlah');
        $setoranHarian = $nonTunaiYear - $bayarKurangSetor;
        $kompensasiTotal = (int) HistoriJukir::where('jukir_id', $jukirId)->where('tahun_libur', $tahun)->sum('kompensasi');

        $kurangSetorYear = (int) ($summaryAll->kurang_setor ?? 0);
        if ($kurangSetorYear > 0) {
            $kurangSetorYear = 0;
        }

        $persentaseSetoran = ($potensiYear > 0) ? ($nonTunaiYear / $potensiYear) * 100 : 0;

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
                'persentase' => round($persentaseSetoran, 2),
            ]
        );
    }

    // clear form
    public function clearForm(): void
    {
        $this->jukirId = null;
        $this->kode_jukir = null;
        $this->nik_jukir = null;
        $this->nama_jukir = null;
        $this->tempat_lahir = null;
        $this->tgl_lahir = null;
        $this->alamat = null;
        $this->kel_alamat = null;
        $this->kec_alamat = null;
        $this->kab_kota_alamat = null;
        $this->telepon = null;
        $this->agama = null;
        $this->jenis_jukir = null;
        $this->lokasi_id = null;
        $this->merchant_id = null;
        $this->jenis_kelamin = null;
        $this->no_perjanjian = null;
        $this->tgl_perjanjian = null;
        $this->foto = null;
        $this->document = null;
        $this->waktu_kerja = null;
        $this->ket_jukir = 'Active';
        $this->areas = null;
        $this->tgl_nonactive = null;
        $this->old_tgl_nonactive = null;
        $this->old_bulan_mulai_nonactive = null;
        $this->old_ket_jukir = null;
        $this->to_active = false;
        $this->merchant_baru = null;
        $this->merchant_lama = null;
        $this->tgl_migrasi_qr = null;
        $this->migrasi_qr = false;
        $this->is_migration = false;
        $this->area_id = null;
        $this->lokasi_id_lama = null;
        $this->old_merchant_id = null;
        $this->foto_asli = null;
        $this->last_trx_date = null;
        $this->zero_months_count = 0;
        $this->zero_months_range_label = null;
        $this->suggested_bulan_nonactive = null;
        $this->bulan_mulai_nonactive = null;
        $this->hapus_kurang_setor_bulan_kosong = true;
    }

    public function changeIsJukirLokasiLama($id)
    {
        $lokasi_lama = Lokasi::find($id);

        if ($lokasi_lama->jukir()->count() == 1 && $lokasi_lama->is_jukir == 1) {
            $lokasi_lama->update([
                'is_jukir' => 0,
            ]);
        }
    }

    public function changeIsJukirLokasiBaru($id)
    {
        $lokasi = Lokasi::find($id);
        if ($lokasi->is_jukir == 0) {
            $lokasi->update([
                'is_jukir' => 1,
            ]);
        }
    }

    public function updateStatusLokasi($id)
    {
        $lokasi = Lokasi::find($id);
        if ($lokasi) {
            if ($this->status == 'Non-Tunai' && $lokasi->status == 'Tunai') {
                $lokasi->update([
                    'status' => $this->status,
                ]);
            }
        }
    }

    public function updateCountJukirsByArea(): void
    {
        $currentYear = (int) date('Y');

        $lokasi = Lokasi::selectRaw('COUNT(jukirs.id) as jukir, lokasis.area_id')
            ->join('jukirs', 'lokasis.id', 'jukirs.lokasi_id')
            ->where(DB::raw('date_format(jukirs.tgl_perjanjian, "%Y")'), '<=', $currentYear)
            ->where('jukirs.ket_jukir', '!=', 'Non Active')
            ->groupBy('lokasis.area_id')
            ->get();

        foreach ($lokasi as $data) {
            SummaryArea::where('area_id', $data->area_id)->where('tahun', $currentYear)
                ->update([
                    'jukirs' => $data->jukir,
                ]);
        }
    }

    public function updateTahunJukir($id): void
    {
        // Pastikan baris summary_jukir tahun berjalan tersedia tanpa menimpa baris tahun-tahun sebelumnya
        SummaryJukir::firstOrCreate(
            [
                'jukir_id' => $id,
                'tahun' => (int) date('Y'),
            ],
            [
                'tunai' => 0,
                'non_tunai' => 0,
                'jml_transaksi' => 0,
                'total' => 0,
            ]
        );
    }

    public function updatePotensiJukirMonth($id): void
    {
        $nowMonth = (int) Carbon::now()->format('n');
        $nowYear = (int) Carbon::now()->format('Y');

        $jukir = Jukir::find($id);
        $potensiSource = $jukir ?: (object) [
            'potensi_bulanan' => 0,
            'potensi_bulanan_upl' => 0,
            'tgl_pkh_upl' => null,
            'potensi_harian' => 0,
            'uji_petik' => 0,
            'hari_kerja_bulan' => 0,
            'hari_libur' => null,
        ];

        $existing = SummaryJukirMonth::where('jukir_id', $id)
            ->where('bulan', $nowMonth)
            ->where('tahun', $nowYear)
            ->first();

        $potensi = PotensiService::resolveMonthlyPotensi(
            $potensiSource,
            $nowYear,
            $nowMonth,
            $existing ? (int) $existing->potensi : null
        );

        SummaryJukirMonth::where('jukir_id', $id)->where('bulan', $nowMonth)
            ->where('tahun', $nowYear)->update([
                'potensi' => $potensi,
            ]);
    }
}
