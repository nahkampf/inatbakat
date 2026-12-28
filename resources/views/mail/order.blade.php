Order request #{!! $order->id !!}

{!! $order->name !!}
{!! $order->address !!}
{!! $order->email !!}

@foreach ($order->items as $item)
{!! $item['qty'] !!} x {!! $item['name'] !!}{!! $item['size'] ? ' ('.$item['size'].')' : '' !!} [{!! \App\Models\Product::CATEGORIES[$item['category']] ?? $item['category'] !!}]{!! $item['price'] !== null ? ' - '.($item['price'] * $item['qty']).' SEK' : '' !!}
@endforeach

Total of priced items: {!! collect($order->items)->sum(fn ($i) => $i['price'] * $i['qty']) !!} SEK, plus shipping

Reply to this mail to answer the customer.
