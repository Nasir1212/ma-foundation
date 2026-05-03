<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
     
        'title','slug','excerpt','content','image','category','published_at', 'status'
    ];

    public function cat()
{
    return $this->belongsTo(Category::class,'category');
}

    protected $casts = [
        'published_at' => 'date', // or 'datetime'
        'status' => 'boolean',
    ];
}
