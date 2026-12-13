<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $items = $request->user()->cart?->items()->with('product')->get() ?? collect();

        DB::transaction(function () use ($request, $items) {
            Analytic::record($request, 'cart_viewed', properties: ['lines' => $items->count()]);

            foreach ($items as $item) {
                Analytic::record($request, 'cart_item_viewed', $item->product_id, ['quantity' => $item->quantity]);
            }
        }, 3);

        return view('cart.index', compact('items'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $this->saveQuantity($request, $product, adding: true);

        return redirect()->route('cart.index')->with('status', 'Producto añadido al carrito.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->saveQuantity($request, $product, adding: false);

        return back()->with('status', 'Cantidad actualizada.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->user()->cart()->firstOrFail();

        DB::transaction(function () use ($request, $product, $cart) {
            $cart->lockForWrite();
            $item = $cart->items()->where('product_id', $product->id)->firstOrFail();
            $item->delete();
            Analytic::record($request, 'cart_removed', $product->id, ['quantity' => $item->quantity]);
        }, 3);

        return back()->with('status', 'Producto retirado del carrito.');
    }

    private function saveQuantity(Request $request, Product $product, bool $adding): void
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        $cart = $adding ? $request->user()->cart()->firstOrCreate() : $request->user()->cart()->firstOrFail();

        DB::transaction(function () use ($request, $product, $adding, $data, $cart) {
            $cart->lockForWrite();
            $item = $cart->items()->where('product_id', $product->id)->first();
            abort_if(! $adding && ! $item, 404);
            $product->refresh();
            $quantity = (int) $data['quantity'] + ($adding ? ($item?->quantity ?? 0) : 0);

            if ($quantity > min($product->stock, 99)) {
                throw ValidationException::withMessages(['quantity' => 'La cantidad supera las existencias disponibles o el límite de 99 unidades.']);
            }

            $cart->items()->updateOrCreate(['product_id' => $product->id], ['quantity' => $quantity]);
            Analytic::record($request, $adding ? 'cart_added' : 'cart_updated', $product->id, [
                'quantity' => $quantity,
            ]);
        }, 3);
    }
}
