<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Admin · Inåt Bakåt</title>
<link rel="stylesheet" href="/site.css?v={{ filemtime(public_path('site.css')) }}">
@stack('head')
</head>
<body class="admin">
@auth
<header>
    <nav aria-label="Admin">
        <a href="{{ route('admin.home') }}">Requests</a>
        @foreach (['news', 'artists', 'releases', 'products', 'events', 'pages'] as $t)<a href="{{ route('admin.index', $t) }}">{{ ucfirst($t) }}</a>@endforeach
        <a href="{{ route('home') }}">View site</a>
    </nav>
    <form method="post" action="{{ route('admin.logout') }}">@csrf<button>Log out</button></form>
</header>
@endauth
<main>
    @if (session('status')) <p class="notice" role="status">{{ session('status') }}</p> @endif
    @if ($errors->any()) <div class="notice error" role="alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div> @endif
    @yield('content')
</main>
</body>
</html>
