<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

class EditUsers extends Component
{
    public ?int $user_id = null;

    public ?string $name = null;

    public ?string $email = null;

    public ?string $email_verified_at = null;

    public ?string $role = null;

    protected function authorizeAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403, 'Hanya Administrator yang berhak mengedit user.');
    }

    public function mount(?int $userId = null): void
    {
        $this->authorizeAdmin();

        if ($userId) {
            $this->loadUser($userId);
        }
    }

    public function render()
    {
        return view('livewire.users.edit-users');
    }

    #[On('getUser')]
    public function showUser(mixed $user): void
    {
        $this->authorizeAdmin();

        if (is_numeric($user)) {
            $this->loadUser((int) $user);

            return;
        }

        if (is_array($user)) {
            $this->user_id = isset($user['id']) ? (int) $user['id'] : null;
            $this->name = $user['name'] ?? null;
            $this->email = $user['email'] ?? null;
            $this->role = $user['role'] ?? null;
        }
    }

    protected function loadUser(int $userId): void
    {
        $user = User::select('id', 'name', 'email', 'role')->find($userId);

        if ($user) {
            $this->user_id = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->role = $user->role;
        }
    }

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user_id)],
            'role' => ['required', Rule::in(['admin', 'user', 'korlap'])],
        ];
    }

    public function editUser(): void
    {
        $this->authorizeAdmin();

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

    public function clearForm(): void
    {
        $this->name = '';
        $this->email = '';
        $this->role = '';
        $this->user_id = null;
    }
}
