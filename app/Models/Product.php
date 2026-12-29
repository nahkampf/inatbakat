<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = []; // only ever filled with validated data

    public const CATEGORIES = ['inat' => 'Inåt Bakåt', 'utat' => 'Utåt Neråt', 'merch' => 'Merch'];

    protected $casts = ['released_on' => 'date', 'sold_out' => 'boolean'];

    /** Shop order: positioned items first (1, 2, 3 …), the rest newest release first. */
    public static function shopOrder()
    {
        return static::with('release')->orderBy('name')->get()
            ->sortByDesc(fn (self $p) => $p->date()?->toDateString() ?? '')
            ->sortBy(fn (self $p) => $p->position ?? PHP_INT_MAX)
            ->values();
    }

    public function release()
    {
        return $this->belongsTo(Release::class);
    }

    public function sizeList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->sizes)), 'strlen'));
    }

    // A product linked to a release borrows its cover and date unless it has its own.
    public function cover(): ?string
    {
        return $this->image ?? $this->release?->image;
    }

    public function date()
    {
        return $this->released_on ?? $this->release?->released_on;
    }
}
