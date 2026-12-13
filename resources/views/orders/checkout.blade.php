@extends('layouts.shop')

@section('title', 'Revisar compra')

@section('content')
    <section class="shell section narrow">
        <a class="back" href="{{ route('cart.index') }}">Volver al carrito</a>
        <h1>Revisar compra</h1>
        <ul class="panel line-list">
            @foreach ($items as $item)
                <li class="line">
                    <span>{{ $item->quantity }} × {{ $item->product->name }}</span>
                    <strong><x-price :cents="$item->quantity * $item->product->price_cents" /></strong>
                </li>
            @endforeach
        </ul>
        <div class="summary">
            <strong>Total <x-price :cents="$items->sum(fn ($item) => $item->quantity * $item->product->price_cents)" /></strong>
            <form method="post" action="{{ route('orders.store') }}">
                @csrf
                <button type="submit">Confirmar pedido</button>
            </form>
        </div>
        <p class="muted">Compra de demostración sin cobro.</p>
    </section>
@endsection
