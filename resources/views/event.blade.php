<article class="card event" id="e{{ $event->id }}">
    @if ($event->image)<a href="/storage/{{ $event->image }}"><img {!! \App\Support\Image::attrs($event->image) !!} alt="Flyer for {{ $event->title }}" loading="lazy"></a>@endif
    <div>
        <h3>{{ $event->title }}</h3>
        <p><time datetime="{{ $event->starts_on->toDateString() }}">{{ $event->starts_on->format('l j F Y') }}</time>@if ($event->venue) · {{ $event->venue }}@endif</p>
        @if ($event->lineup)<p class="lineup">{!! nl2br(e($event->lineup)) !!}</p>@endif
        {!! \App\Support\Content::markdown($event->body) !!}
    </div>
</article>
