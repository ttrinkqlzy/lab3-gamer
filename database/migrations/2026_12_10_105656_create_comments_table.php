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
            //связь с товаром (основным объектом)
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            //связь с пользователем который оставил комментарий
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('text');
            //для мягкого удаления комментариев
            $table->softDeletes();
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