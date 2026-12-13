@extends('layouts.shop')

@section('title', $register ? 'Crear cuenta' : 'Entrar')

@section('content')
    <section class="shell section narrow">
        <div class="panel form-panel">
            <h1>{{ $register ? 'Crear cuenta' : 'Entrar' }}</h1>
            <form class="stack" method="post" action="{{ route($register ? 'register' : 'login') }}">
                @csrf
                @if ($register)
                    <label>Nombre <input name="name" value="{{ old('name') }}" autocomplete="name" maxlength="120" required></label>
                @endif
                <label>Correo electrónico <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="254" required></label>
                <label>Contraseña
                    <input type="password" name="password" autocomplete="{{ $register ? 'new-password' : 'current-password' }}" maxlength="72" @if($register) minlength="8" @endif required>
                </label>
                @if ($register)
                    <label>Repetir contraseña <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" required></label>
                @endif
                <button type="submit">{{ $register ? 'Crear cuenta' : 'Entrar' }}</button>
            </form>
            <p><a href="{{ route($register ? 'login' : 'register') }}">{{ $register ? 'Ya tengo cuenta' : 'Crear una cuenta' }}</a></p>
        </div>
    </section>
@endsection
