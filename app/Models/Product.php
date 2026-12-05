<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'sku', 'name', 'category_id', 'unit_price_cents', 'reorder_level',
    ];

    protected $casts = [
        'unit_price_cents' => 'integer',
        'reorder_level' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /** Current stock: sum of signed movement quantities. */
    public function currentStock(): int
    {
        return (int) $this->movements()->sum('quantity');
    }

    public function needsReorder(): bool
    {
        return $this->currentStock() <= $this->reorder_level;
    }

    public function unitPrice(): string
    {
        return number_format($this->unit_price_cents / 100, 2);
    }
}
