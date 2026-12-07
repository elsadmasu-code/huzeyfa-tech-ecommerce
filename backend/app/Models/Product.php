<?php

namespace App\Models;

use App\Enums\ProductCondition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'sku', 'description', 'short_description',
        'price', 'compare_price', 'cost_price',
        'category_id', 'brand_id',
        'condition', 'condition_description',
        'stock', 'low_stock_threshold',
        'status', 'is_featured',
        'weight', 'dimensions',
        'meta_title', 'meta_description',
    ];

    protected $casts = [
        'price'           => 'decimal:2',
        'compare_price'   => 'decimal:2',
        'cost_price'      => 'decimal:2',
        'stock'           => 'integer',
        'is_featured'     => 'boolean',
        'condition'       => ProductCondition::class,
        'dimensions'      => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function inventoryMovements()
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlistItems()
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function getAverageRatingAttribute(): float
    {
        return $this->reviews()->where('is_approved', true)->avg('rating') ?? 0;
    }
}
