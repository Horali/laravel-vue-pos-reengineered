<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'description', 'is_active'])]
class PaymentMethod extends Model
{
    use SoftDeletes;

    /** The cash payment method that the cashier uses by default. */
    public const CASH_ID = 1;

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
