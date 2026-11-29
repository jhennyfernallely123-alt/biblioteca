<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ShopProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'price_cop', 'stock', 'is_active', 'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'price_cop' => 'integer', 'stock' => 'integer', 'is_active' => 'boolean',
            'is_featured' => 'boolean', 'category_id' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ShopCategory::class);
    }

    public function shopCategory(): BelongsTo
    {
        return $this->belongsTo(ShopCategory::class, 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ShopProductImage::class, 'product_id')->orderBy('sort_order');
    }

    public function cartItems(): MorphMany
    {
        return $this->morphMany(ShopCartItem::class, 'buyable');
    }

    public function comboItems(): HasMany
    {
        return $this->hasMany(ShopComboItem::class, 'product_id');
    }
}
