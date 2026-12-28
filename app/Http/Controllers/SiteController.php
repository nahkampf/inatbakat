<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Event;
use App\Models\Post;
use App\Models\Product;
use App\Models\Release;
use App\Models\Text;

class SiteController extends Controller
{
    public function home()
    {
        return view('home', ['posts' => Post::where('published_at', '<=', now())
            ->orderByDesc('published_at')->orderByDesc('id')->simplePaginate(10)]);
    }

    public function artists()
    {
        return view('artists', [
            'artists' => Artist::orderBy('name')->get(),
            'compilations' => Release::whereNull('artist_id')->orderByDesc('released_on')->get(),
        ]);
    }

    public function artist(Artist $artist)
    {
        return view('artist', ['artist' => $artist->load('releases')]);
    }

    public function shop()
    {
        $products = Product::with('release')->orderBy('name')->get()
            ->sortByDesc(fn (Product $p) => $p->date()?->toDateString() ?? '')
            ->groupBy('category');

        return view('shop.index', ['products' => $products]);
    }

    public function events()
    {
        return view('events', [
            'upcoming' => Event::where('starts_on', '>=', Event::cutoff())->orderBy('starts_on')->get(),
            'past' => Event::where('starts_on', '<', Event::cutoff())->orderByDesc('starts_on')->get(),
        ]);
    }

    public function text(string $slug)
    {
        return view('text', ['slug' => $slug, 'body' => Text::where('slug', $slug)->value('body')]);
    }

    public function sitemap()
    {
        $urls = collect(['home', 'artists', 'shop', 'events', 'about', 'contact'])->map(fn ($n) => route($n))
            ->merge(Artist::pluck('slug')->map(fn ($s) => route('artist', $s)));

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /cart\n\nSitemap: ".url('/sitemap.xml')."\n")
            ->header('Content-Type', 'text/plain');
    }
}
