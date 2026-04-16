<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    //0 references
    protected $fillable = [
        "name",
        "status",

    ];

    public function products(): HasMany
    {
        return $this->hasMany(related: Product::class);
    }
}
