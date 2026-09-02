<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Validation\Rule;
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

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user_id)],
            'role' => ['required', Rule::in(['admin', 'user', 'korlap'])],
        ];
    }

    public function editUser()
    {
        abort_unless(auth()->user()?->role === 'admin', 403, 'Hanya Administrator yang berhak mengedit user.');

        $this->validate();

        if ($this->user_id) {
            $user = User::find($this->user_id);
            if (! $user) {
                return;
            }

            $user->update([
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
            ]);

            $this->dispatch('userEdited');

            $this->clearForm();

            $this->dispatch('user-edited');
            $this->dispatch('notify', type: 'success', message: 'Data user berhasil diperbarui!');
            session()->flash('message', 'Data user berhasil diperbarui!');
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
