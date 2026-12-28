@extends('layout')
@section('title', ucfirst($slug))
@section('content')
<h1>{{ ucfirst($slug) }}</h1>
<div class="feed">{!! \App\Support\Content::markdown($body) !!}</div>
@endsection
