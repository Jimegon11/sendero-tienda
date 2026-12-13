@extends('layouts.shop')

@section('title', 'Mis pedidos')

@section('content')
    <section class="shell section">
        <h1>Mis pedidos</h1>
        <ul class="panel line-list">
            @forelse ($orders as $order)
                <li class="line">
                    <div>
                        <h2><a href="{{ route('orders.show', $order) }}">Pedido #{{ $order->id }}</a></h2>
                        <time datetime="{{ $order->created_at->toAtomString() }}">{{ $order->created_at->format('d/m/Y') }}</time>
                    </div>
                    <span class="order-state">{{ $order->status->getLabel() }}</span>
                    <strong><x-price :cents="$order->total_cents" /></strong>
                </li>
            @empty
                <li class="line">Todavía no tienes pedidos.</li>
            @endforelse
        </ul>
        <x-pagination :paginator="$orders" />
    </section>
@endsection
