@extends('layouts.shop')

@section('title', 'Mi cuenta')

@section('content')
    <section class="shell section narrow">
        <div class="page-heading">
            <h1>Mi cuenta</h1>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="secondary" type="submit">Cerrar sesión</button>
            </form>
        </div>
        <div class="panel form-panel">
            <h2>Datos personales</h2>
            <form class="stack" method="post" action="{{ route('account.update') }}">
                @csrf
                @method('PATCH')
                <label>Nombre <input name="name" value="{{ old('name', auth()->user()->name) }}" autocomplete="name" maxlength="120" required></label>
                <label>Correo electrónico <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email" maxlength="254" required></label>
                <label>Nueva contraseña (opcional) <input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72"></label>
                <label>Repetir nueva contraseña <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72"></label>
                <label>Contraseña actual <input type="password" name="current_password" autocomplete="current-password" required></label>
                <button type="submit">Guardar datos</button>
            </form>
        </div>
        <div class="panel form-panel spaced">
            <h2>Eliminar cuenta</h2>
            <p>Perderás el acceso al carrito y al historial de pedidos.</p>
            <form class="stack" method="post" action="{{ route('account.destroy') }}">
                @csrf
                @method('DELETE')
                <label>Contraseña actual <input type="password" name="current_password" autocomplete="current-password" required></label>
                <button type="submit" class="danger">Eliminar mi cuenta</button>
            </form>
        </div>
    </section>
@endsection
