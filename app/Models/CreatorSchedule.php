<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreatorSchedule extends Model
{
    protected $table = 'creator_schedules';

    protected $fillable = [
        'user_id',
        'scheduled_on',
        'type',
        'label',
        'scheduled_time',
        'description',
    ];

    protected $casts = [
        'scheduled_on' => 'date',
    ];
}