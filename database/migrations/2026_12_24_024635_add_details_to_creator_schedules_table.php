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
        // 外部キーが使える user_id 単独のインデックスを先に追加
        Schema::table('creator_schedules', function (Blueprint $table) {
            $table->index('user_id', 'creator_schedules_user_id_index');
        });

        Schema::table('creator_schedules', function (Blueprint $table) {
            $table->dropUnique('creator_schedules_user_id_scheduled_on_unique');
            $table->string('type', 30)->default('other');
            $table->time('scheduled_time')->nullable();
            $table->text('description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('creator_schedules', function (Blueprint $table) {
            $table->dropColumn(['type', 'scheduled_time', 'description']);

            $table->unique(['user_id', 'scheduled_on']);
        });
    }
};
