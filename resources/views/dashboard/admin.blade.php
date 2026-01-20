@extends('layouts.app')

@section('title', 'Panel de Administración')

@section('content')
<h2 style="margin-bottom: 20px;">Lista de Usuarios</h2>

<table style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f8f9fa;">
            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Usuario</th>
            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Nombre</th>
            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Apellidos</th>
            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Email</th>
            <th style="padding: 12px; text-align: left; border-bottom: 2px solid #dee2e6;">Rol</th>
        </tr>
    </thead>
    <tbody>
        @foreach($usuarios as $usuario)
        <tr style="border-bottom: 1px solid #dee2e6;">
            <td style="padding: 12px;">{{ $usuario->usuario }}</td>
            <td style="padding: 12px;">{{ $usuario->nombre }}</td>
            <td style="padding: 12px;">{{ $usuario->apellidos }}</td>
            <td style="padding: 12px;">{{ $usuario->email }}</td>
            <td style="padding: 12px;">
                <span style="padding: 5px 10px; border-radius: 4px; {{ $usuario->rol == 'admin' ? 'background-color: #d4edda; color: #155724;' : 'background-color: #d1ecf1; color: #0c5460;' }}">
                    {{ ucfirst($usuario->rol) }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<p style="margin-top: 20px; color: #6c757d;">Total de usuarios: {{ $usuarios->count() }}</p>
@endsection