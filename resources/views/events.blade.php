@extends('layout')
@section('title', 'Events')
@section('description', 'Upcoming and past live shows and club nights organized by Inåt Bakåt.')
@push('head')
@foreach ($upcoming as $event)
<script type="application/ld+json">{!! json_encode(array_filter([
    '@context' => 'https://schema.org', '@type' => 'MusicEvent', 'name' => $event->title,
    'startDate' => $event->starts_on->toDateString(),
    'location' => $event->venue ? ['@type' => 'Place', 'name' => $event->venue, 'address' => $event->venue] : null,
    'image' => $event->image ? url('/storage/'.$event->image) : null,
    'url' => route('events').'#e'.$event->id,
]), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach
@endpush
@section('content')
<h1>Events</h1>
@if ($upcoming->isNotEmpty())
    <h2>Upcoming</h2>
    @foreach ($upcoming as $event) @include('event') @endforeach
@endif
<h2>Past</h2>
@forelse ($past as $event) @include('event') @empty <p>Nothing here yet.</p> @endforelse
@endsection
