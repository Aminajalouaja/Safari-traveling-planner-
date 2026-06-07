<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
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
            'password'          => 'hashed',
        ];
    }

    // ---- Relations ----
    public function voyages()
    {
        return $this->hasMany(Voyage::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function notifications_custom()
    {
        return $this->hasMany(NotificationCustom::class);
    }

    // ---- Helpers ----
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}