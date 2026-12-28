<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Release extends Model
{
    protected $guarded = []; // only ever filled with validated data

    protected $casts = ['released_on' => 'date'];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }
}
