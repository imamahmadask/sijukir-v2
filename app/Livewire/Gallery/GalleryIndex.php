<?php

namespace App\Livewire\Gallery;

use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Galeri Dokumentasi')]
class GalleryIndex extends Component
{
    use WithPagination;

    public $galleryId;

    public $judul;

    public $perPage = 10;

    public $search;

    public $filterKategori = '';

    public $galleryUpdate;

    public $galleryDelete;

    public $galleryAdd = false;

    public function render()
    {
        $query = Gallery::query();

        if (! empty($this->search)) {
            $query->where(function ($q) {
                $q->where('judul', 'like', '%'.$this->search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$this->search.'%');
            });
        }

        if (! empty($this->filterKategori)) {
            $query->where('kategori', $this->filterKategori);
        }

        $galleries = $query->orderBy('tanggal', 'Desc')
            ->paginate($this->perPage);

        $categories = Gallery::select('kategori')->distinct()->pluck('kategori')->filter();

        $stats = [
            'total' => Gallery::count(),
            'kategori_count' => $categories->count(),
            'foto_count' => Gallery::all()->sum(fn ($g) => is_array($g->gambar) ? count($g->gambar) : 0),
            'latest_date' => Gallery::max('tanggal'),
        ];

        return view('livewire.gallery.gallery-index', [
            'galleries' => $galleries,
            'categories' => $categories,
            'stats' => $stats,
        ]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterKategori()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function resetFilter()
    {
        $this->reset(['search', 'filterKategori']);
        $this->resetPage();
    }

    protected $listeners = [
        'galleryAdded',
        'galleryEdited',
        'galleryDeleted',
    ];

    public function galleryAdded()
    {
        $this->dispatch('notify', type: 'success', message: 'Data Galeri Foto berhasil ditambahkan!');
        session()->flash('message', 'Data Galeri Foto berhasil ditambahkan!');
    }

    public function galleryEdited()
    {
        $this->dispatch('notify', type: 'success', message: 'Data Galeri Foto berhasil diperbarui!');
        session()->flash('message', 'Data Galeri Foto berhasil diperbarui!');
    }

    public function galleryDeleted()
    {
        $this->dispatch('notify', type: 'success', message: 'Data Galeri Foto berhasil dihapus!');
        session()->flash('message', 'Data Galeri Foto berhasil dihapus!');
    }

    public function createGallery()
    {
        $this->galleryDelete = false;
        $this->galleryUpdate = false;

        $this->galleryAdd = true;
    }

    public function getGallery($id)
    {
        $this->galleryUpdate = true;
        $this->galleryDelete = false;
        $this->galleryAdd = false;

        $gallery = Gallery::find($id);
        $this->dispatch('getGallery', $gallery);
    }

    public function deleteGallery($id)
    {
        $this->galleryDelete = true;
        $this->galleryAdd = false;
        $this->galleryUpdate = false;

        $this->galleryId = $id;
        $this->judul = Gallery::whereId($id)->value('judul');
    }

    public function destroy($id)
    {
        if ($id) {
            $data = Gallery::find($id);

            foreach ($data->gambar as $photo) {
                Storage::disk('public')->delete($photo);
            }

            $data->delete();
        }

        $this->galleryDelete = false;

        $this->dispatch('galleryDeleted');

        $this->dispatch('gallery-deleted');

    }
}
