<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'role',
        'store',
        'store_password',
    ];

    protected $hidden = [
        'store_password',
        'remember_token',
    ];

    // Override default password field for Sanctum (we use store_password)
    public function getAuthPassword()
    {
        return $this->store_password;
    }
}
