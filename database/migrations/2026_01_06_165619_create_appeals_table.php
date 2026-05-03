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
       Schema::create('appeals', function (Blueprint $table) {
    $table->id();

    $table->string('full_name');
    $table->string('guardian_name')->nullable();
    $table->string('mobile');
    $table->string('nid')->nullable();
    $table->integer('family_members');

    $table->string('district');
    $table->string('upazila');
    $table->string('union');
    $table->string('village');

    $table->string('disaster_type');
    $table->date('disaster_date');

    $table->json('assistance')->nullable();
    $table->text('description');

    $table->json('images')->nullable();
    $table->string('status')->default('pending');

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appeals');
    }
};
