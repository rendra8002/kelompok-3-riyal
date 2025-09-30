<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // ⬅ penting
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{

    protected $table = 'users';

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected static function booted()
    {
        static::deleting(function ($user) {
            if ($user->role === 'superadmin') {
                throw new \Exception("Superadmin tidak bisa dihapus");
            }
        });

        static::updating(function ($user) {
            if ($user->role === 'superadmin') {
                $user->status = 'active'; // Pastikan selalu aktif
            }
        });
    }
}
