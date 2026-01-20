@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<h2 style="margin-bottom: 20px;">Iniciar Sesión</h2>

<form action="{{ route('login') }}" method="POST">
    @csrf
    
    <div style="margin-bottom: 15px;">
        <label for="usuario" style="display: block; margin-bottom: 5px;">Usuario:</label>
        <input type="text" name="usuario" id="usuario" value="{{ old('usuario') }}" required
               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label for="password" style="display: block; margin-bottom: 5px;">Contraseña:</label>
        <input type="password" name="password" id="password" required
               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label style="display: flex; align-items: center;">
            <input type="checkbox" name="remember" style="margin-right: 5px;">
            Recordarme
        </label>
    </div>

    <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
    <a href="{{ route('register') }}" class="btn" style="background-color: #6c757d; color: white;">Registrarse</a>
</form>
@endsection