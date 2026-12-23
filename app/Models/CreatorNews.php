<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreatorNews extends Model
{
    protected $table = 'creator_news';

    protected $fillable = [
        'user_id',
        'published_on',
        'body',
    ];

    protected $casts = [
        'published_on' => 'date',
    ];
}