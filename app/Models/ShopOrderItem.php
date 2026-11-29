<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ShopOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'buyable_type', 'buyable_id', 'name_snapshot',
        'unit_price_cop', 'quantity', 'subtotal_cop',
    ];

    protected function casts(): array
    {
        return [
            'order_id' => 'integer', 'buyable_id' => 'integer',
            'unit_price_cop' => 'integer', 'quantity' => 'integer', 'subtotal_cop' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(ShopOrder::class);
    }

    public function buyable(): MorphTo
    {
        return $this->morphTo();
    }
}
