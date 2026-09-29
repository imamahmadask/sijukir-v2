<?php

namespace App\Livewire\Insidentil;

use App\Models\Insidentil;
use App\Models\TransInsidentil;
use App\Support\AuditLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Parkir Insidentil')]
class InsidentilIndex extends Component
{
    use WithPagination;

    public $insidentil_id;

    public $nama_acara;

    public $insidentilAdd;

    public $insidentilUpdate;

    public $insidentilDelete = false;

    public $search = '';

    public $perPage = 15;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $insidentils = Insidentil::with('trans_insidentil')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nama', 'like', '%'.$this->search.'%')
                        ->orWhere('nama_acara', 'like', '%'.$this->search.'%')
                        ->orWhere('nama_perusahaan', 'like', '%'.$this->search.'%')
                        ->orWhere('lokasi_acara', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.insidentil.insidentil-index', [
            'insidentils' => $insidentils,
        ]);
    }

    protected $listeners = [
        'insidentilAdded',
        'insidentilEdited',
    ];

    public function insidentilAdded() {}

    public function insidentilEdited() {}

    public function createInsidentil()
    {
        $this->insidentilAdd = true;
        $this->insidentilUpdate = false;
    }

    public function getInsidentil($id)
    {
        $this->insidentilAdd = false;
        $this->insidentilUpdate = true;

        $insidentil = Insidentil::find($id);
        $this->dispatch('getInsidentil', $insidentil);
    }

    public function deleteInsidentil($id)
    {
        $this->insidentilUpdate = false;
        $this->insidentilAdd = false;
        $this->insidentilDelete = true;

        $this->insidentil_id = $id;
        $this->nama_acara = Insidentil::where('id', $id)->value('nama_acara');
    }

    public function destroy($id)
    {
        if ($id) {
            $data = Insidentil::find($id);
            $data->delete();
        }

        $this->dispatch('insidentil-deleted');
        $this->dispatch('notify', type: 'success', message: 'Data Parkir Insidentil berhasil dihapus!');
        session()->flash('message', 'Data Parkir Insidentil berhasil dihapus!');
    }

    public function totalInsidentil()
    {
        $total = TransInsidentil::sum('jumlah');

        return $total;
    }

    // Generate PDF
    public function printInsidentil($id)
    {
        $data = Insidentil::findOrFail($id);

        AuditLogger::log(
            action: 'print',
            auditableType: 'Insidentil',
            auditableId: $id,
            description: 'Mencetak PDF Surat Izin Parkir Insidentil'
        );

        view()->share('data', $data);

        $pdf = Pdf::loadView('print_insidentil');

        return $pdf->download('izin_insidentil_'.$data['nama_acara'].'.pdf');

        // return view('print_insidentil');
    }
}
