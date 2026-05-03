<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'job_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'resume',
        'cover_letter',
    ];

    public function job()
    {
        return $this->belongsTo(Career::class, 'job_id');
    }

}
