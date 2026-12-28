<article class="card release">
    @if ($release->image)<img {!! \App\Support\Image::attrs($release->image) !!} alt="Cover of {{ $release->title }}" loading="lazy">@endif
    <h3>{{ $release->title }}</h3>
    <time datetime="{{ $release->released_on->toDateString() }}">{{ $release->released_on->format('j M Y') }}</time>
    {!! \App\Support\Content::markdown($release->body) !!}
    @if ($release->bandcamp)
        <iframe title="Listen to {{ $release->title }} on Bandcamp" loading="lazy"
            src="https://bandcamp.com/EmbeddedPlayer/{{ $release->bandcamp }}/size=large/bgcol=ffffff/linkcol=333333/artwork=none/transparent=true/"></iframe>
    @endif
</article>
