<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExchangeRate extends Model
{
    use HasFactory;

    protected $fillable = ['base_code', 'rates'];
  
    protected $casts = [
        'rates' => 'array',
    ];
}
