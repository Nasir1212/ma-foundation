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
        Schema::create('us_mfs_payment_confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->constrained()->onDelete('cascade');
        
        $table->string('method'); // venmo, zelle, bank, etc.
        $table->string('transaction_id')->unique(); // ইউনিক আইডি
        $table->string('sender_info'); // Email/Username/Phone
        $table->string('payment_proof')->nullable(); // ইমেজের পাথ
        $table->text('note')->nullable(); // এক্সট্রা নোট
        
        // ভেরিফিকেশন স্ট্যাটাস
        $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('us_mfs_payment_confirmations');
    }
};
