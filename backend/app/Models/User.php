<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLES = [
        'customer' => 'Customer',
        'writer' => 'Writer',
        'editor' => 'Editor',
        'admin' => 'Administrator',
    ];

    // "role" and "is_active" are deliberately not mass assignable.
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = ['role' => 'customer', 'is_active' => true];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function shop(): HasOne
    {
        return $this->hasOne(Shop::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Editors and admins manage everything in the admin panel. */
    public function isStaff(): bool
    {
        return $this->is_active && in_array($this->role, ['editor', 'admin'], true);
    }

    /** Writers can sign in too, but only to work on their own articles. */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isStaff() || ($this->is_active && $this->role === 'writer');
    }
}
