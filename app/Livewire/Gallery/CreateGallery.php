<?php

namespace App\Livewire\Gallery;

use App\Models\Gallery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateGallery extends Component
{
    use WithFileUploads;

    public $judul;

    public $deskripsi;

    public $kategori;

    public $tanggal;

    public $gambars = [];

    protected $rules = [
        'judul' => 'required',
        'deskripsi' => 'required',
        'kategori' => 'required',
        'tanggal' => 'required|date|before_or_equal:today',
        'gambars.*' => 'image|max:1024',
    ];

    public function render()
    {
        return view('livewire.gallery.create-gallery');
    }

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function addGallery()
    {
        $this->validate();

        $kode = Str::random(7);

        if ($this->gambars != []) {
            foreach ($this->gambars as $key => $image) {
                $no = $key + 1;
                $nama_gambar = $kode.'_'.$no.'.'.$image->extension();
                $this->gambars[$key] = $image->storeAs('gallery', $nama_gambar, 'public');
            }
        }

        // $this->gambars = json_encode($this->gambars);

        Gallery::create([
            'kode' => $kode,
            'judul' => $this->judul,
            'slug' => Str::slug($this->judul, '-'),
            'deskripsi' => $this->deskripsi,
            'kategori' => $this->kategori,
            'tanggal' => $this->tanggal,
            'gambar' => $this->gambars,
            'created_by' => Auth::user()->name,
        ]);

        $this->dispatch('galleryAdded');

        $this->clearForm();

        $this->dispatch('gallery-added');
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
