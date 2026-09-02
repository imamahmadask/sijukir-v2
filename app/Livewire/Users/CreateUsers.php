<?php

namespace App\Livewire\Users;

use App\Actions\Fortify\PasswordValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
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

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => ['required', Rule::in(['admin', 'user', 'korlap'])],
        ];
    }

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    public function addUser()
    {
        abort_unless(auth()->user()?->role === 'admin', 403, 'Hanya Administrator yang berhak menambah user.');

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
        $this->dispatch('notify', type: 'success', message: 'User baru berhasil ditambahkan!');
        session()->flash('message', 'User baru berhasil ditambahkan!');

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
