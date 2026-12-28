<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $guarded = []; // only ever filled with validated data

    protected $casts = ['published_at' => 'datetime'];
}
