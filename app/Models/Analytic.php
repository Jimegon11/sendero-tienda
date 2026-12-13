<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Analytic extends Model
{
    public const FUNNEL = [
        'product_impression' => 'Visto en catálogo',
        'product_viewed' => 'Ficha abierta',
        'cart_added' => 'Añadido al carrito',
        'cart_item_viewed' => 'Visto en carrito',
        'checkout_started' => 'Compra iniciada',
        'product_purchased' => 'Comprado',
    ];

    public const EVENTS = self::FUNNEL + [
        'catalog_viewed' => 'Catálogo visitado',
        'catalog_filtered' => 'Catálogo filtrado',
        'cart_viewed' => 'Carrito abierto',
        'cart_updated' => 'Cantidad modificada',
        'cart_removed' => 'Retirado del carrito',
        'order_placed' => 'Pedido confirmado',
    ];

    protected $fillable = ['key', 'visitor_id', 'user_id', 'product_id', 'order_id', 'properties'];

    protected function casts(): array
    {
        return ['properties' => 'array'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function record(Request $request, string $key, ?int $productId = null, array $properties = [], ?int $orderId = null): void
    {
        self::create([
            'key' => $key,
            'visitor_id' => $request->session()->remember('visitor_id', fn () => (string) Str::uuid()),
            'user_id' => $request->user()?->id,
            'product_id' => $productId,
            'order_id' => $orderId,
            'properties' => $properties ?: null,
        ]);
    }
}
