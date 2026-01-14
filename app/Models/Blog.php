<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'heading',
        'image',
        'video_url',
        'description'
    ];
}
