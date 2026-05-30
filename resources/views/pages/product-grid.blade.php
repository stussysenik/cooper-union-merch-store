@extends('layouts.app')
@section('title', $displayName)

@section('content')
<div class="container-site py-8">

    <x-breadcrumb :items="[$displayName => null]" />

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight">{{ $displayName }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $products->count() }} product{{ $products->count() !== 1 ? 's' : '' }}</p>
        </div>

        <div class="flex items-center gap-3">
            <label for="sort" class="text-sm text-gray-500 font-medium whitespace-nowrap">Sort by</label>
            <select id="sort"
                    onchange="window.location.href = '{{ request()->url() }}?sort=' + this.value"
                    class="border border-gray-300 px-3 py-2 text-sm font-medium bg-white focus:border-cooper-red focus:ring-0 outline-none">
                <option value="0" {{ $sort === '0' ? 'selected' : '' }}>Default</option>
                <option value="1" {{ $sort === '1' ? 'selected' : '' }}>A&ndash;Z</option>
                <option value="2" {{ $sort === '2' ? 'selected' : '' }}>Z&ndash;A</option>
                <option value="3" {{ $sort === '3' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="4" {{ $sort === '4' ? 'selected' : '' }}>Price: High to Low</option>
            </select>
        </div>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-20">
            <div class="i-ph-package text-6xl text-gray-300 mb-4 mx-auto"></div>
            <h2 class="text-xl font-bold text-gray-400 mb-2">No products found</h2>
            <p class="text-gray-400 mb-6">Try a different category or search term.</p>
            <a href="/" class="btn-primary">Back to Home</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @endif

</div>
@endsection
