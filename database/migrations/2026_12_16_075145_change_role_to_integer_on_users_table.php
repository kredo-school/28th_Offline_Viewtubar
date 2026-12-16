<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. 既存データの文字列を数値へ変換
        DB::table('users')
            ->where('role', 'admin')
            ->orWhere('role', '1')
            ->update(['role' => '1']);

        DB::table('users')
            ->where('role', 'youtuber')
            ->orWhere('role', '2')
            ->update(['role' => '2']);

        // 2. role カラムを数値型（1=Admin, 2=YouTuber）に変更
        // ※ doctrine/dbal が不要な Laravel 10+ の change() 構文例
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('role')->default(2)->change();
        });
    }

    public function down(): void
    {
        // ロールバック時の戻し処理（必要に応じて調整）
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('youtuber')->change();
        });

        DB::table('users')
            ->where('role', 1)
            ->update(['role' => 'admin']);

        DB::table('users')
            ->where('role', 2)
            ->update(['role' => 'youtuber']);
    }
};