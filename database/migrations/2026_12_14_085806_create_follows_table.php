<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('follows', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('follower_id');  // フォローする人（users.id）
            $table->unsignedBigInteger('following_id'); // フォローされる人（users.id）
            $table->timestamps();

            // 同じ組み合わせの重複フォローを防止
            $table->unique(['follower_id', 'following_id']);

            // 検索・判定を高速化するためのインデックス
            $table->index('follower_id');
            $table->index('following_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('follows');
    }
};
