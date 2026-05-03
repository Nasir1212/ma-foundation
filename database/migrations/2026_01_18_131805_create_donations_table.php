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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
        $table->string('type')->nullable(); // one-time or recurring
        $table->string('frequency')->nullable(); // monthly, yearly, etc.
        $table->string('currency', 10)->nullable();
        $table->decimal('amount', 15, 2)->nullable();
        $table->boolean('is_anonymous')->default(false);
        $table->text('instructions')->nullable();
        $table->string('first_name')->nullable();
        $table->string('last_name')->nullable();
        $table->string('email')->nullable();
        $table->string('address')->nullable();
        $table->string('city')->nullable();
        $table->string('state')->nullable();
        $table->string('zip')->nullable();
        $table->string('country')->nullable();
        $table->string('phone')->nullable();
        $table->string('payment_method')->nullable();
        $table->string('status')->default('pending'); // pending, completed, failed
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
