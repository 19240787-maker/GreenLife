<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'product_code',
        'category_id',
        'name',
        'slug',
        'description',
        'care_instructions',
        'price',
        'stock',
        'size',
        'plant_type',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Generate product code from category prefix + sequence number
     * e.g. IDP-001, AIR-002
     */
    public static function generateProductCode(int $categoryId): string
    {
        $category = \App\Models\Category::find($categoryId);
        // Ambil 3 huruf pertama nama kategori, uppercase, hapus spasi/simbol
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $category->name ?? 'PRD'), 0, 3));

        // Hitung berapa produk sudah ada di kategori ini
        $count = static::where('category_id', $categoryId)->count() + 1;

        return $prefix . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (!$product->product_code && $product->category_id) {
                $product->product_code = static::generateProductCode($product->category_id);
            }
        });
    }
}
