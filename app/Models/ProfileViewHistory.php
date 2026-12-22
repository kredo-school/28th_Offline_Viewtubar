<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileViewHistory extends Model
{
    protected $fillable = [
        'user_id',
        'creator_user_id',
        'viewed_at',
    ];

    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
        ];
    }
}
