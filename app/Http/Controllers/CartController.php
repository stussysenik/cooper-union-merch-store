<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getCart();
        $products = collect($cart)->isEmpty()
            ? collect()
            : Product::active()->whereIn('id', array_keys($cart))->get()
                ->map(function ($product) use ($cart) {
                    $product->cart_qty = $cart[$product->id];
                    $product->cart_subtotal = $product->price * $product->cart_qty;
                    return $product;
                });

        $subtotal = $products->sum('cart_subtotal');
        $itemCount = $products->sum('cart_qty');

        return view('pages.cart', compact('products', 'subtotal', 'itemCount'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'integer|min:1|max:99',
        ]);

        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);
        $cart = $this->getCart();

        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;

        session()->put('cart', $cart);

        return back()->with('success', 'Item added to cart.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'quantities' => 'array',
            'quantities.*' => 'integer|min:0|max:99',
        ]);

        $cart = $this->getCart();

        foreach ($request->input('quantities', []) as $productId => $qty) {
            if ($qty <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId] = $qty;
            }
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request)
    {
        $productId = $request->input('product_id');
        $cart = $this->getCart();
        unset($cart[$productId]);
        session()->put('cart', $cart);

        return back()->with('success', 'Item removed from cart.');
    }

    private function getCart(): array
    {
        return session()->get('cart', []);
    }
}
