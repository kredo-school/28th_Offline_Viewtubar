<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'ゲーム', 'slug' => 'game', 'sort_order' => 1],
            ['name' => 'バラエティー', 'slug' => 'variety', 'sort_order' => 2],
            ['name' => '音楽', 'slug' => 'music', 'sort_order' => 3],
            ['name' => '教育', 'slug' => 'education', 'sort_order' => 4],
            ['name' => '旅・観光', 'slug' => 'travel', 'sort_order' => 5],
            ['name' => 'スポーツ', 'slug' => 'sports', 'sort_order' => 6],
            ['name' => '食・グルメ', 'slug' => 'gourmet', 'sort_order' => 7],
            ['name' => '動物', 'slug' => 'animal', 'sort_order' => 8],
            ['name' => 'アート', 'slug' => 'art', 'sort_order' => 9],
            ['name' => '金融', 'slug' => 'finance', 'sort_order' => 10],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                [
                    'slug' => $category['slug'],
                    'sort_order' => $category['sort_order'],
                ]
            );
        }
    }
}