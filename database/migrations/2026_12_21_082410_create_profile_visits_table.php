<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('visitor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('visitor_role', 30)->default('未ログイン');
            $table->string('visitor_key', 128);
            $table->timestamp('visited_at')->useCurrent()->index();
            $table->timestamps();

            $table->unique(['profile_user_id', 'visitor_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_visits');
    }
};