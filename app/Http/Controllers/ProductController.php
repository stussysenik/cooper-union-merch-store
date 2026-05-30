<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private const CATEGORY_MAP = [
        'featured' => 'The Basics',
        'throwback' => 'Throwback',
        'athleisure' => 'Athleisure',
        'cooper-parent' => 'Cooper Parent',
        'wearable-history' => 'Wearable History',
        'cooper-made' => 'Cooper Made',
        'typographics' => 'Typographics',
        'clearance' => 'Clearance',
    ];

    private function resolveCategory(string $slug): string
    {
        return self::CATEGORY_MAP[$slug] ?? Str::headline($slug);
    }

    public function home()
    {
        $categories = Product::active()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $featured = Product::active()
            ->where('is_featured', true)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('pages.home', compact('categories', 'featured'));
    }

    public function category(string $slug, Request $request)
    {
        $sort = $request->query('sort', '0');
        $category = $this->resolveCategory($slug);

        $query = Product::active()->where('category', $category);

        $query = match ($sort) {
            '1' => $query->orderBy('name', 'asc'),
            '2' => $query->orderBy('name', 'desc'),
            '3' => $query->orderBy('price', 'asc'),
            '4' => $query->orderBy('price', 'desc'),
            default => $query->orderBy('created_at', 'desc'),
        };

        $products = $query->get();

        $displayName = $category;

        return view('pages.product-grid', compact('products', 'category', 'displayName', 'sort'));
    }

    public function show(string $slug, string $productSlug)
    {
        $product = Product::active()
            ->where('slug', $productSlug)
            ->firstOrFail();

        $related = Product::active()
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('pages.product-detail', compact('product', 'related'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $products = Product::active()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%");
            })
            ->orderBy('name')
            ->get();

        return view('pages.product-grid', [
            'products' => $products,
            'category' => null,
            'displayName' => 'Search: ' . $query,
            'sort' => '0',
        ]);
    }
}
