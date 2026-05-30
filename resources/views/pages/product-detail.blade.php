@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container-site py-8">

    <x-breadcrumb :items="[
        $product->category => '/category/' . $product->category_slug,
        $product->name => null,
    ]" />

    <div class="grid md:grid-cols-2 gap-12 mt-4">
        <div>
            <div class="w-full aspect-4/5 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center sticky top-24">
                <div class="text-8xl opacity-20 select-none font-extrabold text-cooper-red">CU</div>
            </div>
        </div>

        <div>
            <p class="text-sm text-gray-400 uppercase tracking-wider mb-2">{{ $product->sku }}</p>
            <h1 class="text-3xl font-extrabold tracking-tight mb-4">{{ $product->name }}</h1>
            <p class="text-2xl font-bold text-cooper-dark mb-6">{{ $product->formatted_price }}</p>

            <div class="prose prose-sm text-gray-600 leading-relaxed mb-8">
                {!! $product->description !!}
            </div>

            <form action="/cart/add" method="POST" class="flex items-center gap-4 mb-8">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="flex items-center border border-gray-300">
                    <button type="button"
                            onclick="this.nextElementSibling.stepDown()"
                            class="px-4 py-3 text-gray-500 hover:text-cooper-red font-bold text-lg transition-colors"
                            aria-label="Decrease quantity">&minus;</button>
                    <input type="number" name="quantity" value="1" min="1" max="99"
                           class="w-14 text-center py-3 border-x border-gray-300 font-medium text-base outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                    <button type="button"
                            onclick="this.previousElementSibling.stepUp()"
                            class="px-4 py-3 text-gray-500 hover:text-cooper-red font-bold text-lg transition-colors"
                            aria-label="Increase quantity">+</button>
                </div>
                <button type="submit" class="btn-dark flex-1 text-sm">Add to Cart</button>
            </form>

            <div class="border-t border-gray-200 pt-6 space-y-3 text-sm text-gray-500">
                <div class="flex items-center gap-2">
                    <div class="i-ph-truck text-lg text-cooper-red"></div>
                    <span>Free shipping on orders over $75</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="i-ph-arrows-counter-clockwise text-lg text-cooper-red"></div>
                    <span>Free 30-day returns</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="i-ph-shield-check text-lg text-cooper-red"></div>
                    <span>Secure checkout</span>
                </div>
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
    <section class="mt-20 pt-12 border-t border-gray-200">
        <h2 class="text-2xl font-extrabold tracking-tight mb-8">You Might Also Like</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($related as $item)
                <x-product-card :product="$item" />
            @endforeach
        </div>
    </section>
    @endif

</div>
@endsection
