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
       Schema::create('donation_purposes', function (Blueprint $table) {
        $table->id();
        $table->string('purpose_name'); // এখানে শুধু নাম থাকবে (বাংলায় লিখলে বাংলা, ইংলিশে লিখলে ইংলিশ)
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donation_purposes');
    }
};
