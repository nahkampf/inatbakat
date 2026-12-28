@php($title = trim($__env->yieldContent('title')))
@php($description = trim($__env->yieldContent('description')) ?: 'Inåt Bakåt: record label and live show organizer from Gothenburg, Sweden.')
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{!! $title ? $title.' · ' : '' !!}Inåt Bakåt</title>
<meta name="description" content="{!! $description !!}">
<link rel="canonical" href="{{ request()->integer('page') > 1 ? request()->fullUrlWithQuery([]) : url()->current() }}">
<meta property="og:site_name" content="Inåt Bakåt">
<meta property="og:title" content="{!! $title ?: 'Inåt Bakåt' !!}">
<meta property="og:description" content="{!! $description !!}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image', url('/logo.jpg'))">
<link rel="icon" href="/favicon.ico">
<link rel="stylesheet" href="/site.css?v={{ filemtime(public_path('site.css')) }}">
@stack('head')
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header>
    <a class="logo" href="{{ route('home') }}"><img src="/logo.jpg" width="975" height="180" alt="Inåt Bakåt Records"></a>
    <nav aria-label="Main">
        @foreach (['home' => 'News', 'artists' => 'Artists', 'shop' => 'Shop', 'events' => 'Events', 'about' => 'About', 'contact' => 'Contact'] as $route => $label)
            <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
        <a href="{{ route('cart') }}" rel="nofollow">Cart ({{ array_sum(session('cart', [])) }})</a>
    </nav>
</header>
<main id="main">
    @if (session('status')) <p class="notice" role="status">{{ session('status') }}</p> @endif
    @if ($errors->any()) <div class="notice error" role="alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div> @endif
    @yield('content')
</main>
<footer>No profit, no borders, no sleep, no orders.</footer>
</body>
</html>
