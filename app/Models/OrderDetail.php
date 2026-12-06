<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One product line of an order. "price" is the unit price with PPN; "ppn" and "subtotal" are line totals. */
#[Fillable(['order_id', 'product_id', 'quantity', 'price', 'ppn', 'subtotal'])]
class OrderDetail extends Model
{
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'price' => 'float',
            'ppn' => 'float',
            'subtotal' => 'float',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }
}
