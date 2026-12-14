<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // テーブル名が categories 以外の場合は指定（categories なら省略可）
    protected $table = 'category';

    // 実際のテーブルのカラム名に合わせて調整してください
    protected $fillable = [
        'name',
        'slug',
        'sort_order',
    ];

    // このカテゴリに紐づくクリエイター一覧を取得する場合
    public function creatorProfiles()
    {
        return $this->hasMany(CreatorProfile::class);
    }
}