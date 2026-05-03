<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class UsMfsPaymentConfirmation extends Model
{
   use HasFactory;

    // টেবিলের নাম যদি মডেল নামের সাথে হুবহু না মিলে তবে এটি উল্লেখ করা ভালো
    protected $table = 'us_mfs_payment_confirmations';

    protected $fillable = [
        'donation_id',
        'method',
        'transaction_id',
        'sender_info',
        'payment_proof',
        'note',
        'status'
    ];

    /**
     * ডোনেশন মডেলের সাথে রিলেশন (BelongsTo)
     */
    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}
