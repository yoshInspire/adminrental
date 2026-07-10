<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'main_image', 'stock_quantity', 'is_active', 'sort_order',
        'meta_title', 'meta_description',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function prices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function getPriceForPeriod(string $period): ?ProductPrice
    {
        return $this->prices->firstWhere('period', $period);
    }

    public function getMinPriceAttribute(): float
    {
        return $this->prices->min('price') ?? 0;
    }
}
