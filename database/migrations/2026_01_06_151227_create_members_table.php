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
        Schema::create('members', function (Blueprint $table) {
    $table->id();

    $table->string('name');
    $table->string('email');
    $table->string('phone');
    $table->string('profession')->nullable();
    $table->text('address');
    $table->text('reason')->nullable();

    $table->string('status')->default('pending'); // pending / approved

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
