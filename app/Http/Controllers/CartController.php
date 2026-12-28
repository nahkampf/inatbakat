<?php

namespace App\Http\Controllers;

use App\Mail\OrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Support\Captcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CartController extends Controller
{
    private const MAX_QTY = 20;

    public function show()
    {
        return view('shop.cart', ['lines' => $this->lines()]);
    }

    public function add(Request $request)
    {
        $data = $request->validate(['product' => 'required|integer', 'size' => 'nullable|string|max:20']);
        $product = Product::where('sold_out', false)->findOrFail($data['product']);

        $sizes = $product->sizeList();
        $size = $sizes ? ($data['size'] ?? '') : '';
        if ($sizes && ! in_array($size, $sizes, true)) {
            return back()->withErrors(['size' => "Pick a size for {$product->name}."]);
        }

        $cart = session('cart', []);
        $key = $product->id.':'.$size;
        $cart[$key] = min(self::MAX_QTY, ($cart[$key] ?? 0) + 1);
        session(['cart' => $cart]);

        return back()->with('status', "Added {$product->name} to your cart.");
    }

    public function update(Request $request)
    {
        $data = $request->validate(['qty' => 'required|array', 'qty.*' => 'required|integer|min:0|max:'.self::MAX_QTY]);

        $cart = session('cart', []);
        foreach ($data['qty'] as $key => $qty) {
            if (isset($cart[$key])) {
                $cart[$key] = (int) $qty;
            }
        }
        session(['cart' => array_filter($cart)]);

        return redirect()->route('cart');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'email' => 'required|email|max:150',
            'altcha' => Captcha::rule(),
        ]);

        $lines = $this->lines();
        if (! $lines) {
            return redirect()->route('cart')->withErrors(['cart' => 'Your cart is empty.']);
        }

        // Save first, so a mail problem never loses a request.
        $order = Order::create([
            'name' => $data['name'],
            'address' => $data['address'],
            'email' => $data['email'],
            'items' => array_values(array_map(fn ($l) => [
                'name' => $l['product']->name,
                'category' => $l['product']->category,
                'size' => $l['size'],
                'price' => $l['product']->price,
                'qty' => $l['qty'],
            ], $lines)),
        ]);

        try {
            Mail::to(config('mail.orders_to'))->send(new OrderRequest($order));
            $order->update(['mailed_at' => now()]);
        } catch (\Throwable $e) {
            report($e);
        }

        session()->forget('cart');

        return redirect()->route('cart')->with('status', 'Thanks! Your request has been sent. We will email you the price including shipping.');
    }

    /** The session only holds ids and quantities; names and prices always come from the database. */
    private function lines(): array
    {
        $cart = session('cart', []);
        $products = Product::with('release')->where('sold_out', false)
            ->findMany(array_map('intval', array_keys($cart)))->keyBy('id');

        $lines = [];
        foreach ($cart as $key => $qty) {
            [$id, $size] = explode(':', $key, 2);
            if ($product = $products->get((int) $id)) {
                $lines[$key] = ['product' => $product, 'size' => $size, 'qty' => $qty];
            }
        }

        return $lines;
    }
}
