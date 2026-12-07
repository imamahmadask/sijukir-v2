<?php

namespace App\Livewire\Dashboard;

use App\Jobs\UpdateSummaryKategori;
use App\Jobs\UpdateTarget;
use App\Models\Target;
use App\Models\TargetKategori;
use App\Services\DashboardMetricsService;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Locked;
use Livewire\Component;

class KinerjaRetribusi extends Component
{
    #[Locked]
    public int|string $tahun;

    public ?string $latestUpdate = null;

    public bool $showModalTarget = false;

    public float|int|string $form_target_awal = 0;

    public float|int|string $form_target_baru = 0;

    public ?string $form_tgl_perubahan = null;

    public string $form_dasar_hukum = '';

    public float|int|string $form_target_tju = 0;

    public float|int|string $form_target_tkp = 0;

    public function openModalTarget(): void
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan. Fitur ini khusus untuk Admin.');
        }

        $targetRow = Target::where('tahun', (int) $this->tahun)->first();
        $this->form_target_awal = $targetRow ? ($targetRow->target_awal ?: $targetRow->target) : 0;
        $this->form_target_baru = $targetRow ? $targetRow->target : 0;
        $this->form_tgl_perubahan = $targetRow?->tgl_perubahan_target ?: date('Y-m-d');
        $this->form_dasar_hukum = (string) ($targetRow?->dasar_hukum ?? '');

        $tju = TargetKategori::where('tahun', (int) $this->tahun)->where('kategori', 'TJU')->first();
        $tkp = TargetKategori::where('tahun', (int) $this->tahun)->where('kategori', 'TKP')->first();
        $this->form_target_tju = $tju ? $tju->target : 0;
        $this->form_target_tkp = $tkp ? $tkp->target : 0;

        $this->showModalTarget = true;
    }

    public function closeModalTarget(): void
    {
        $this->showModalTarget = false;
    }

    public function updatedFormTargetBaru($value): void
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            return;
        }

        $targetBaru = (float) $value;
        $totalKategori = (float) $this->form_target_tju + (float) $this->form_target_tkp;

        if ($totalKategori > 0 && $targetBaru > 0) {
            $rasioTju = $this->form_target_tju / $totalKategori;
            $this->form_target_tju = round($targetBaru * $rasioTju);
            $this->form_target_tkp = $targetBaru - $this->form_target_tju;
        }
    }

    public function saveTargetPerubahan(): void
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan. Fitur ini khusus untuk Admin.');
        }

        $this->validate([
            'form_target_baru' => 'required|numeric|min:0',
            'form_tgl_perubahan' => 'nullable|date',
            'form_dasar_hukum' => 'nullable|string',
            'form_target_tju' => 'nullable|numeric|min:0',
            'form_target_tkp' => 'nullable|numeric|min:0',
        ]);

        $targetRow = Target::firstOrNew(['tahun' => (int) $this->tahun]);
        $targetLama = $targetRow->target ?: $this->form_target_baru;

        // Pertahankan target_awal jika sudah ada, atau jadikan targetLama sebagai target_awal
        if (! $targetRow->target_awal || $targetRow->target_awal == 0) {
            $targetRow->target_awal = $targetLama;
        }

        $targetRow->target = $this->form_target_baru;
        $targetRow->tgl_perubahan_target = $this->form_tgl_perubahan ?: date('Y-m-d');
        $targetRow->dasar_hukum = $this->form_dasar_hukum ?: null;
        $targetRow->save();

        // Update Target Kategori TJU
        if ($this->form_target_tju !== null) {
            $tju = TargetKategori::firstOrNew([
                'tahun' => (int) $this->tahun,
                'kategori' => 'TJU',
                'sub_kategori' => 'TJU',
            ]);
            if (! $tju->target_awal || $tju->target_awal == 0) {
                $tju->target_awal = $tju->target ?: $this->form_target_tju;
            }
            $tju->target = $this->form_target_tju;
            $tju->save();
        }

        // Update Target Kategori TKP
        if ($this->form_target_tkp !== null) {
            $tkp = TargetKategori::firstOrNew([
                'tahun' => (int) $this->tahun,
                'kategori' => 'TKP',
                'sub_kategori' => 'TKP',
            ]);
            if (! $tkp->target_awal || $tkp->target_awal == 0) {
                $tkp->target_awal = $tkp->target ?: $this->form_target_tkp;
            }
            $tkp->target = $this->form_target_tkp;
            $tkp->save();
        }

        // Recalculate secara sinkron
        (new UpdateTarget((int) $this->tahun))->handle();
        (new UpdateSummaryKategori((int) date('m'), (int) $this->tahun))->handle();

        // Invalidate cache
        Cache::forget("dashboard_metrics_{$this->tahun}");

        $this->showModalTarget = false;
        session()->flash('target_success', 'Target tahun '.$this->tahun.' berhasil diperbarui! Target awal dan revisi telah disimpan.');
    }

    public function render(DashboardMetricsService $metrics)
    {
        $dashboard = $metrics->getDashboard((int) $this->tahun);
        $target = $metrics->getTargets((int) $this->tahun);
        $persentase = (float) ($target->persentase ?? 0);

        return view('livewire.dashboard.kinerja-retribusi', [
            'dashboard' => $dashboard,
            'targets' => $target,
            'persentase' => $persentase,
        ]);
    }
}
