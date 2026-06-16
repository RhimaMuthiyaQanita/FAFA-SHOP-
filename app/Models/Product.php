<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'material',
        'recommendation', 'price_min', 'price_max', 'price',
        'stock', 'is_bestseller', 'is_active', 'image',
    ];

    protected $casts = [
        'price_min'     => 'decimal:2',
        'price_max'     => 'decimal:2',
        'price'         => 'decimal:2',
        'is_bestseller' => 'boolean',
        'is_active'     => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/placeholder.jpg');
    }

    public function getPriceRangeAttribute(): string
    {
        if ($this->price_min === $this->price_max) {
            return 'Rp ' . number_format($this->price_min, 0, ',', '.');
        }
        return 'Rp ' . number_format($this->price_min, 0, ',', '.') .
               ' – Rp ' . number_format($this->price_max, 0, ',', '.');
    }

    public function scopeBestseller($q)
    {
        return $q->where('is_bestseller', true);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeByCategory($q, $slug)
    {
        return $q->whereHas('category', fn($c) => $c->where('slug', $slug));
    }
}
