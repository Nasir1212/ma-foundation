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
       
        Schema::create('volunteers', function (Blueprint $table) {
    $table->id();
    $table->string('first_name');
    $table->string('last_name');
    $table->string('phone');
    $table->string('email');

    $table->string('birth_month');
    $table->string('birth_day');
    $table->string('birth_year');

    $table->text('address_1');
    $table->text('address_2')->nullable();
    $table->string('city');
    $table->string('state');
    $table->string('zip');

    $table->string('emergency_first_name');
    $table->string('emergency_last_name');
    $table->string('emergency_phone');
    $table->string('relationship');

    $table->json('roles')->nullable();
    $table->text('notes')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volunteers');
    }
};
