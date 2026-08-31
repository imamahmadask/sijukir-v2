<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;

class EditUsers extends Component
{
    public $user_id;

    public $name;

    public $email;

    public $email_verified_at;

    public $role;

    public function render()
    {
        return view('livewire.users.edit-users');
    }

    protected $listeners = [
        'getUser' => 'showUser',
    ];

    public function showUser($user)
    {
        $this->user_id = $user['id'];
        $this->name = $user['name'];
        $this->email = $user['email'];
        $this->role = $user['role'];
    }

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected $rules = [
        'name' => 'required',
        'email' => 'required|email',
        'role' => 'required',
    ];

    public function editUser()
    {
        $this->validate();

        if ($this->user_id) {
            $user = User::find($this->user_id);

            $user->update([
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
            ]);

            $this->dispatch('userEdited');

            $this->clearForm();

            $this->dispatch('user-edited');
        }
    }

    public function clearForm()
    {
        $this->name = '';
        $this->email = '';
        $this->role = '';
        $this->user_id = '';
    }
}
