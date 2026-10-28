<?php

namespace App\Livewire\NonTunai;

use App\Imports\importTransNonTunai;
use App\Jobs\UpdatePotensiJukirPerMonth;
use App\Jobs\UpdateSummaryArea;
use App\Jobs\UpdateSummaryDay;
use App\Jobs\UpdateSummaryKategori;
use App\Jobs\UpdateSummaryKorlap;
use App\Jobs\UpdateSummaryKorlap2;
use App\Jobs\UpdateSummaryKorlapWeekly;
use App\Jobs\UpdateSummaryMonth;
use App\Jobs\UpdateTarget;
use App\Models\Jukir;
use App\Models\TransNonTunai;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class CreateNonTunai extends Component
{
    use WithFileUploads;

    public $file_non_tunai;

    public $filename;

    public $tahun;

    public $bulan;

    public $show_non_tunai;

    public $total_nontunai;

    public $vendor;

    public $jukir_id;

    public function render()
    {
        $latestFile = TransNonTunai::selectRaw('id, filename, created_at as date')
            ->orderBy('date', 'desc')
            ->first();

        return view('livewire.non-tunai.create-non-tunai', [
            'latestFile' => $latestFile,
        ]);
    }

    protected $rules = [
        'file_non_tunai' => 'required|file|extensions:xls,xlsx,csv,txt|max:20000',
    ];

    // pesan error khusus
    protected $messages = [
        'file_non_tunai.required' => 'File Wajib diisi',
        'file_non_tunai.extensions' => 'File harus dalam format xls, xlsx, csv, atau txt',
    ];

    public function addTransNonTunai()
    {
        Log::info('CreateNonTunai::addTransNonTunai called', [
            'file_non_tunai' => $this->file_non_tunai,
        ]);

        try {
            $this->validate();

            $filename = $this->file_non_tunai->getClientOriginalName();

            Excel::import(new importTransNonTunai($filename), $this->file_non_tunai);

            $vendor = TransNonTunai::select('info')->where('filename', $filename)->value('info');

            // Ambil semua kombinasi periode (tahun & bulan) unik yang ada di file
            $periods = TransNonTunai::where('filename', $filename)
                ->select('tahun', 'bulan')
                ->distinct()
                ->get();

            foreach ($periods as $period) {
                $periodMerchantIds = TransNonTunai::where('filename', $filename)
                    ->where('tahun', $period->tahun)
                    ->where('bulan', $period->bulan)
                    ->whereNotNull('merchant_id')
                    ->distinct()
                    ->pluck('merchant_id')
                    ->filter()
                    ->toArray();

                $periodJukirIds = ! empty($periodMerchantIds)
                    ? Jukir::withWhereHas('merchant', function ($query) {
                        $query->where('vendor', 'BNTBS');
                    })
                        ->where('ket_jukir', '!=', 'Non Active')
                        ->where(function ($query) use ($periodMerchantIds) {
                            $query->whereIn('merchant_id', $periodMerchantIds)
                                ->orWhereIn('old_merchant_id', $periodMerchantIds);
                        })->pluck('id')->toArray()
                    : [];

                // 1. Queue update summary independen (membaca langsung dari data transaksi non-tunai)
                UpdateSummaryArea::dispatch($period->tahun, $period->bulan);
                UpdateSummaryMonth::dispatch($period->tahun, $period->bulan);
                UpdateSummaryDay::dispatch($period->tahun, $period->bulan);

                // 2. Queue berantai (Job Chaining):
                // UpdatePotensiJukirPerMonth WAJIB selesai terlebih dahulu memperbarui data summary_jukir_month di database,
                // barulah job rekapitulasi korlap dan kategori dieksekusi agar tidak membaca data yang usang (stale data).
                $dependentChain = [];

                if (! empty($periodJukirIds)) {
                    $dependentChain[] = new UpdatePotensiJukirPerMonth($vendor, $period->bulan, $period->tahun, $periodJukirIds);
                }

                $dependentChain[] = new UpdateSummaryKorlap($period->bulan, $period->tahun);
                $dependentChain[] = new UpdateSummaryKategori($period->bulan, $period->tahun);
                $dependentChain[] = new UpdateSummaryKorlap2($period->bulan, $period->tahun);
                $dependentChain[] = new UpdateSummaryKorlapWeekly($period->bulan, $period->tahun);

                Bus::chain($dependentChain)->dispatch();
            }

            // Update target tahunan untuk setiap tahun unik yang ada di file
            $years = $periods->pluck('tahun')->unique();
            foreach ($years as $year) {
                UpdateTarget::dispatch($year);
            }

            $this->reset('file_non_tunai');
            $this->resetValidation();

            // Trigger real-time update on parent page without full reload
            $this->dispatch('transaksi-non-tunai-updated');

            // Close modal and show toast notification
            $this->dispatch('close-modal');
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Injeksi Berhasil!',
                'message' => 'Data Transaksi Non-Tunai Berhasil Diinject & Disinkronkan.',
            ]);
        } catch (ValidationException $e) {
            $this->dispatch('import-error');
            throw $e;
        } catch (\Throwable $e) {
            Log::error('CreateNonTunai import error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('import-error');
            $this->dispatch('toast', [
                'type' => 'error',
                'title' => 'Gagal Menginjeksi Data!',
                'message' => 'Terjadi kesalahan saat memproses berkas: '.$e->getMessage(),
            ]);
        }
    }

    public function resetFile(): void
    {
        $this->reset('file_non_tunai');
        $this->resetValidation();
    }

    public function mount() {}
}
