<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Manajemen User')]
class UsersIndex extends Component
{
    use WithPagination;

    public $userId;

    public $user_name;

    public $search = '';

    public $filterRole = '';

    public $perPage = 10;

    public $userUpdate = false;

    public $userCreate = false;

    public $userDelete = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterRole()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function resetFilter()
    {
        $this->reset(['search', 'filterRole']);
        $this->resetPage();
    }

    public function render()
    {
        $query = User::query();

        if (! empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            });
        }

        if (! empty($this->filterRole)) {
            $query->where('role', $this->filterRole);
        }

        $users = $query->orderBy('role', 'asc')
            ->orderBy('name', 'asc')
            ->paginate($this->perPage);

        $stats = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'user' => User::where('role', 'user')->count(),
            'korlap' => User::where('role', 'korlap')->count(),
        ];

        return view('livewire.users.users-index', [
            'users' => $users,
            'stats' => $stats,
        ]);
    }

    public function getUsers($id)
    {
        $this->userUpdate = true;
        $this->userCreate = false;

        $users = User::find($id);
        $this->dispatch('getUser', $users);
    }

    public function createUser()
    {
        $this->userCreate = true;
        $this->userUpdate = false;
        // return redirect('register');
    }

    #[On('userAdded')]
    public function userAdded()
    {
        $this->userCreate = false;
    }

    #[On('userEdited')]
    public function userEdited()
    {
        $this->userUpdate = false;
    }

    public function deleteUser($id)
    {
        $this->userCreate = false;
        $this->userUpdate = false;
        $this->userDelete = true;

        $this->userId = $id;

        $this->user_name = User::where('id', $id)->value('name');
    }

    public function destroy($id)
    {
        abort_unless(auth()->user()?->role === 'admin', 403, 'Hanya Administrator yang berhak menghapus user.');

        if ($id) {
            if ((int) $id === (int) auth()->id()) {
                $this->dispatch('notify', type: 'error', message: 'Anda tidak dapat menghapus akun yang sedang Anda gunakan saat ini.');
                session()->flash('error', 'Anda tidak dapat menghapus akun yang sedang Anda gunakan saat ini.');

                return;
            }

            $data = User::find($id);
            $data?->delete();
        }

        $this->userDelete = false;
        $this->dispatch('user-deleted');
        $this->dispatch('notify', type: 'success', message: 'User berhasil dihapus!');
        session()->flash('message', 'User berhasil dihapus!');
    }
}
