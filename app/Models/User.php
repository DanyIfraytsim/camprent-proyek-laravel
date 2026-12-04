<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * MATERI 10 - Model. Menggantikan model User bawaan (tambah phone, address, role).
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'address', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // password otomatis di-hash saat di-assign (tidak pernah disimpan sebagai teks biasa)
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    /** KF-03: halaman tujuan sesuai peran. */
    public function homeRoute(): string
    {
        return $this->isAdmin() ? route('admin.dashboard') : route('rentals.index');
    }
}
