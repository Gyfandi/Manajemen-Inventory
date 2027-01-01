<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Sekretaris dan owner punya kolom status di tabel profil masing-masing.
    public function isActive(): bool
    {
        $profile = match ($this->role) {
            'sekretaris' => Secretary::where('user_id', $this->id)->first(),
            'owner' => Owner::where('user_id', $this->id)->first(),
            default => null,
        };

        return $profile?->status !== 'nonaktif';
    }
}
