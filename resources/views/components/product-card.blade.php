@props(['product'])

<a href="/product/{{ $product->category_slug }}/{{ $product->slug }}"
   class="card group">
    <div class="overflow-hidden">
        <div class="w-full aspect-4/5 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative overflow-hidden">
            <div class="absolute inset-0 bg-cooper-red/0 group-hover:bg-cooper-red/5 transition-colors duration-300"></div>
            <div class="text-5xl opacity-20 select-none font-extrabold text-cooper-red">
                CU
            </div>
        </div>
    </div>
    <div class="p-4">
        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">{{ $product->sku }}</p>
        <h3 class="font-semibold text-base leading-tight mb-1 group-hover:text-cooper-red transition-colors">
            {{ $product->name }}
        </h3>
        <p class="text-sm text-gray-500 line-clamp-2 mb-3">
            {{ Str::limit(strip_tags($product->description), 100) }}
        </p>
        <div class="flex items-center justify-between">
            <span class="text-lg font-bold text-cooper-dark">{{ $product->formatted_price }}</span>
            <form action="/cart/add" method="POST" @click.stop>
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit"
                        class="btn-dark text-xs px-4 py-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                    Add to Cart
                </button>
            </form>
        </div>
    </div>
</a>
