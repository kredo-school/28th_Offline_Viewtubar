<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // テーブル名が複数形(categories)ではなく単数形(category)のため必須
    protected $table = 'category';

    protected $fillable = [
        'name',
        'slug',
        'sort_order',
    ];
}