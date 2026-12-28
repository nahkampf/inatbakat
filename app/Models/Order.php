<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = []; // only ever filled with validated data

    protected $casts = ['items' => 'array', 'mailed_at' => 'datetime'];
}
