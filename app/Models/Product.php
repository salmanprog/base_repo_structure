<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    public const TYPE_SIMPLE = 'simple';

    public const TYPE_VARIABLE = 'variable';

    protected $fillable = [
        'name',
        'slug',
        'type',
        'category_id',
        'sku',
        'stock',
        'price',
        'image',
        'short_description',
        'description',
        'seo_title',
        'seo_description',
        'is_featured',
        'is_additional_service',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'stock' => 'integer',
            'is_featured' => 'boolean',
            'is_additional_service' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (blank($product->slug)) {
                $product->slug = static::uniqueSlug($product->name);
            }
            if (blank($product->type)) {
                $product->type = self::TYPE_SIMPLE;
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $i = 1;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function attributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class)->orderBy('sort_order');
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class)->orderBy('sort_order');
    }

    public function isSimple(): bool
    {
        return ($this->type ?? self::TYPE_SIMPLE) === self::TYPE_SIMPLE;
    }

    public function isVariable(): bool
    {
        return $this->type === self::TYPE_VARIABLE;
    }

    /**
     * Eager-load min/max active variation prices (avoids N+1 on listings).
     */
    public function scopeWithVariationPriceBounds($query)
    {
        return $query
            ->withMin([
                'variations as variation_min_price' => fn ($q) => $q->where('is_active', true)->whereNotNull('price'),
            ], 'price')
            ->withMax([
                'variations as variation_max_price' => fn ($q) => $q->where('is_active', true)->whereNotNull('price'),
            ], 'price');
    }

    /**
     * Display pricing for cards/listings. Variable products use variation prices.
     *
     * @return array{price: float, price_min: float, price_max: float}
     */
    public function listingPrice(): array
    {
        if (! $this->isVariable()) {
            $price = (float) ($this->price ?? 0);

            return [
                'price' => $price,
                'price_min' => $price,
                'price_max' => $price,
            ];
        }

        $min = $this->attributes['variation_min_price'] ?? null;
        $max = $this->attributes['variation_max_price'] ?? null;

        if ($min === null && $max === null) {
            if ($this->relationLoaded('variations')) {
                $prices = $this->variations
                    ->where('is_active', true)
                    ->pluck('price')
                    ->filter(fn ($value) => $value !== null)
                    ->map(fn ($value) => (float) $value)
                    ->values();
            } else {
                $prices = $this->variations()
                    ->where('is_active', true)
                    ->whereNotNull('price')
                    ->pluck('price')
                    ->map(fn ($value) => (float) $value)
                    ->values();
            }

            if ($prices->isNotEmpty()) {
                $min = $prices->min();
                $max = $prices->max();
            }
        }

        $min = (float) ($min ?? $this->price ?? 0);
        $max = (float) ($max ?? $min);

        return [
            'price' => $min,
            'price_min' => $min,
            'price_max' => $max,
        ];
    }

    public function getImageUrlAttribute(): string
    {
        $path = (string) $this->image;

        if ($path === '') {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
