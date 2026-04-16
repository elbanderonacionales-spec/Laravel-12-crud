<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "name",
        "description",
        "quantity",
        "category_id",
        "price",
        "status",
        "image",
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(related: Category::class);
    }
}
