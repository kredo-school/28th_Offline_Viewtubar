<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileVisit extends Model
{
    protected $fillable = [
        'profile_user_id',
        'visitor_user_id',
        'visitor_role',
        'visitor_key',
        'visited_at',
    ];

    protected function casts(): array
    {
        return [
            'visited_at' => 'datetime',
        ];
    }
}