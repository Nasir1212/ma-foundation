<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
     protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',

        'birth_month',
        'birth_day',
        'birth_year',

        'address_1',
        'address_2',
        'city',
        'state',
        'zip',

        'emergency_first_name',
        'emergency_last_name',
        'emergency_phone',
        'relationship',

        'roles',
        'notes',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'roles' => 'array', // JSON <-> Array automatic
    ];
}
