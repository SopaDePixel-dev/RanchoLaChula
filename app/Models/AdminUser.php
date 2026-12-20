<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminUser extends Model
{
    protected $fillable = [
        'name', 'email', 'username', 'password', 'role', 'active', 'last_login_at', 'password_updated_at',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'active' => 'boolean',
        'last_login_at' => 'datetime',
        'password_updated_at' => 'datetime',
    ];
}
