<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('creator_profiles', function (Blueprint $table) {
            $table->string('design_theme', 30)->nullable()->after('creator_type');
            $table->string('avatar')->nullable()->after('bio');
            $table->string('hero_image')->nullable()->after('avatar');

            $table->string('featured_video_url')->nullable()->after('hero_image');
            $table->string('featured_video_url_2')->nullable()->after('featured_video_url');
            $table->string('featured_video_url_3')->nullable()->after('featured_video_url_2');

            $table->string('youtube_url')->nullable()->after('featured_video_url_3');
            $table->string('x_url')->nullable()->after('youtube_url');
            $table->string('instagram_url')->nullable()->after('x_url');
        });
    }

    public function down(): void
    {
        Schema::table('creator_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'design_theme',
                'avatar',
                'hero_image',
                'featured_video_url',
                'featured_video_url_2',
                'featured_video_url_3',
                'youtube_url',
                'x_url',
                'instagram_url',
            ]);
        });
    }
};