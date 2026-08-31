<?php

namespace App\Livewire\Gallery;

use App\Models\Gallery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditGallery extends Component
{
    use WithFileUploads;

    public $galleryId;

    public $kode;

    public $judul;

    public $slug;

    public $deskripsi;

    public $kategori;

    public $tanggal;

    public $gambars = [];

    public $gambarsLama = [];

    protected $rules = [
        'judul' => 'required',
        'deskripsi' => 'required',
        'kategori' => 'required',
        'tanggal' => 'required|date|before_or_equal:today',
        'gambars.*' => 'image|max:1024',
    ];

    public function render()
    {
        return view('livewire.gallery.edit-gallery');
    }

    protected $listeners = [
        'getGallery' => 'showGallery',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function showGallery($gallery)
    {
        $this->galleryId = $gallery['id'];
        $this->kode = $gallery['kode'];
        $this->judul = $gallery['judul'];
        $this->slug = $gallery['slug'];
        $this->kategori = $gallery['kategori'];
        $this->tanggal = $gallery['tanggal'];
        $this->deskripsi = $gallery['deskripsi'];
        $this->gambarsLama = $gallery['gambar'];
    }

    public function editGallery()
    {
        $this->validate();

        if ($this->galleryId) {
            $gallery = Gallery::find($this->galleryId);

            if ($this->gambars != []) {
                foreach ($this->gambars as $key => $image) {
                    $no = $key + 1;
                    $nama_gambar = $this->kode.'_'.$no.'.'.$image->extension();
                    $this->gambars[$key] = $image->storeAs('gallery', $nama_gambar, 'public');
                }
                // $this->gambars = json_encode($this->gambars);
            } else {
                $this->gambars = $gallery->gambar;
            }

            $gallery->update([
                'judul' => $this->judul,
                'slug' => Str::slug($this->judul, '-'),
                'deskripsi' => $this->deskripsi,
                'kategori' => $this->kategori,
                'tanggal' => $this->tanggal,
                'gambar' => $this->gambars,
                'edited_by' => Auth::user()->name,
            ]);

            $this->dispatch('galleryEdited');

            $this->clearForm();

            $this->dispatch('gallery-edited');
        }
    }

    public function clearForm()
    {
        $this->judul = '';
        $this->deskripsi = '';
        $this->kategori = '';
        $this->tanggal = '';
        $this->gambars = [];
    }
}
