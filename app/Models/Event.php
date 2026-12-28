<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $guarded = []; // only ever filled with validated data

    protected $casts = ['starts_on' => 'date'];

    // A show stays "upcoming" through the night, until 06:00 the next morning.
    public static function cutoff(): string
    {
        return now()->subHours(6)->toDateString();
    }
}
