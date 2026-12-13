@extends('layouts.shop')

@section('title', 'Carrito')

@section('content')
    <section class="shell section">
        <h1>Carrito</h1>
        @if ($items->isEmpty())
            <div class="panel form-panel">
                <p>Tu carrito está vacío.</p>
                <a class="button" href="{{ route('products.index') }}">Explorar catálogo</a>
            </div>
        @else
            <div class="panel line-list">
                @foreach ($items as $item)
                    <article class="line">
                        <div>
                            <h2><a href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a></h2>
                            <p><x-price :cents="$item->product->price_cents" /> por unidad</p>
                            @if ($item->quantity > $item->product->stock)
                                <p class="error-text">Quedan {{ $item->product->stock }} unidades.</p>
                            @endif
                        </div>
                        <div class="line-actions">
                            <form class="inline" method="post" action="{{ route('cart.update', $item->product) }}">
                                @csrf
                                @method('PATCH')
                                <label>Cantidad <input class="quantity" type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99" required></label>
                                <button class="secondary" type="submit">Actualizar</button>
                            </form>
                            <form method="post" action="{{ route('cart.destroy', $item->product) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-button" type="submit" aria-label="Quitar {{ $item->product->name }}">Quitar</button>
                            </form>
                        </div>
                        <strong><x-price :cents="$item->product->price_cents * $item->quantity" /></strong>
                    </article>
                @endforeach
            </div>
            <div class="summary">
                <strong>Total <x-price :cents="$items->sum(fn ($item) => $item->quantity * $item->product->price_cents)" /></strong>
                <a class="button" href="{{ route('orders.checkout') }}">Revisar compra</a>
            </div>
        @endif
    </section>
@endsection
