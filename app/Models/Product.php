<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['slug', 'name', 'category', 'description', 'price_cents', 'stock', 'image'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
