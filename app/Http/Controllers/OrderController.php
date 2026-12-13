<?php

namespace App\Http\Controllers;

use App\Enums\ShippingStatus;
use App\Models\Analytic;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()->latest('id')->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, int $order): View
    {
        $order = $request->user()->orders()->with('items')->findOrFail($order);

        return view('orders.show', compact('order'));
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $items = $request->user()->cart?->items()->with('product')->get() ?? collect();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        DB::transaction(function () use ($request, $items) {
            foreach ($items as $item) {
                Analytic::record($request, 'checkout_started', $item->product_id, ['quantity' => $item->quantity]);
            }
        }, 3);

        return view('orders.checkout', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = $request->user()->cart;

        if (! $cart) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'El carrito está vacío.']);
        }

        $order = DB::transaction(function () use ($request, $cart): Order {
            $cart->lockForWrite();
            $items = $cart->items()->orderBy('product_id')->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'El carrito está vacío.']);
            }

            $lines = $items->map(function ($item): array {
                $available = $item->product()->where('stock', '>=', $item->quantity)->decrement('stock', $item->quantity);
                $product = $item->product()->firstOrFail();

                if (! $available) {
                    throw ValidationException::withMessages(['cart' => "No hay unidades suficientes de {$product->name}. Revisa el carrito."]);
                }

                return [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price_cents' => $product->price_cents,
                    'quantity' => $item->quantity,
                ];
            });

            $order = $request->user()->orders()->create([
                'status' => ShippingStatus::Pending,
                'total_cents' => $lines->sum(fn (array $line) => $line['unit_price_cents'] * $line['quantity']),
            ]);
            $order->items()->createMany($lines);
            $cart->items()->delete();

            foreach ($lines as $line) {
                Analytic::record($request, 'product_purchased', $line['product_id'], [
                    'quantity' => $line['quantity'],
                    'unit_price_cents' => $line['unit_price_cents'],
                ], $order->id);
            }

            Analytic::record($request, 'order_placed', properties: ['total_cents' => $order->total_cents], orderId: $order->id);

            return $order;
        }, 3);

        return redirect()->route('orders.show', $order)->with('status', 'Pedido confirmado.');
    }
}
