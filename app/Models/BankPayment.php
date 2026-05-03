<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankPayment extends Model
{
    use HasFactory;
   protected $fillable = [
        'donation_id',
        'sender_bank',
        'sender_account',
        'transaction_id',
        'amount',
        'receipt_path',
        'status',
        'admin_note'
    ];

    // Relationship with Donation model
    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}
