<?php

namespace App\Livewire\Guest;

use Livewire\Component;

class SearchLocation extends Component
{
    protected $search = [];

    public $selected = '';

    public function mount($search = [])
    {
        $this->search = $search;
    }

    public function render()
    {
        return view('livewire.guest.search-location', [
            'search' => $this->search,
        ]);
    }
}
