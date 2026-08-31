<?php

namespace App\Livewire\Guest;

use App\Models\Gallery;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class GalleryIndex extends Component
{
    use WithPagination;

    public $judul;

    public $deskripsi;

    public $kategori;

    public $tanggal;

    public $gambars = [];

    public $filter;

    public $perPage = 12;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $galleries = Gallery::select('id', 'judul', 'deskripsi', 'tanggal', 'gambar')
            ->where('kategori', 'like', '%'.$this->filter.'%')
            ->orderBy('tanggal', 'DESC')
            ->paginate($this->perPage);

        return view('livewire.guest.gallery-index', [
            'galleries' => $galleries,
        ]);
    }

    public function getQueryString()
    {
        return [];
    }

    public function updatingFilter()
    {
        $this->resetPage();
    }

    public function detailGallery($id)
    {
        $gallery = Gallery::find($id);

        $this->judul = $gallery->judul;
        $this->deskripsi = $gallery->deskripsi;
        $this->kategori = $gallery->kategori;
        $this->tanggal = Carbon::parse($gallery->tanggal)->format('d F Y');
        $this->gambars = $gallery->gambar;

        $this->dispatch('show-view-gallery-modal');
    }

    public function closeViewStudentModal()
    {
        $this->judul = '';
        $this->deskripsi = '';
        $this->kategori = '';
        $this->tanggal = '';
        $this->gambars = [];
    }
}
