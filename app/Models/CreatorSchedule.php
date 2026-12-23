<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreatorSchedule extends Model
{
    protected $table = 'creator_schedules';

    protected $fillable = [
        'user_id',
        'scheduled_on',
        'label',
    ];

    protected $casts = [
        'scheduled_on' => 'date',
    ];
}