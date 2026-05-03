<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appeal extends Model
{
   protected $fillable = [
        'full_name',
        'guardian_name',
        'mobile',
        'nid',
        'family_members',

        'district',
        'upazila',
        'union',
        'village',
        'disaster_type',
        'disaster_date',

        'assistance',
        'description',
        'images',
        'status',
    ];

    protected $casts = [
        'assistance' => 'array',
        'images'     => 'array',
    ];
}
