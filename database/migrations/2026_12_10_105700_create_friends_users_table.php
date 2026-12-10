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
        Schema::create('friends_users', function (Blueprint $table) {
            $table->id();
            //кто подписывается
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            //на кого подписываются
            $table->foreignId('friend_id')->constrained('users')->cascadeOnDelete();
            //статус подписки (subscribed или partner)
            $table->string('status')->default('subscribed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('friends_users');
    }
};