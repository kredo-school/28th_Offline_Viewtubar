<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class CreatorProfile extends Model
{
    protected $table = 'creator_profiles';

    protected $fillable = [
        'user_id',
        'category_id',
        'account_name',
        'bio',
        'hero_image',
        'featured_video_url',
        'featured_video_url_2',
        'featured_video_url_3',
        'youtube_url',
        'x_url',
        'instagram_url',
        'access_count',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}