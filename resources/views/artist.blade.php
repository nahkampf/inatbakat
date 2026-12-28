@extends('layout')
@section('title', $artist->name)
@section('description', \Illuminate\Support\Str::limit(strip_tags(\App\Support\Content::markdown($artist->bio)), 155))
@if ($artist->image) @section('og_image', url('/storage/'.$artist->image)) @endif
@section('content')
<h1>{{ $artist->name }}</h1>
<div class="feed">
    @if ($artist->image)<img {!! \App\Support\Image::attrs($artist->image) !!} alt="{{ $artist->name }}">@endif
    {!! \App\Support\Content::markdown($artist->bio) !!}
    @if ($artist->link)<p><a href="{{ $artist->link }}" rel="noopener">{{ parse_url($artist->link, PHP_URL_HOST) }} ↗</a></p>@endif
</div>
@if ($artist->releases->isNotEmpty())
    <h2>Releases</h2>
    <div class="grid wide">@foreach ($artist->releases as $release) @include('release') @endforeach</div>
@endif
@endsection
