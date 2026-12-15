<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class CreatorProfile extends Model{
    public const TYPE_SOLO = 'solo';
    public const TYPE_GROUP = 'group';

    protected $fillable = [
        'user_id',
        'category_id',
        'account_name',
        'creator_type',
        'design_theme',
        'bio',
        'avatar',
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

    public function isSolo(): bool
    {
        return $this->creator_type === self::TYPE_SOLO;
    }

    public function isGroup(): bool
    {
        return $this->creator_type === self::TYPE_GROUP;
    }
}
