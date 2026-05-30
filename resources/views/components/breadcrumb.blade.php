@props(['items' => []])

<nav class="py-3 text-sm text-gray-500" aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-1">
        <li><a href="/" class="hover:text-cooper-red transition-colors">Home</a></li>
        @foreach($items as $label => $url)
            <li class="flex items-center gap-1">
                <span class="text-gray-300">/</span>
                @if($url)
                    <a href="{{ $url }}" class="hover:text-cooper-red transition-colors">{{ $label }}</a>
                @else
                    <span class="text-gray-800 font-medium">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
