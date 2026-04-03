<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            // Хэрэглэгчтэй холбох
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Мессежийн текст
            $table->text('text');
            // Хэн бичсэн бэ (1=User, 0=AI)
            $table->boolean('is_user')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
