<?php

namespace App\Livewire\NonTunai;

use App\Imports\importTransNonTunai;
use App\Jobs\UpdatePotensiJukirPerMonth;
use App\Jobs\UpdateSummaryArea;
use App\Jobs\UpdateSummaryDay;
use App\Jobs\UpdateSummaryKorlap;
use App\Jobs\UpdateSummaryMonth;
use App\Jobs\UpdateTarget;
use App\Models\Jukir;
use App\Models\TransNonTunai;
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

            $this->tahun = TransNonTunai::select('tahun')->where('filename', $filename)->value('tahun');
            $this->bulan = TransNonTunai::select('bulan')->where('filename', $filename)->value('bulan');

            $merchantIds = TransNonTunai::where('filename', $filename)
                ->whereNotNull('merchant_id')
                ->distinct()
                ->pluck('merchant_id')
                ->filter()
                ->toArray();

            $affectedJukirIds = ! empty($merchantIds)
                ? Jukir::where(function ($query) use ($merchantIds) {
                    $query->whereIn('merchant_id', $merchantIds)
                        ->orWhereIn('old_merchant_id', $merchantIds);
                })->pluck('id')->toArray()
                : [];

            $this->reset('file_non_tunai');
            $this->resetValidation();

            // queue update summary
            if ($this->tahun && $this->bulan) {
                UpdateSummaryArea::dispatch($this->tahun, $this->bulan);
                UpdateSummaryMonth::dispatch($this->tahun, $this->bulan);
                UpdateSummaryDay::dispatch($this->tahun, $this->bulan);
                UpdateTarget::dispatch($this->tahun);
                if ($vendor || ! empty($affectedJukirIds)) {
                    UpdatePotensiJukirPerMonth::dispatch($vendor, $this->bulan, $this->tahun, $affectedJukirIds);
                }
                UpdateSummaryKorlap::dispatch($this->bulan, $this->tahun);
            }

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
