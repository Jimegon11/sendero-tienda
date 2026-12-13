@extends('layouts.shop')

@section('title', 'Pedido #'.$order->id)

@section('content')
    <section class="shell section narrow">
        <a class="back" href="{{ route('orders.index') }}">Volver a mis pedidos</a>
        <div class="page-heading">
            <h1>Pedido #{{ $order->id }}</h1>
            <span class="order-state">{{ $order->status->getLabel() }}</span>
        </div>
        <p>Pedido realizado el <time datetime="{{ $order->created_at->toAtomString() }}">{{ $order->created_at->format('d/m/Y') }}</time></p>
        <ul class="panel line-list">
            @foreach ($order->items as $item)
                <li class="line">
                    <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
                    <strong><x-price :cents="$item->quantity * $item->unit_price_cents" /></strong>
                </li>
            @endforeach
        </ul>
        <div class="summary"><strong>Total <x-price :cents="$order->total_cents" /></strong></div>
    </section>
@endsection
