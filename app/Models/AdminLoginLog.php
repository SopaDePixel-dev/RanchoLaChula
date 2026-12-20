<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminLoginLog extends Model
{
    protected $fillable = [
        'admin_user_id', 'username', 'name', 'ip', 'user_agent', 'successful',
    ];

    protected $casts = [
        'successful' => 'boolean',
    ];

    public function adminUser()
    {
        return $this->belongsTo(AdminUser::class);
    }
}
