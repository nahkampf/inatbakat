<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $guarded = []; // only ever filled with validated data

    public function releases()
    {
        return $this->hasMany(Release::class)->orderByDesc('released_on');
    }
}
