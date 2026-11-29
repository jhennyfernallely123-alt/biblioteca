<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShopComboItem extends Model
{
    use HasFactory;

    protected $fillable = ['combo_id', 'product_id', 'quantity'];

    protected function casts(): array
    {
        return ['combo_id' => 'integer', 'product_id' => 'integer', 'quantity' => 'integer'];
    }

    public function combo(): BelongsTo
    {
        return $this->belongsTo(ShopCombo::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(ShopProduct::class);
    }

    public function shopCombo(): BelongsTo
    {
        return $this->belongsTo(ShopCombo::class, 'combo_id');
    }

    public function shopProduct(): BelongsTo
    {
        return $this->belongsTo(ShopProduct::class, 'product_id');
    }
}
