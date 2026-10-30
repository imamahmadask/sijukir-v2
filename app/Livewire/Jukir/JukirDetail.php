<?php

namespace App\Livewire\Jukir;

use App\Models\HistoriJukir;
use App\Models\Jukir;
use App\Models\Jukir_Pembantu;
use App\Models\SummaryJukirMonth;
use App\Services\JukirComplianceScoreService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Detail Juru Parkir')]
class JukirDetail extends Component
{
    public Jukir $jukir;

    #[Url]
    public int $perYear;

    public bool $jukpemUpdate = false;

    public bool $jukpemDelete = false;

    public bool $jukpemAdd = false;

    public bool $historiUpdate = false;

    public bool $historiDelete = false;

    public bool $historiAdd = false;

    public bool $jukirUpdate = false;

    public bool $potensiUpdate = false;

    public ?int $jukpemId = null;

    public ?string $jukpemName = null;

    public ?int $historiId = null;

    public function mount(Jukir $jukir): void
    {
        $this->jukir = $jukir->loadMissing([
            'lokasi.area',
            'lokasi.korlap',
            'merchant',
            'jukir_pembantu',
            'histori_Jukir',
            'suratPeringatan.surat_klarifikasi',
        ]);

        if (! isset($this->perYear)) {
            $this->perYear = (int) Carbon::now()->format('Y');
        }
    }

    #[On('potensiEdited')]
    public function potensiEdited(): void
    {
        $this->potensiUpdate = false;
    }

    #[On('jukpemAdded')]
    public function jukpemAdded(): void
    {
        $this->jukpemAdd = false;
    }

    #[On('jukpemEdited')]
    public function jukpemEdited(): void
    {
        $this->jukpemUpdate = false;
    }

    #[On('jukpemDeleted')]
    public function jukpemDeleted(): void
    {
        $this->jukpemDelete = false;
    }

    #[On('jukirEdited')]
    public function jukirEdited(): void
    {
        $this->jukirUpdate = false;
    }

    #[On('historiAdded')]
    public function historiAdded(): void
    {
        $this->historiAdd = false;
    }

    #[On('historiEdited')]
    public function historiEdited(): void
    {
        $this->historiUpdate = false;
    }

    #[On('historiDeleted')]
    public function historiDeleted(): void
    {
        $this->historiDelete = false;
    }

    public function createJukpem(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->resetModals();
        $this->jukpemAdd = true;
    }

    public function getJukpem(int $id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->resetModals();
        $this->jukpemUpdate = true;

        $jukpem = Jukir_Pembantu::find($id);
        $this->dispatch('getJukpem', $jukpem);
    }

    public function deleteJukpem(int $id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->resetModals();
        $this->jukpemDelete = true;

        $this->jukpemId = $id;
        $this->jukpemName = Jukir_Pembantu::where('id', $id)->value('nama');
    }

    public function destroy(?int $id = null): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $targetId = $id ?: $this->jukpemId;
        if ($targetId) {
            $data = Jukir_Pembantu::find($targetId);
            $data?->delete();
        }

        $this->jukpemDelete = false;
        $this->dispatch('jukpem-deleted');
        $this->dispatch('notify', type: 'success', message: 'Data Jukir Pembantu berhasil dihapus!');
    }

    public function getPotensi(int $id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->resetModals();
        $this->potensiUpdate = true;

        $jukir = Jukir::find($id);
        $this->dispatch('getPotensi', $jukir);
    }

    public function getJukir(int $id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->resetModals();
        $this->jukirUpdate = true;

        $jukir = Jukir::find($id);
        $this->dispatch('getJukir', $jukir);
    }

    public function createHistori(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->resetModals();
        $this->historiAdd = true;
    }

    public function getHistori(int $id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->resetModals();
        $this->historiUpdate = true;

        $histori = HistoriJukir::find($id);
        $this->dispatch('getHistori', $histori);
    }

    public function deleteHistori(int $id): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->resetModals();
        $this->historiDelete = true;

        $this->historiId = $id;
    }

    public function destroyHistori(?int $id = null): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $targetId = $id ?: $this->historiId;
        if ($targetId) {
            $dataHistori = HistoriJukir::find($targetId);
            $dataHistori?->delete();
        }

        $this->historiDelete = false;
        $this->dispatch('historiDeleted');
        $this->dispatch('histori-deleted');
        $this->dispatch('notify', type: 'success', message: 'Histori Jukir berhasil dihapus!');
    }

    private function resetModals(): void
    {
        $this->jukpemAdd = false;
        $this->jukpemUpdate = false;
        $this->jukpemDelete = false;
        $this->historiAdd = false;
        $this->historiUpdate = false;
        $this->historiDelete = false;
        $this->potensiUpdate = false;
        $this->jukirUpdate = false;
    }

    #[Computed]
    public function rekapTahunan(): Collection
    {
        return SummaryJukirMonth::selectRaw('
            tahun,
            SUM(potensi) as Potensi,
            SUM(jml_trx) as Jml_Trx,
            SUM(non_tunai) as NonTunai,
            SUM(kompensasi) as Kompensasi,
            SUM(kurang_setor) as Kurang_Setor
        ')
            ->where('jukir_id', $this->jukir->id)
            ->groupBy('tahun')
            ->orderBy('tahun', 'asc')
            ->get();
    }

    #[Computed]
    public function rekapBulanan(): Collection
    {
        return SummaryJukirMonth::where('jukir_id', $this->jukir->id)
            ->where('tahun', $this->perYear)
            ->orderBy('bulan', 'asc')
            ->get();
    }

    public function perBulan(?int $year = null): Collection
    {
        if ($year === null || $year === $this->perYear) {
            return $this->rekapBulanan;
        }

        return SummaryJukirMonth::where('jukir_id', $this->jukir->id)
            ->where('tahun', $year)
            ->orderBy('bulan', 'asc')
            ->get();
    }

    public function perTahun(): Collection
    {
        return $this->rekapTahunan;
    }

    public function kurangSetorWithKompensasiTahunan(int $year): float|int
    {
        $dataBulan = $this->perBulan($year);

        if ($year < 2025) {
            return $dataBulan->sum('kurang_setor') + $this->jukir->jmlKompensasi($year);
        }

        return $dataBulan->sum('kurang_setor');
    }

    #[Computed]
    public function kurangSetorWithKompensasi(): float|int
    {
        $total = 0;
        foreach ($this->rekapTahunan as $item) {
            if ($item->tahun < 2025) {
                $kurangSetor = $item->Kurang_Setor + $this->jukir->jmlKompensasi($item->tahun);
            } else {
                $kurangSetor = $item->Kurang_Setor;
            }
            $total += $kurangSetor;
        }

        return $total;
    }

    #[Computed]
    public function complianceScore(): array
    {
        return app(JukirComplianceScoreService::class)->calculateJukirScore(
            $this->jukir->id,
            $this->perYear
        );
    }

    public function render(): View
    {
        return view('livewire.jukir.jukir-detail');
    }
}
