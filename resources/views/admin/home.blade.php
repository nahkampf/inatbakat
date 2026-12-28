@extends('admin.layout')
@section('content')
<h1>Order requests</h1>
@forelse ($orders as $order)
    <article class="card">
        <h2>#{{ $order->id }} {{ $order->name }}</h2>
        <p>{{ $order->created_at->format('Y-m-d H:i') }} · <a href="mailto:{{ $order->email }}">{{ $order->email }}</a></p>
        <p>{!! nl2br(e($order->address)) !!}</p>
        <ul>@foreach ($order->items as $item)<li>{{ $item['qty'] }} × {{ $item['name'] }} {{ $item['size'] ? '('.$item['size'].')' : '' }} {{ $item['price'] !== null ? '· '.$item['price'] * $item['qty'].' SEK' : '' }}</li>@endforeach</ul>
        @unless ($order->mailed_at)<p class="notice error">The email to you failed. This is the only copy.</p>@endunless
        <form method="post" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('Delete this request?')">@csrf @method('DELETE')<button>Delete</button></form>
    </article>
@empty
    <p>No requests yet.</p>
@endforelse
@endsection
