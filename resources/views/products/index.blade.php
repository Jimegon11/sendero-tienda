@extends('layouts.shop')

@section('title', 'Catálogo')

@section('content')
    <div class="hero">
        <div class="shell hero-inner">
            <h1>Equipo para tu<br>próxima ruta.</h1>
            <p>Encuentra lo esencial para caminar, acampar y pasar más tiempo al aire libre.</p>
        </div>
    </div>

    <section class="shell section" aria-labelledby="catalog-heading">
        <h2 id="catalog-heading">Catálogo</h2>
        <form class="filters panel" method="get" action="{{ route('products.index') }}">
            <label class="search">Buscar
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Mochila, linterna…" maxlength="100">
            </label>
            <label>Categoría
                <select name="category">
                    <option value="">Todas</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? null) === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </label>
            <label>Precio máximo (€)
                <input type="number" name="max_price" min="0" max="100000" value="{{ $filters['max_price'] ?? '' }}" placeholder="Sin límite">
            </label>
            <label>Ordenar por
                <select name="sort">
                    <option value="name">Nombre</option>
                    <option value="price_asc" @selected(($filters['sort'] ?? null) === 'price_asc')>Menor precio</option>
                    <option value="price_desc" @selected(($filters['sort'] ?? null) === 'price_desc')>Mayor precio</option>
                </select>
            </label>
            <label class="check">
                <input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock'] ?? false)> Solo disponibles
            </label>
            <button type="submit">Aplicar filtros</button>
        </form>

        <div class="results">
            <p>{{ $products->total() === 1 ? '1 producto' : $products->total().' productos' }}</p>
            @if (count(array_filter($filters, fn ($value, $key) => $key !== 'page' && filled($value) && $value !== 'name', ARRAY_FILTER_USE_BOTH)))
                <a href="{{ route('products.index') }}">Limpiar filtros</a>
            @endif
        </div>
        <div class="catalog">
            @forelse ($products as $product)
                <article class="product-card">
                    @if ($product->image)
                        <img src="{{ asset($product->image) }}" alt="" loading="lazy" width="600" height="420">
                    @endif
                    <div class="card-body">
                        <span class="category">{{ $product->category }}</span>
                        <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
                        <p>{{ Illuminate\Support\Str::limit($product->description, 112) }}</p>
                        <div class="card-foot">
                            <strong><x-price :cents="$product->price_cents" /></strong>
                            @if ($product->stock === 0)
                                <span class="muted">Agotado</span>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <p class="panel empty">No hay productos que coincidan con los filtros.</p>
            @endforelse
        </div>
        <x-pagination :paginator="$products" />
    </section>
@endsection
