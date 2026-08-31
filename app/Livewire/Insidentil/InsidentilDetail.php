<?php

namespace App\Livewire\Insidentil;

use App\Models\Insidentil;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Parkir Insidentil')]
class InsidentilDetail extends Component
{
    public $insidentil;

    public $transInsidentilAdd;

    public $transInsidentilUpdate;

    public $transInsidentilDelete = false;

    public function mount(?Insidentil $insidentil = null)
    {
        if ($insidentil && $insidentil->exists) {
            $this->insidentil = $insidentil;
        }
    }

    public function render()
    {
        return view('livewire.insidentil.insidentil-detail');
    }

    protected $listeners = [
        'transInsidentilAdded',
    ];

    public function transInsidentilAdded() {}

    public function detailInsidentil(Insidentil $insidentil)
    {
        $this->insidentil = $insidentil;

        return view('insidentil', [
            'insidentil' => $this->insidentil,
        ]);
    }

    public function createTransInsidentil()
    {
        $this->transInsidentilAdd = true;
        $this->transInsidentilUpdate = false;
        $this->transInsidentilDelete = false;
    }
}
