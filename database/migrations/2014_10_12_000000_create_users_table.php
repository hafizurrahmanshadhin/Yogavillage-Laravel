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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_one_uploaded')->default(true);
            $table->boolean('is_free_button_click')->default(false);
            $table->boolean('tap_button')->default(false);
            $table->string('name');
            $table->string('email')->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('number')->nullable();
            $table->string('address')->nullable();
            $table->string('lat')->nullable();
            $table->string('long')->nullable();
            $table->enum('gender', ['male', 'female', 'others'])->nullable();
            $table->enum('role', ['admin', 'user'])->default('user');
            $table->string('avatar')->nullable();
            $table->string('provider')->nullable(); // Field to store social provider name (e.g., 'google', 'facebook')
            $table->string('provider_id')->nullable(); // Field to store the unique ID from the social provider
            $table->boolean('agree_to_terms')->default(false); // Field to store agreement to terms
            $table->timestamp('offline_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
