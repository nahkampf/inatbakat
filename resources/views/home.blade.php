@extends('layout')
@section('content')
<h1 class="sr">News</h1>
<div class="feed">
@forelse ($posts as $post)
    <article class="card">
        @if ($post->image)<img {!! \App\Support\Image::attrs($post->image) !!} alt="" @if (! $loop->first) loading="lazy" @endif>@endif
        <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j M Y') }}</time>
        {!! \App\Support\Content::markdown($post->body) !!}
    </article>
@empty
    <p>Nothing here yet.</p>
@endforelse
</div>
{{ $posts->links('pager') }}
@endsection
