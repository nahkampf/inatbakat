@extends('layout')
@section('title', 'Cart')
@push('head')<script type="module" src="/vendor/altcha.min.js"></script>@endpush
@section('content')
<h1>Cart</h1>
@if (! $lines)
    <p>Your cart is empty. <a href="{{ route('shop') }}">Go to the shop</a>.</p>
@else
    <form method="post" action="{{ route('cart.update') }}" class="feed">
        @csrf @method('PATCH')
        <table>
            <thead><tr><th>Item</th><th>Qty</th><th>Price</th></tr></thead>
            <tbody>
            @foreach ($lines as $key => $line)
                <tr>
                    <td>{{ $line['product']->name }} {{ $line['size'] ? '('.$line['size'].')' : '' }}</td>
                    <td><input type="number" name="qty[{{ $key }}]" value="{{ $line['qty'] }}" min="0" max="20" onchange="this.form.submit()" aria-label="Quantity"></td>
                    <td>{{ $line['product']->price !== null ? $line['product']->price * $line['qty'].' SEK' : 'on request' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <p class="price">{{ collect($lines)->sum(fn ($l) => $l['product']->price * $l['qty']) }} SEK plus shipping</p>
        <button>Update cart</button> <small>Set quantity to 0 to remove an item.</small>
    </form>

    <h2>Check out</h2>
    <form method="post" action="{{ route('checkout') }}" class="feed stack">
        @csrf
        <label>Name <input name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100" required></label>
        <label>Address (including country) <textarea name="address" rows="4" autocomplete="street-address" maxlength="500" required>{{ old('address') }}</textarea></label>
        <label>Email <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="150" required></label>
        <altcha-widget challenge="/altcha"></altcha-widget>
        <button>Send request</button>
    </form>
@endif
@endsection
