<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;




class User extends Authenticatable
{
    
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'address', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            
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

    
    public function isEmployee(): bool
    {
        return $this->role === Role::Employee;
    }

    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isEmployee();
    }

    public function homeRoute(): string
    {
        return $this->isStaff() ? route('admin.dashboard') : route('rentals.index');
    }
}
