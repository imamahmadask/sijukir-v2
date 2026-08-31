<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Buku Panduan Teknis')]
class PanduanTeknis extends Component
{
    public function render()
    {
        return view('livewire.panduan-teknis');
    }
}
