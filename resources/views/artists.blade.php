@extends('layout')
@section('title', 'Artists')
@section('content')
<h1>Artists</h1>
<div class="grid">
@forelse ($artists as $artist)
    <a class="card" href="{{ route('artist', $artist->slug) }}">
        @if ($artist->image)<img class="square" {!! \App\Support\Image::attrs($artist->image) !!} alt="" loading="lazy">@endif
        <h2>{{ $artist->name }}</h2>
    </a>
@empty
    <p>Nothing here yet.</p>
@endforelse
</div>
@if ($compilations->isNotEmpty())
    <h2>Compilations</h2>
    <div class="grid wide">@foreach ($compilations as $release) @include('release') @endforeach</div>
@endif
@endsection
