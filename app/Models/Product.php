<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['category_id', 'name', 'slug', 'code', 'description', 'price', 'ppn', 'stock', 'image_name'])]
class Product extends Model
{
    use HasUuids, SoftDeletes;

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'ppn' => 'float',
            'stock' => 'integer',
        ];
    }

    /** The uuid column is a second key; the primary key stays an integer id. */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function discount(): HasOne
    {
        return $this->hasOne(Discount::class);
    }
}
