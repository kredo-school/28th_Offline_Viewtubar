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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sender_id');              // 送信者（users.id）
            $table->unsignedBigInteger('receiver_id')->nullable();  // 宛先（users.id／一斉送信なら null も許容）
            $table->boolean('is_broadcast')->default(false);      // 一斉送信フラグ（admin からの一斉送信向け）
            $table->text('body');                                 // メッセージ本文
            $table->timestamp('read_at')->nullable();             // 既読日時（未読なら null）
            $table->timestamps();

            $table->index('sender_id');
            $table->index('receiver_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
