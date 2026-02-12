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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->text('body'); // نص الكومنت
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // صاحب الكومنت
            $table->foreignId('post_id')->constrained()->onDelete('cascade'); // البوست اللي عليه الكومنت
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
