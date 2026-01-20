@extends('layouts.app')

@section('title', 'Registro de Usuario')

@section('content')
<h2 style="margin-bottom: 20px;">Registro de Usuario</h2>

<form action="{{ route('register') }}" method="POST">
    @csrf
    
    <div style="margin-bottom: 15px;">
        <label for="usuario" style="display: block; margin-bottom: 5px;">Usuario:</label>
        <input type="text" name="usuario" id="usuario" value="{{ old('usuario') }}" required
               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label for="nombre" style="display: block; margin-bottom: 5px;">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required
               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label for="apellidos" style="display: block; margin-bottom: 5px;">Apellidos:</label>
        <input type="text" name="apellidos" id="apellidos" value="{{ old('apellidos') }}" required
               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label for="email" style="display: block; margin-bottom: 5px;">Email:</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required
               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label for="rol" style="display: block; margin-bottom: 5px;">Rol:</label>
        <select name="rol" id="rol" required
                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            <option value="usuario" {{ old('rol') == 'usuario' ? 'selected' : '' }}>Usuario</option>
            <option value="admin" {{ old('rol') == 'admin' ? 'selected' : '' }}>Administrador</option>
        </select>
    </div>

    <div style="margin-bottom: 15px;">
        <label for="password" style="display: block; margin-bottom: 5px;">Contraseña:</label>
        <input type="password" name="password" id="password" required
               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
    </div>

    <div style="margin-bottom: 15px;">
        <label for="password_confirmation" style="display: block; margin-bottom: 5px;">Confirmar Contraseña:</label>
        <input type="password" name="password_confirmation" id="password_confirmation" required
               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
    </div>

    <button type="submit" class="btn btn-primary">Registrarse</button>
    <a href="{{ route('login') }}" class="btn" style="background-color: #6c757d; color: white;">Ya tengo cuenta</a>
</form>
@endsection