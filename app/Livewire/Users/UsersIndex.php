<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Manajemen User')]
class UsersIndex extends Component
{
    use WithPagination;

    public ?int $userId = null;

    public string $user_name = '';

    public ?int $editUserId = null;

    public int $editUserNonce = 0;

    public string $search = '';

    public string $filterRole = '';

    public int $perPage = 10;

    public bool $userUpdate = false;

    public bool $userCreate = false;

    public bool $userDelete = false;

    public bool $userPasswordModal = false;

    public ?int $passwordUserId = null;

    public string $passwordUserName = '';

    public string $passwordUserEmail = '';

    public string $newPassword = '';

    public string $newPasswordConfirmation = '';

    protected function authorizeAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403, 'Hanya Administrator yang berhak mengelola user.');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterRole(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->reset(['search', 'filterRole']);
        $this->resetPage();
    }

    public function render()
    {
        $this->authorizeAdmin();

        $query = User::query();

        if ($this->search !== '') {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->filterRole !== '') {
            $query->where('role', $this->filterRole);
        }

        $users = $query->orderBy('role', 'asc')
            ->orderBy('name', 'asc')
            ->orderBy('id', 'asc')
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

    public function getUsers(int $id): void
    {
        $this->authorizeAdmin();

        $this->editUserId = $id;
        $this->editUserNonce++;
        $this->userUpdate = true;
        $this->userCreate = false;
        $this->resetDeleteState();
        $this->userPasswordModal = false;
        $this->resetPasswordState();
    }

    public function createUser(): void
    {
        $this->authorizeAdmin();

        $this->userCreate = true;
        $this->userUpdate = false;
        $this->resetDeleteState();
        $this->userPasswordModal = false;
        $this->resetPasswordState();
    }

    #[On('userAdded')]
    public function userAdded(): void
    {
        $this->userCreate = false;
    }

    #[On('userEdited')]
    public function userEdited(): void
    {
        $this->userUpdate = false;
    }

    public function resetPasswordForm(int $id): void
    {
        $this->authorizeAdmin();

        $this->resetErrorBag();
        $user = User::select('id', 'name', 'email')->find($id);
        if (! $user) {
            return;
        }

        $this->userCreate = false;
        $this->userUpdate = false;
        $this->resetDeleteState();
        $this->userPasswordModal = true;
        $this->passwordUserId = $user->id;
        $this->passwordUserName = $user->name;
        $this->passwordUserEmail = $user->email;
        $this->newPassword = '';
        $this->newPasswordConfirmation = '';
    }

    public function updateUserPassword(): void
    {
        $this->authorizeAdmin();

        $this->validate([
            'passwordUserId' => 'required|exists:users,id',
            'newPassword' => 'required|string|min:8',
            'newPasswordConfirmation' => 'required|same:newPassword',
        ], [
            'newPassword.required' => 'Password baru wajib diisi.',
            'newPassword.min' => 'Password baru minimal 8 karakter.',
            'newPasswordConfirmation.required' => 'Konfirmasi password wajib diisi.',
            'newPasswordConfirmation.same' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::find($this->passwordUserId);
        if ($user) {
            $user->forceFill([
                'password' => Hash::make($this->newPassword),
                'remember_token' => Str::random(60),
            ])->save();

            // Jika admin mengganti password akunnya sendiri, perbarui hash sesi
            // agar tidak langsung ter-logout oleh AuthenticateSession middleware.
            if ((int) $user->id === (int) Auth::id() && request()->hasSession()) {
                request()->session()->put(
                    'password_hash_'.Auth::getDefaultDriver(),
                    $user->getAuthPassword()
                );
            }

            $this->dispatch('notify', type: 'success', message: "Password untuk {$user->name} berhasil diperbarui.");
            session()->flash('message', "Password untuk {$user->name} berhasil diperbarui.");
        }

        $this->userPasswordModal = false;
        $this->resetPasswordState();
        $this->resetErrorBag();
        $this->dispatch('user-password-updated');
    }

    public function closePasswordModal(): void
    {
        $this->userPasswordModal = false;
        $this->resetPasswordState();
        $this->resetErrorBag();
    }

    protected function resetPasswordState(): void
    {
        $this->passwordUserId = null;
        $this->passwordUserName = '';
        $this->passwordUserEmail = '';
        $this->newPassword = '';
        $this->newPasswordConfirmation = '';
    }

    public function deleteUser(int $id): void
    {
        $this->authorizeAdmin();

        if ($id === (int) Auth::id()) {
            $this->resetDeleteState();
            $this->dispatch('notify', type: 'error', message: 'Anda tidak dapat menghapus akun yang sedang Anda gunakan saat ini.');
            session()->flash('error', 'Tidak dapat menghapus akun sendiri.');
            $this->dispatch('user-deleted');

            return;
        }

        $user = User::select('id', 'name')->find($id);
        if (! $user) {
            $this->resetDeleteState();
            $this->dispatch('notify', type: 'error', message: 'Data user tidak ditemukan atau sudah terhapus.');
            session()->flash('error', 'Data user tidak ditemukan atau sudah terhapus.');
            $this->dispatch('user-deleted');

            return;
        }

        $this->userCreate = false;
        $this->userUpdate = false;
        $this->userPasswordModal = false;
        $this->resetPasswordState();
        $this->userDelete = true;
        $this->userId = $user->id;
        $this->user_name = $user->name;
    }

    public function closeDeleteModal(): void
    {
        $this->resetDeleteState();
    }

    protected function resetDeleteState(): void
    {
        $this->userDelete = false;
        $this->userId = null;
        $this->user_name = '';
    }

    public function destroy(?int $id = null): void
    {
        $this->authorizeAdmin();

        $targetId = $id ?: $this->userId;

        if (! $targetId) {
            $this->resetDeleteState();
            $this->dispatch('notify', type: 'error', message: 'User tidak valid.');
            session()->flash('error', 'User tidak valid.');
            $this->dispatch('user-deleted');

            return;
        }

        if ((int) $targetId === (int) Auth::id()) {
            $this->resetDeleteState();
            $this->dispatch('notify', type: 'error', message: 'Anda tidak dapat menghapus akun yang sedang Anda gunakan saat ini.');
            session()->flash('error', 'Tidak dapat menghapus akun sendiri.');
            $this->dispatch('user-deleted');

            return;
        }

        $deletedName = null;
        $photoPath = null;

        try {
            $deleted = DB::transaction(function () use ($targetId, &$deletedName, &$photoPath): bool {
                $user = User::lockForUpdate()->find($targetId);
                if (! $user) {
                    return false;
                }

                $deletedName = $user->name;
                $photoPath = $user->profile_photo_path;

                if (config('session.driver') === 'database') {
                    DB::table(config('session.table', 'sessions'))
                        ->where('user_id', $user->id)
                        ->delete();
                }

                $user->delete();

                return true;
            });

            if (! $deleted) {
                $this->dispatch('notify', type: 'error', message: 'Data user tidak ditemukan atau sudah terhapus.');
                session()->flash('error', 'Data user tidak ditemukan atau sudah terhapus.');
            } else {
                if (! empty($photoPath)) {
                    try {
                        Storage::disk('public')->delete($photoPath);
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }

                $this->dispatch('notify', type: 'success', message: "User {$deletedName} berhasil dihapus.");
                session()->flash('message', "User {$deletedName} berhasil dihapus.");
            }
        } catch (\Throwable $e) {
            report($e);
            $this->dispatch('notify', type: 'error', message: 'Gagal menghapus user. Silakan coba lagi atau periksa relasi data.');
            session()->flash('error', 'Gagal menghapus user. Silakan coba lagi atau periksa relasi data.');
        }

        $this->resetDeleteState();
        $this->dispatch('user-deleted');
    }
}
