<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DrinkStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'opening_stock',
        'added_stock',
        'sold_quantity',
        'low_stock_threshold',
    ];

    protected $casts = [
        'opening_stock' => 'integer',
        'added_stock' => 'integer',
        'sold_quantity' => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    protected $appends = [
        'available_quantity',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function getAvailableQuantityAttribute(): int
    {
        return (int) ($this->opening_stock + $this->added_stock - $this->sold_quantity);
    }

    public function isLowStock(): bool
    {
        return $this->available_quantity <= $this->low_stock_threshold;
    }
}
