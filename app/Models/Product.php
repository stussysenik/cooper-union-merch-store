<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    private const CATEGORY_SLUGS = [
        'The Basics' => 'featured',
        'Throwback' => 'throwback',
        'Athleisure' => 'athleisure',
        'Cooper Parent' => 'cooper-parent',
        'Wearable History' => 'wearable-history',
        'Cooper Made' => 'cooper-made',
        'Typographics' => 'typographics',
        'Clearance' => 'clearance',
    ];

    public function getCategorySlugAttribute(): string
    {
        return self::CATEGORY_SLUGS[$this->category] ?? \Illuminate\Support\Str::slug($this->category);
    }

    protected $fillable = [
        'sku',
        'name',
        'slug',
        'description',
        'price',
        'category',
        'image',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 2);
    }
}
