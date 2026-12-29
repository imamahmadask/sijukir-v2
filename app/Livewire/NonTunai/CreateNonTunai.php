<?php

namespace App\Livewire\NonTunai;

use App\Imports\importTransNonTunai;
use App\Jobs\SyncNonTunaiPeriodSummary;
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

            $filename = basename($this->file_non_tunai->getClientOriginalName());

            $import = new importTransNonTunai($filename);
            Excel::import($import, $this->file_non_tunai);

            $periods = $import->getAffectedPeriods();

            foreach ($periods as $period) {
                $tahun = (int) $period['tahun'];
                $bulan = (int) $period['bulan'];

                SyncNonTunaiPeriodSummary::dispatch($tahun, $bulan, 'BNTBS');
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
