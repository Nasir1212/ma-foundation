<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
  protected $fillable = [
        'title','badge','location',
        'event_date','type',
        'description','image'
    ];

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    protected $casts = [
        'event_date' => 'date',
    ];
}
