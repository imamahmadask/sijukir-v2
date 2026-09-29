<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'email', 'password', 'role', 'profile_photo_path'])]
#[Hidden(['password', 'remember_token', 'two_factor_recovery_codes', 'two_factor_secret'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user has specific role or roles
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles, true);
        }

        return $this->role === $roles;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function isKorlap(): bool
    {
        return $this->role === 'korlap';
    }

    /**
     * Fallback avatar if profile_photo_path is empty or missing from storage
     */
    protected function profilePhotoUrl(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if ($this->profile_photo_path && Storage::disk('public')->exists($this->profile_photo_path)) {
                    return asset('storage/'.$this->profile_photo_path);
                }

                $words = preg_split('/\s+/', trim((string) $this->name)) ?: [];
                $initials = '';
                foreach (array_slice($words, 0, 2) as $word) {
                    $initials .= mb_strtoupper(mb_substr($word, 0, 1));
                }
                $initials = $initials !== '' ? $initials : 'U';

                $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128">'
                    .'<rect width="128" height="128" fill="#EEF2FF"/>'
                    .'<text x="50%" y="50%" dominant-baseline="central" text-anchor="middle" fill="#4F46E5" font-family="sans-serif" font-weight="bold" font-size="52">'
                    .htmlspecialchars($initials, ENT_QUOTES, 'UTF-8')
                    .'</text></svg>';

                return 'data:image/svg+xml;utf8,'.rawurlencode($svg);
            }
        );
    }
}
