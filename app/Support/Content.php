<?php

namespace App\Support;

use App\Models;

/** What the admin can edit. Add a field here (plus a migration) and the forms follow. */
class Content
{
    private const IMAGE = 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:10240|dimensions:max_width=6000,max_height=6000';

    public static function get(string $type): array
    {
        $image = ['Image', 'image', self::IMAGE];
        $body = ['Text (Markdown)', 'textarea', 'nullable|string|max:20000'];

        $def = match ($type) {
            'news' => ['model' => Models\Post::class, 'title' => 'body', 'order' => 'published_at', 'fields' => [
                'published_at' => ['Publish at (a future time schedules the post)', 'datetime-local', 'required|date'],
                'image' => $image,
                'body' => ['Text (Markdown)', 'textarea', 'required|string|max:20000'],
            ]],
            'artists' => ['model' => Models\Artist::class, 'title' => 'name', 'order' => 'name', 'fields' => [
                'name' => ['Name', 'text', 'required|string|max:150'],
                'image' => $image,
                'link' => ['Link (website or Bandcamp)', 'url', 'nullable|url:http,https|max:255'],
                'bio' => $body,
            ]],
            'releases' => ['model' => Models\Release::class, 'title' => 'title', 'order' => 'released_on', 'fields' => [
                'title' => ['Title', 'text', 'required|string|max:150'],
                'artist_id' => ['Artist (empty = compilation)', 'select', 'nullable|exists:artists,id',
                    fn () => Models\Artist::orderBy('name')->pluck('name', 'id')->all()],
                'released_on' => ['Release date', 'date', 'required|date'],
                'image' => $image,
                'bandcamp' => ['Bandcamp embed code (Share / Embed on Bandcamp, paste all of it)', 'bandcamp',
                    ['nullable', 'string', 'max:2000', 'regex:/(album|track)=\d+/']],
                'body' => $body,
            ]],
            'products' => ['model' => Models\Product::class, 'title' => 'name', 'order' => 'created_at', 'fields' => [
                'name' => ['Name', 'text', 'required|string|max:150'],
                'category' => ['Category', 'select', 'required|in:'.implode(',', array_keys(Models\Product::CATEGORIES)),
                    fn () => Models\Product::CATEGORIES],
                'position' => ['Position in its category (1 = first, empty = by release date)', 'number', 'nullable|integer|min:1|max:9999'],
                'price' => ['Price in SEK (without shipping)', 'number', 'nullable|integer|min:0|max:100000'],
                'sizes' => ['Sizes, comma separated (e.g. S,M,L)', 'text', 'nullable|string|max:100'],
                'sold_out' => ['Sold out', 'checkbox', 'nullable'],
                'release_id' => ['Release (borrows its cover and date)', 'select', 'nullable|exists:releases,id',
                    fn () => Models\Release::orderByDesc('released_on')->pluck('title', 'id')->all()],
                'released_on' => ['Release date (only if different)', 'date', 'nullable|date'],
                'image' => $image,
                'body' => $body,
            ]],
            'events' => ['model' => Models\Event::class, 'title' => 'title', 'order' => 'starts_on', 'fields' => [
                'title' => ['Title', 'text', 'required|string|max:150'],
                'starts_on' => ['Date', 'date', 'required|date'],
                'venue' => ['Venue, city', 'text', 'nullable|string|max:150'],
                'image' => ['Flyer', 'image', self::IMAGE],
                'lineup' => ['Artists / DJs (one per line)', 'textarea', 'nullable|string|max:2000'],
                'body' => $body,
            ]],
            'pages' => ['model' => Models\Text::class, 'title' => 'slug', 'order' => 'slug', 'fixed' => true, 'fields' => [
                'body' => ['Text (Markdown)', 'textarea', 'required|string|max:20000'],
            ]],
            default => abort(404),
        };

        return $def + ['fixed' => false];
    }

    /** Keep only "album=123" / "track=123" from whatever was pasted. */
    public static function bandcampId(?string $embed): ?string
    {
        return preg_match('/(album|track)=(\d+)/', (string) $embed, $m) ? "$m[1]=$m[2]" : null;
    }

    public static function markdown(?string $text): string
    {
        return str((string) $text)->markdown(['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }
}
