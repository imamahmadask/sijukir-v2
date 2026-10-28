<?php

namespace App\Livewire\Guest;

use App\Models\Gallery;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class GalleryIndex extends Component
{
    use WithPagination;

    public $judul = '';

    public $deskripsi = '';

    public $kategori = '';

    public $tanggal = '';

    public $gambars = [];

    public $filter = '';

    public $search = '';

    public $perPage = 12;

    protected $paginationTheme = 'tailwind';

    public function render()
    {
        $galleries = Gallery::select('id', 'judul', 'deskripsi', 'tanggal', 'kategori', 'gambar')
            ->when($this->filter, function ($query) {
                $query->where('kategori', $this->filter);
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('judul', 'like', '%'.$this->search.'%')
                        ->orWhere('deskripsi', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('tanggal', 'DESC')
            ->paginate($this->perPage);

        return view('livewire.guest.gallery-index', [
            'galleries' => $galleries,
        ]);
    }

    public function getQueryString()
    {
        return [
            'filter' => ['except' => ''],
            'search' => ['except' => ''],
        ];
    }

    public function updatingFilter()
    {
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function setFilter(string $category = '')
    {
        $this->filter = $category;
        $this->resetPage();
    }

    public function resetFilter()
    {
        $this->filter = '';
        $this->search = '';
        $this->resetPage();
    }

    public function detailGallery($id)
    {
        $gallery = Gallery::find($id);

        if (! $gallery) {
            return;
        }

        $this->judul = $gallery->judul;
        $this->deskripsi = $gallery->deskripsi;
        $this->kategori = $gallery->kategori;
        $this->tanggal = Carbon::parse($gallery->tanggal)->translatedFormat('d F Y');
        $this->gambars = is_array($gallery->gambar) ? $gallery->gambar : (json_decode($gallery->gambar, true) ?? []);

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
