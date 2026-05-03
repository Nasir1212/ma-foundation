<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\DonationPurpose;
class Donation extends Model
{
    protected $fillable = [
        'type', 'frequency', 'currency', 'purpose_id', 'amount', 'is_anonymous', 
        'instructions', 'first_name', 'last_name', 'email', 
        'address', 'city', 'state', 'zip', 'country', 
        'phone', 'payment_method', 'status'
    ];

    public function purpose(): BelongsTo
    {
        return $this->belongsTo(DonationPurpose::class, 'purpose_id');
    }

    /**
     * ব্যাংক পেমেন্ট ডিটেইলস পাওয়ার জন্য রিলেশন (শো ফাংশনের জন্য প্রয়োজন)
     */
    public function bankPayment(): HasOne
    {
        return $this->hasOne(BankPayment::class, 'donation_id');
    }


public function mfsPayment(): HasOne
{
    return $this->hasOne(UsMfsPaymentConfirmation::class, 'donation_id');
}
}
