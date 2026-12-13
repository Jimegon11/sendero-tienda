@extends('layouts.shop')

@section('title', $product->name)

@section('content')
    <section class="shell section">
        <a class="back" href="{{ route('products.index') }}">Volver al catálogo</a>
        <div @class(['detail', 'with-image' => $product->image])>
            @if ($product->image)
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" width="600" height="420">
            @endif
            <div class="panel detail-body">
                <a class="category" href="{{ route('products.index', ['category' => $product->category]) }}">{{ $product->category }}</a>
                <h1>{{ $product->name }}</h1>
                <p class="detail-price"><x-price :cents="$product->price_cents" /></p>
                <p>{{ $product->description }}</p>
                <p class="stock">{{ $product->stock > 0 ? $product->stock.' en stock' : 'Agotado' }}</p>
                @if ($product->stock > 0)
                    @auth
                        <form class="inline" method="post" action="{{ route('cart.store', $product) }}">
                            @csrf
                            <label>Cantidad <input class="quantity" type="number" name="quantity" value="1" min="1" max="{{ min(99, $product->stock) }}" required></label>
                            <button type="submit">Añadir al carrito</button>
                        </form>
                    @else
                        <a class="button" href="{{ route('login') }}">Entrar para comprar</a>
                    @endauth
                @endif
            </div>
        </div>
    </section>
@endsection
