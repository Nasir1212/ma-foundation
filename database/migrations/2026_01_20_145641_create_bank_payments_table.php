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
        Schema::create('bank_payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('donation_id')->constrained()->onDelete('cascade');
        $table->string('sender_bank');
        $table->string('sender_account');
        $table->string('transaction_id')->unique();
        $table->decimal('amount', 15, 2);
        $table->string('receipt_path')->nullable(); // For image/pdf proof
        $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
        $table->text('admin_note')->nullable(); // If admin wants to leave a message
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_payments');
    }
};
