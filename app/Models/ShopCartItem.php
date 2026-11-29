<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ShopCartItem extends Model
{
    use HasFactory;

    protected $fillable = ['cart_id', 'buyable_type', 'buyable_id', 'quantity'];

    protected function casts(): array
    {
        return ['cart_id' => 'integer', 'buyable_id' => 'integer', 'quantity' => 'integer'];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(ShopCart::class);
    }

    public function buyable(): MorphTo
    {
        return $this->morphTo();
    }
}
