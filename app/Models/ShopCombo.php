<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ShopCombo extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'price_cop', 'image_path', 'is_active'];

    protected function casts(): array
    {
        return ['price_cop' => 'integer', 'is_active' => 'boolean'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShopComboItem::class, 'combo_id');
    }

    public function cartItems(): MorphMany
    {
        return $this->morphMany(ShopCartItem::class, 'buyable');
    }
}
