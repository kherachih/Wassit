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
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('wilaya')->nullable();
            $table->boolean('is_active')->default(true);
            
            // Relationships for team hierarchy
            $table->unsignedBigInteger('client_id')->nullable();
            $table->unsignedBigInteger('preseller_id')->nullable();
            $table->unsignedBigInteger('supervisor_id')->nullable();
            
            // Live Driver/Livreur Tracking fields
            $table->string('driver_status')->nullable(); // En route, Déviation, En pause
            $table->double('lat')->nullable();
            $table->double('lng')->nullable();
            $table->string('current_stop')->nullable();
            $table->timestamp('last_seen')->nullable();
            $table->boolean('is_on_route')->default(true);
            $table->integer('progress')->default(0);
            
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('preseller_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('supervisor_id')->references('id')->on('users')->onDelete('set null');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
