<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function lockForWrite(): void
    {
        // A write acquires the SQLite write lock before reading any cart items.
        self::query()->whereKey($this->id)->update(['updated_at' => now()]);
    }
}
