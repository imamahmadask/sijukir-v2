<?php

namespace App\Livewire\Jukir;

use App\Models\HistoriJukir;
use App\Models\Jukir;
use App\Models\Jukir_Pembantu;
use App\Models\SummaryJukirMonth;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Detail Juru Parkir')]
class JukirDetail extends Component
{
    use WithPagination;

    public $jukir;

    public $start_date;

    public $finish_date;

    public $jukpemUpdate;

    public $jukpemDelete;

    public $jukpemAdd = false;

    public $historiUpdate;

    public $historiDelete;

    public $historiAdd = false;

    public $jukirUpdate = false;

    public $potensiUpdate = false;

    public $perPage = 10;

    public $perYear;

    public $totalNonTunai;

    public $trxNonTunai = 0;

    public $jukpemId;

    public $jukpemName;

    public $historiId;

    public $historiName;
    // public $rekapBulan = [];

    protected $listeners = [
        'jukpemEdited',
        'jukpemAdded',
        'jukpemDeleted',
        'historiAdded',
        'historiEdited',
        'jukirEdited',
        'potensiEdited',
    ];

    public function potensiEdited() {}

    public function jukpemAdded() {}

    public function jukpemEdited() {}

    public function jukpemDeleted() {}

    public function createJukpem()
    {
        $this->jukpemAdd = true;

        $this->jukpemUpdate = false;
        $this->jukpemDelete = false;
        $this->historiAdd = false;
        $this->historiUpdate = false;
        $this->historiDelete = false;
        $this->potensiUpdate = false;
        $this->jukirUpdate = false;
    }

    public function getJukpem($id)
    {
        $this->jukpemUpdate = true;

        $this->jukpemAdd = false;
        $this->jukpemDelete = false;
        $this->historiAdd = false;
        $this->historiUpdate = false;
        $this->historiDelete = false;
        $this->potensiUpdate = false;
        $this->jukirUpdate = false;

        $jukpem = Jukir_Pembantu::find($id);
        $this->dispatch('getJukpem', $jukpem);
    }

    public function getPotensi($id)
    {
        $this->potensiUpdate = true;

        $this->jukpemUpdate = false;
        $this->jukpemAdd = false;
        $this->jukpemDelete = false;
        $this->historiAdd = false;
        $this->historiUpdate = false;
        $this->historiDelete = false;
        $this->jukirUpdate = false;

        $jukir = Jukir::find($id);
        $this->dispatch('getPotensi', $jukir);
    }

    public function deleteJukpem($id)
    {
        $this->jukpemDelete = true;

        $this->jukpemUpdate = false;
        $this->jukpemAdd = false;
        $this->historiAdd = false;
        $this->historiUpdate = false;
        $this->historiDelete = false;
        $this->potensiUpdate = false;
        $this->jukirUpdate = false;

        $this->jukpemId = $id;

        $this->jukpemName = Jukir_Pembantu::where('id', $id)->value('nama');
    }

    public function destroy($id)
    {
        if ($id) {
            $data = Jukir_Pembantu::find($id);
            $data->delete();
        }
        $this->dispatch('jukpem-deleted');
    }

    public function getJukir($id)
    {
        $this->jukpemUpdate = false;
        $this->jukpemAdd = false;
        $this->historiAdd = false;
        $this->historiUpdate = false;
        $this->historiDelete = false;
        $this->jukpemDelete = false;
        $this->potensiUpdate = false;

        $this->jukirUpdate = true;

        $jukir = Jukir::find($id);
        $this->dispatch('getJukir', $jukir);
    }

    public function jukirEdited() {}

    protected $rules = [
        'start_date' => 'date|before_or_equal:finish_date',
        'finish_date' => 'date|after_or_equal:start_date|before_or_equal:today',
    ];

    // pesan error khusus
    protected $messages = [
        'start_date.before_or_equal' => 'Tgl harus sebelum finish date',
        'finish_date.after_or_equal' => 'Tgl harus setelah start date',
        'finish_date.before_or_equal' => 'Tgl tidak boleh setelah hari ini',
    ];

    // realtime validation form
    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function render()
    {
        return view('livewire.jukir.jukir-detail');
    }

    public function detailJukir(Jukir $jukir)
    {
        $this->jukir = $jukir;

        return view('jukir', ['jukir' => $this->jukir]);
    }

    public function getQueryString()
    {
        return [];
    }

    public function mount(?Jukir $jukir = null)
    {
        if ($jukir && $jukir->exists) {
            $this->jukir = $jukir;
        }
        $this->perYear = (int) Carbon::now()->format('Y');
    }

    public function historiAdded() {}

    public function historiEdited() {}

    public function historiDeleted() {}

    public function createHistori()
    {
        $this->historiAdd = true;

        $this->historiUpdate = false;
        $this->historiDelete = false;
        $this->jukpemUpdate = false;
        $this->jukpemAdd = false;
        $this->jukpemDelete = false;
        $this->potensiUpdate = false;
        $this->jukirUpdate = false;
    }

    public function getHistori($id)
    {
        $this->historiUpdate = true;

        $this->historiDelete = false;
        $this->historiAdd = false;
        $this->jukpemUpdate = false;
        $this->jukpemAdd = false;
        $this->jukpemDelete = false;
        $this->potensiUpdate = false;
        $this->jukirUpdate = false;

        $histori = HistoriJukir::find($id);
        $this->dispatch('getHistori', $histori);
    }

    public function deleteHistori($id)
    {
        $this->historiDelete = true;

        $this->historiUpdate = false;
        $this->historiAdd = false;
        $this->jukpemUpdate = false;
        $this->jukpemAdd = false;
        $this->jukpemDelete = false;
        $this->potensiUpdate = false;
        $this->jukirUpdate = false;

        $this->historiId = $id;
    }

    public function destroyHistori($id)
    {
        if ($id) {
            $dataHistori = HistoriJukir::find($id);
            $dataHistori->delete();
        }
        $this->dispatch('historiDeleted');
        $this->dispatch('histori-deleted');

        return redirect(request()->header('Referer'));
    }

    public function perBulan($perYear)
    {
        return SummaryJukirMonth::where('jukir_id', $this->jukir->id)
            ->where('tahun', $perYear)
            ->orderBy('tahun', 'asc')
            ->orderBy('bulan', 'asc')
            ->get();
    }

    public function perTahun()
    {
        return SummaryJukirMonth::selectRaw('tahun,
                                    SUM(potensi) as Potensi,
                                    SUM(jml_trx) as Jml_Trx,
                                    SUM(non_tunai) as NonTunai,
                                    SUM(kompensasi) as Kompensasi,
                                    SUM(kurang_setor) as Kurang_Setor'
        )
            ->where('jukir_id', $this->jukir->id)
            ->groupBy('tahun')
            ->orderBy('tahun', 'asc')
            ->get();
    }

    public function potensiWithKompensasiTahunan($year)
    {
        return $this->perBulan($year)->sum('potensi') - $this->jukir->jmlKompensasi($year);
    }

    public function kurangSetorWithKompensasiTahunan($year)
    {
        if ($year < 2025) {
            return $this->perBulan($year)->sum('kurang_setor') + $this->jukir->jmlKompensasi($year);
        } else {
            return $this->perBulan($year)->sum('kurang_setor');
        }
    }

    public function potensiWithKompensasi()
    {
        return $this->perTahun()->sum('Potensi') - $this->jukir->totalKompensasi();
    }

    public function kurangSetorWithKompensasi()
    {

        $total = 0;
        foreach ($this->perTahun() as $item) {
            if ($item->tahun < 2025) {
                $kurangSetor = $item->Kurang_Setor + $this->jukir->jmlKompensasi($item->tahun);
            } else {
                $kurangSetor = $item->Kurang_Setor;
            }
            $total += $kurangSetor;
        }

        return $total;
    }

    public function suratPeringatan()
    {
        Jukir::with(['suratPeringatan' => function ($query) {
            $query->with(['suratKlarifikasi' => function ($query) {
                $query->orderBy('tanggal_klarifikasi', 'asc');
            }]);
        }])->get();
    }
}
