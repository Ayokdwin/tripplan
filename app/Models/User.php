<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const PERAN_ADMIN = 'admin';
    public const PERAN_PENGGUNA = 'pengguna';

    protected $fillable = ['name', 'email', 'password', 'peran'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->peran === self::PERAN_ADMIN;
    }

    public function perjalanan(): HasMany
    {
        return $this->hasMany(Perjalanan::class);
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
