<?php

namespace App\Livewire\Korlap;

use App\Http\Controllers\PrivateDocumentController;
use App\Models\Korlap;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditKorlap extends Component
{
    use WithFileUploads;

    public ?int $korlapId = null;

    public string $nama = '';

    public string $nik = '';

    public string $alamat = '';

    public string $telepon = '';

    public $foto;

    public string $status = '';

    public function render(): View
    {
        return view('livewire.korlap.edit-korlap');
    }

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    protected function rules(): array
    {
        return [
            'nama' => 'required',
            'nik' => 'required|numeric|min:16',
            'alamat' => 'required',
            'telepon' => 'required|numeric',
            'status' => 'required',
        ];
    }

    #[On('getKorlap')]
    public function showKorlap($korlap): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->korlapId = (int) ($korlap['id'] ?? 0);
        $this->nama = (string) ($korlap['nama'] ?? '');
        $this->nik = (string) ($korlap['nik'] ?? '');
        $this->alamat = (string) ($korlap['alamat'] ?? '');
        $this->telepon = (string) ($korlap['telepon'] ?? '');
        $this->status = (string) ($korlap['status'] ?? '');
        $this->foto = $korlap['foto'] ?? null;
    }

    public function editKorlap()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->validate();

        if ($this->korlapId) {
            $korlap = Korlap::find($this->korlapId);

            // setting nama file foto korlap
            if ($this->foto == $korlap->foto || $this->foto == null) {
                $file_foto = $korlap->foto;
            } else {
                PrivateDocumentController::deleteStoredFile($korlap->foto);
                $file_foto = $this->foto->store('foto_korlap', 'public');
            }

            $korlap->update([
                'nama' => $this->nama,
                'nik' => $this->nik,
                'alamat' => $this->alamat,
                'telepon' => $this->telepon,
                'status' => $this->status,
                'foto' => $file_foto,

            ]);

            $this->dispatch('korlapEdited');

            $this->clearForm();

            $this->dispatch('korlap-edited');
            $this->dispatch('notify', type: 'success', message: 'Data Koordinator Lapangan berhasil diperbarui!');
            session()->flash('message', 'Data Koordinator Lapangan berhasil diperbarui!');
        }
    }

    public function clearForm(): void
    {
        $this->korlapId = null;
        $this->nama = '';
        $this->nik = '';
        $this->alamat = '';
        $this->telepon = '';
        $this->foto = '';
        $this->status = '';
    }
}
