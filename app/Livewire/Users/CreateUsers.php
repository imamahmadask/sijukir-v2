<?php

namespace App\Livewire\Users;

use App\Actions\Fortify\PasswordValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class CreateUsers extends Component
{
    use PasswordValidationRules;

    public $name;

    public $email;

    public $password;

    public $password_confirmation;

    public $role;

    public function render()
    {
        return view('livewire.users.create-users');
    }

    protected $rules = [
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8',
        'role' => 'required',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function addUser()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
        ]);

        $this->dispatch('userAdded');

        $this->clearForm();

        $this->dispatch('user-added');

    }

    public function clearForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->role = '';
    }
}
