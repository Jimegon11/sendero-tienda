<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Catálogo de equipo para senderismo y escapadas al aire libre.">
    <title>@yield('title') · Sendero</title>
    <link rel="stylesheet" href="{{ asset('shop.css') }}">
</head>
<body>
    <a class="skip" href="#contenido">Saltar al contenido</a>
    <header class="site-header">
        <div class="shell header-inner">
            <a class="wordmark" href="{{ route('products.index') }}">Sendero<span>.</span></a>
            <nav aria-label="Navegación principal">
                <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>Catálogo</a>
                @auth
                    <a href="{{ route('cart.index') }}" @if(request()->routeIs('cart.*', 'orders.checkout')) aria-current="page" @endif>Carrito</a>
                    <a href="{{ route('orders.index') }}" @if(request()->routeIs('orders.index', 'orders.show')) aria-current="page" @endif>Pedidos</a>
                    <a href="{{ route('account.edit') }}" @if(request()->routeIs('account.*')) aria-current="page" @endif>Mi cuenta</a>
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('filament.admin.pages.dashboard') }}">Administración</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Entrar</a>
                    <a class="nav-cta" href="{{ route('register') }}">Crear cuenta</a>
                @endauth
            </nav>
        </div>
    </header>
    <main id="contenido" tabindex="-1">
        @if (session('status') || $errors->any())
            <div class="shell notices">
                @if (session('status'))
                    <p class="notice" role="status">{{ session('status') }}</p>
                @endif
                @if ($errors->any())
                    <div class="notice error" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="shell footer-inner">
            <a class="wordmark" href="{{ route('products.index') }}">Sendero<span>.</span></a>
            <span>Equipo para salir al aire libre</span>
        </div>
    </footer>
</body>
</html>
