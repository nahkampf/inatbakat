@extends('layout')
@section('title', 'Shop')
@section('description', 'Music and merch from Inåt Bakåt and Utåt Neråt. Shipped from Sweden.')
@push('head')
<script src="/shop.js?v={{ filemtime(public_path('shop.js')) }}" defer></script>
@endpush
@section('content')
<h1>Shop</h1>
<p>Add what you want to the cart and send a request. We pack, weigh and email you the price including shipping.</p>
@foreach (['Music' => ['inat', 'utat'], 'Merch' => ['merch']] as $heading => $categories)
    <h2>{{ $heading }}</h2>
    @foreach ($categories as $category)
        @if ($heading === 'Music') <h3 class="tape">{{ \App\Models\Product::CATEGORIES[$category] }}</h3> @endif
        <div class="grid shop">
        @forelse ($products->get($category, []) as $product)
            <article class="card" id="p{{ $product->id }}">
                @if ($product->cover())<img class="square" {!! \App\Support\Image::attrs($product->cover()) !!} alt="{{ $product->name }}" loading="lazy">@endif
                <h4>{{ $product->name }}</h4>
                <div class="desc">{!! \App\Support\Content::markdown($product->body) !!}</div>
                <p class="price">@if ($product->price !== null){{ $product->price }} SEK plus shipping @else Price on request @endif</p>
                @if ($product->sold_out)
                    <p class="tape">Sold out</p>
                @else
                    <form method="post" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="product" value="{{ $product->id }}">
                        @if ($product->sizeList())
                            <select name="size" required aria-label="Size of {{ $product->name }}">
                                <option value="">Size</option>
                                @foreach ($product->sizeList() as $size)<option>{{ $size }}</option>@endforeach
                            </select>
                        @endif
                        <button>Add to cart</button>
                    </form>
                @endif
            </article>
        @empty
            <p>Nothing here right now.</p>
        @endforelse
        </div>
    @endforeach
@endforeach
@endsection
