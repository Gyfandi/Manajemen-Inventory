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

    // Sistem harus selalu punya minimal satu owner aktif.
    public function isOwnerAktifTerakhir(): bool
    {
        return $this->role === 'owner'
            && Owner::where('status', 'aktif')->where('user_id', '!=', $this->id)->doesntExist();
    }

    // Akun yang pernah mencatat transaksi dipertahankan agar riwayat laporan tetap utuh.
    public function punyaTransaksi(): bool
    {
        return MaterialMasuk::where('user_id', $this->id)->exists()
            || MaterialKeluar::where('user_id', $this->id)->exists();
    }

    // Samakan tabel profil (sekretaris/owner) dengan role akun.
    public function sinkronProfil(): void
    {
        foreach (['sekretaris' => Secretary::class, 'owner' => Owner::class] as $role => $model) {
            if ($this->role !== $role) {
                $model::where('user_id', $this->id)->delete();
                continue;
            }

            $model::updateOrCreate(['user_id' => $this->id], [
                'nama' => $this->name,
                'username' => $this->username,
                'email' => $this->email,
                'password' => $this->password,
            ]);
        }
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
