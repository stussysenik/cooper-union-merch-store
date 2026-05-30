@php
    $cart = session()->get('cart', []);
    $cartCount = array_sum($cart);
@endphp

<header x-data="{ mobileOpen: false, searchOpen: false, cartOpen: false }"
        class="sticky top-0 z-50 bg-white border-b border-gray-200">

    <div class="bg-cooper-dark text-white text-xs tracking-wider uppercase text-center py-2 px-4">
        Free shipping on orders over $75 &mdash; Free returns within 30 days
    </div>

    <div class="container-site flex items-center justify-between h-16">
        <button @click="mobileOpen = !mobileOpen"
                class="lg:hidden inline-flex items-center justify-center p-2 -ml-2 text-cooper-dark"
                aria-label="Toggle navigation">
            <div class="i-ph-list text-2xl"></div>
        </button>

        <a href="/" class="flex items-center gap-3 no-underline text-inherit shrink-0">
            <div class="w-10 h-10 bg-cooper-red flex items-center justify-center text-white font-extrabold text-xs leading-none text-center">
                CU
            </div>
            <span class="hidden sm:inline font-bold text-lg tracking-tight">Cooper Union Store</span>
        </a>

        <nav class="hidden lg:flex items-center gap-1">
            @foreach([['featured','The Basics'],['throwback','Throwback'],['athleisure','Athleisure'],['cooper-parent','Cooper Parent'],['wearable-history','Wearable History'],['cooper-made','Cooper Made'],['typographics','Typographics'],['clearance','Clearance']] as [$cat,$label])
                <a href="/category/{{ $cat }}"
                   class="relative px-3 py-2 text-sm font-medium text-gray-600 hover:text-cooper-red transition-colors duration-150 {{ request()->is('category/'.$cat) ? 'text-cooper-red after:(content-[""] absolute bottom-0 left-3 right-3 h-2px bg-cooper-red)' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-1">
            <button @click="searchOpen = !searchOpen"
                    class="inline-flex items-center justify-center p-2 text-gray-600 hover:text-cooper-red transition-colors"
                    aria-label="Search">
                <div class="i-ph-magnifying-glass text-xl"></div>
            </button>

            <a href="/cart"
               class="relative inline-flex items-center justify-center p-2 text-gray-600 hover:text-cooper-red transition-colors"
               aria-label="Shopping cart">
                <div class="i-ph-shopping-cart text-xl"></div>
                @if($cartCount > 0)
                    <span class="absolute -top-1 -right-1 bg-cooper-red text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
        </div>
    </div>

    <div x-show="searchOpen"
         x-transition
         class="border-t border-gray-200 bg-white"
         @click.outside="searchOpen = false">
        <div class="container-site py-4">
            <form action="/search" method="GET" class="flex gap-3">
                <input type="text" name="q"
                       placeholder="Search products..."
                       autofocus
                       class="flex-1 px-4 py-3 border border-gray-300 focus:border-cooper-red focus:ring-0 outline-none text-base font-medium placeholder-gray-400">
                <button type="submit" class="btn-dark px-8 text-sm">Search</button>
            </form>
        </div>
    </div>

    <div x-show="mobileOpen"
         x-transition
         class="fixed inset-0 z-50 lg:hidden"
         x-cloak>
        <div class="absolute inset-0 bg-black/50" @click="mobileOpen = false"></div>
        <div class="absolute left-0 top-0 h-full w-72 bg-white shadow-xl overflow-y-auto"
             @click.outside="mobileOpen = false">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <span class="font-bold text-lg">Shop</span>
                <button @click="mobileOpen = false" class="p-1 text-gray-400 hover:text-gray-600">
                    <div class="i-ph-x text-xl"></div>
                </button>
            </div>
            <nav class="py-2">
                @foreach([['featured','The Basics'],['throwback','Throwback'],['athleisure','Athleisure'],['cooper-parent','Cooper Parent'],['wearable-history','Wearable History'],['cooper-made','Cooper Made'],['typographics','Typographics'],['clearance','Clearance']] as [$cat,$label])
                    <a href="/category/{{ $cat }}"
                       class="block px-5 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-cooper-red transition-colors"
                       @click="mobileOpen = false">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
</header>
