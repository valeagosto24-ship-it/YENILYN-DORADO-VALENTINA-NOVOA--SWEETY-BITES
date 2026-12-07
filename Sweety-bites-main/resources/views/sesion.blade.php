@extends('layout.app')
@section('titulo', 'Iniciar sesión')
@section('contenido')

<div class="Session">
    <img src="{{ asset('Images/Tres-leches.jpg') }}" alt="Logo Sweety Bites" class="logo-session">
    <p class="lema">POSTRES QUE HACEN LA VIDA MÁS DULCE</p>

    <h2>¡Bienvenido!</h2>
    <p>Inicia sesión para continuar</p>

    @if (session('exito'))
        <p class="exito">{{ session('exito') }}</p>
    @endif

    <form method="POST" action="{{ route('iniciosesion') }}">
        @csrf

        <div class="campo-inicio">
            <label>Cédula</label>
            <input type="text" name="cedula" placeholder="Ingresa tu cédula" value="{{ old('cedula') }}">
            @error('cedula') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="campo-inicio">
            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Ingresa tu contraseña">
            @error('password') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit">Iniciar sesión</button>
    </form>

    <p>o continúa con</p>

    <button type="button">Continuar con Google</button>

    <p>¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a></p>
</div>

@endsection