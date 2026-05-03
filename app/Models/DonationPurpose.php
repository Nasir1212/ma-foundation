<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationPurpose extends Model
{
    protected $fillable = [
        'purpose_name'
    ];
    protected function purposeName(): Attribute
{
    return Attribute::make(
        set: fn (string $value) => trim($value),
    );
}
}
