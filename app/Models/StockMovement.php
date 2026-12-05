<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';

    protected $fillable = ['product_id', 'type', 'quantity', 'note'];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Signed quantity: stock-in positive, stock-out negative. */
    public static function signedQuantity(string $type, int $quantity): int
    {
        return $type === self::TYPE_IN ? abs($quantity) : -abs($quantity);
    }
}
