@extends('layouts.app')
@section('title', 'Shopping Cart')

@section('content')
<div class="container-site py-8">

    <x-breadcrumb :items="['Shopping Cart' => null]" />

    <h1 class="text-3xl font-extrabold tracking-tight mb-10">Shopping Cart</h1>

    @if($products->isEmpty())
        <div class="text-center py-20">
            <div class="i-ph-shopping-cart text-6xl text-gray-300 mb-4 mx-auto"></div>
            <h2 class="text-xl font-bold text-gray-400 mb-2">Your cart is empty</h2>
            <p class="text-gray-400 mb-6">Looks like you haven't added anything yet.</p>
            <a href="/" class="btn-primary">Continue Shopping</a>
        </div>
    @else
        <div class="grid lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                <form action="/cart/update" method="POST">
                    @csrf
                    <div class="border border-gray-200">
                        <div class="hidden sm:grid grid-cols-12 gap-4 px-6 py-3 bg-cooper-gray text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <div class="col-span-6">Product</div>
                            <div class="col-span-2 text-center">Price</div>
                            <div class="col-span-2 text-center">Quantity</div>
                            <div class="col-span-2 text-right">Total</div>
                        </div>

                        @foreach($products as $product)
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 px-6 py-5 border-t border-gray-200 items-center">
                            <div class="sm:col-span-6 flex items-center gap-4">
                                <div class="w-20 h-20 shrink-0 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                    <div class="text-xl opacity-20 font-extrabold text-cooper-red">CU</div>
                                </div>
                                <div>
                                    <a href="/product/{{ $product->category_slug }}/{{ $product->slug }}"
                                       class="font-semibold text-sm hover:text-cooper-red transition-colors">
                                        {{ $product->name }}
                                    </a>
                                    <p class="text-xs text-gray-400 mt-1">{{ $product->sku }}</p>
                                </div>
                            </div>
                            <div class="sm:col-span-2 text-center text-sm font-medium">{{ $product->formatted_price }}</div>
                            <div class="sm:col-span-2 flex justify-center">
                                <div class="flex items-center border border-gray-300">
                                    <button type="button"
                                            onclick="this.nextElementSibling.stepDown(); this.closest('form').querySelector('[name=update_cart]').click(); this.closest('form').submit()"
                                            class="px-3 py-1.5 text-gray-500 hover:text-cooper-red font-bold transition-colors">&minus;</button>
                                    <input type="number" name="quantities[{{ $product->id }}]" value="{{ $product->cart_qty }}" min="0" max="99"
                                           onchange="this.form.querySelector('[name=update_cart]').click(); this.form.submit()"
                                           class="w-12 text-center py-1.5 border-x border-gray-300 font-medium text-sm outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                    <button type="button"
                                            onclick="this.previousElementSibling.stepUp(); this.closest('form').querySelector('[name=update_cart]').click(); this.closest('form').submit()"
                                            class="px-3 py-1.5 text-gray-500 hover:text-cooper-red font-bold transition-colors">+</button>
                                </div>
                            </div>
                            <div class="sm:col-span-2 flex items-center justify-between sm:justify-end gap-3">
                                <span class="text-sm font-bold">${{ number_format($product->cart_subtotal, 2) }}</span>
                                <form action="/cart/remove" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit"
                                            class="text-gray-300 hover:text-red-500 transition-colors p-1"
                                            aria-label="Remove {{ $product->name }}">
                                        <div class="i-ph-x-circle text-lg"></div>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <button type="submit" name="update_cart" hidden>
                    </button>
                </form>

                <div class="flex justify-between mt-6">
                    <a href="/" class="text-sm font-medium text-gray-500 hover:text-cooper-red transition-colors">&larr; Continue Shopping</a>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-cooper-gray p-6 sticky top-24">
                    <h3 class="font-bold text-lg mb-4">Order Summary</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal ({{ $itemCount }} item{{ $itemCount !== 1 ? 's' : '' }})</span>
                            <span class="font-semibold">${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Shipping</span>
                            <span class="text-gray-500">{{ $subtotal >= 75 ? 'Free' : 'Calculated at checkout' }}</span>
                        </div>
                        <div class="border-t border-gray-300 pt-3 flex justify-between font-bold text-base">
                            <span>Total</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                    </div>
                    <button class="btn-primary w-full mt-6 text-sm">
                        Proceed to Checkout
                    </button>
                    <p class="text-xs text-gray-400 text-center mt-3">Shipping & taxes calculated at next step</p>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
