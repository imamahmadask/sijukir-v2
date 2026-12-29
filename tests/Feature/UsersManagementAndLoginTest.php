<?php

namespace Tests\Feature;

use App\Livewire\Users\EditUsers;
use App\Livewire\Users\UsersIndex;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UsersManagementAndLoginTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_page_shows_parking_webp_toggle_and_hides_forgot_password(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200)
            ->assertSee('login-parking.webp', false)
            ->assertSee('login-parking-dark.webp', false)
            ->assertSee('toggle-password', false)
            ->assertDontSee('Forgot your password?');
    }

    public function test_non_admin_cannot_access_users_management(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $target = User::factory()->create(['role' => 'korlap']);

        $this->actingAs($user);

        Livewire::test(UsersIndex::class)->assertForbidden();
        Livewire::test(EditUsers::class, ['userId' => $target->id])->assertForbidden();
    }

    public function test_admin_can_edit_user_reset_password_and_cannot_delete_self(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create([
            'role' => 'korlap',
            'password' => Hash::make('oldpassword123'),
        ]);

        $this->actingAs($admin);

        Livewire::test(UsersIndex::class)
            ->call('getUsers', $target->id)
            ->assertSet('editUserId', $target->id)
            ->assertSet('editUserNonce', 1)
            ->assertSet('userUpdate', true);

        Livewire::test(EditUsers::class, ['userId' => $target->id])
            ->assertSet('user_id', $target->id)
            ->set('name', 'Nama Korlap Baru')
            ->set('role', 'user')
            ->call('editUser')
            ->assertDispatched('userEdited');

        $target->refresh();
        $this->assertSame('Nama Korlap Baru', $target->name);
        $this->assertSame('user', $target->role);

        Livewire::test(UsersIndex::class)
            ->call('resetPasswordForm', $target->id)
            ->assertSet('userPasswordModal', true)
            ->set('newPassword', 'newsecret999')
            ->set('newPasswordConfirmation', 'newsecret999')
            ->call('updateUserPassword')
            ->assertDispatched('user-password-updated')
            ->assertSet('userPasswordModal', false);

        $this->assertTrue(Hash::check('newsecret999', $target->fresh()->password));

        Livewire::test(UsersIndex::class)
            ->call('deleteUser', $admin->id)
            ->assertSet('userDelete', false);
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        Livewire::test(UsersIndex::class)
            ->call('deleteUser', $target->id)
            ->assertSet('userDelete', true)
            ->call('destroy')
            ->assertDispatched('user-deleted');
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }
}
