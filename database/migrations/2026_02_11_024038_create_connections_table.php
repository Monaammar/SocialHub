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
    Schema::create('connections', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // الشخص اللي بعت الطلب
        $table->foreignId('friend_id')->constrained('users')->onDelete('cascade'); // الشخص اللي استلم الطلب
        $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending'); // حالة الطلب
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connections');
    }
};
