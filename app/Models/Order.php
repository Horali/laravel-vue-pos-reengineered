<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A sale made at the cashier. The original code called this "Transaction". */
#[Fillable(['invoice', 'user_id', 'customer_id', 'payment_method_id', 'total', 'total_ppn', 'bayar', 'kembalian'])]
class Order extends Model
{
    protected function casts(): array
    {
        return [
            'total' => 'float',
            'total_ppn' => 'float',
            'bayar' => 'float',
            'kembalian' => 'float',
        ];
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class)->withTrashed();
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class)->withTrashed();
    }
}
