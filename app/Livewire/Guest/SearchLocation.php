<?php

namespace App\Livewire\Guest;

use Livewire\Component;

class SearchLocation extends Component
{
    public $search;

    public $selected = '';

    public function render()
    {
        return view('livewire.guest.search-location', [
            'search' => $this->search,
        ]);
    }
}
