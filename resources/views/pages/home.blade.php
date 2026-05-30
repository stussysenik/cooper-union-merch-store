@extends('layouts.app')
@section('title', 'The Cooper Union Official Merchandise Store')

@section('content')

<section class="bg-cooper-dark text-white">
    <div class="container-site py-20 md:py-28">
        <div class="max-w-2xl">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight mb-4">
                The Cooper Union<br>Merchandise Store
            </h1>
            <p class="text-lg md:text-xl text-gray-300 mb-8 leading-relaxed">
                Official apparel and gear for students, alumni, and families. Designed with the same rigor as our engineering, art, and architecture programs.
            </p>
            <a href="/category/featured"
               class="inline-flex items-center gap-2 bg-cooper-red text-white font-semibold text-sm uppercase tracking-wider px-8 py-4 hover:bg-red-800 transition-colors">
                Shop Now
                <span>&rarr;</span>
            </a>
        </div>
    </div>
</section>

<section class="container-site py-16">
    <h2 class="text-2xl font-extrabold tracking-tight mb-10">Shop by Category</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        @foreach($categories as $cat)
            <a href="/category/{{ Str::slug($cat) }}"
               class="relative group overflow-hidden bg-gray-100 aspect-4/3 flex items-center justify-center">
                <div class="absolute inset-0 bg-cooper-dark/0 group-hover:bg-cooper-dark/60 transition-colors duration-200"></div>
                <div class="relative z-10 text-center p-4">
                    <span class="text-cooper-red text-4xl font-extrabold opacity-20 group-hover:opacity-100 transition-opacity">
                        CU
                    </span>
                    <p class="mt-2 font-semibold text-sm text-gray-700 group-hover:text-white transition-colors">
                        {{ $cat }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</section>

@if($featured->isNotEmpty())
<section class="bg-cooper-gray py-16">
    <div class="container-site">
        <div class="flex items-center justify-between mb-10">
            <h2 class="text-2xl font-extrabold tracking-tight">Featured Products</h2>
            <a href="/category/featured" class="link-underline text-sm font-semibold">View All &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featured as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="container-site py-16">
    <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-cooper-gray p-8">
            <div class="i-ph-truck text-3xl text-cooper-red mb-4"></div>
            <h3 class="font-bold text-lg mb-2">Free Shipping Over $75</h3>
            <p class="text-sm text-gray-600">All continental US orders ship free when you spend $75 or more.</p>
        </div>
        <div class="bg-cooper-gray p-8">
            <div class="i-ph-arrows-counter-clockwise text-3xl text-cooper-red mb-4"></div>
            <h3 class="font-bold text-lg mb-2">Free 30-Day Returns</h3>
            <p class="text-sm text-gray-600">Not the right fit? Return or exchange any unworn item within 30 days.</p>
        </div>
        <div class="bg-cooper-gray p-8">
            <div class="i-ph-student text-3xl text-cooper-red mb-4"></div>
            <h3 class="font-bold text-lg mb-2">Student Designed</h3>
            <p class="text-sm text-gray-600">Many items are created by current Cooper Union art and engineering students.</p>
        </div>
    </div>
</section>

@endsection
