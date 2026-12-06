<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'email', 'phone', 'role', 'alamat', 'kota', 'provinsi', 'image_name'])]
class Customer extends Model
{
    use SoftDeletes;

    /** The walk-in customer that the cashier uses by default. */
    public const WALK_IN_ID = 1;

    public const ROLES = ['Walk-in', 'Eceran', 'Retail', 'Dropshipper'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
