@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<h2 style="margin-bottom: 20px;">Información Personal</h2>

<div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px;">
    <div style="margin-bottom: 15px;">
        <strong style="display: inline-block; width: 120px;">Usuario:</strong>
        <span>{{ $user->usuario }}</span>
    </div>

    <div style="margin-bottom: 15px;">
        <strong style="display: inline-block; width: 120px;">Nombre:</strong>
        <span>{{ $user->nombre }}</span>
    </div>

    <div style="margin-bottom: 15px;">
        <strong style="display: inline-block; width: 120px;">Apellidos:</strong>
        <span>{{ $user->apellidos }}</span>
    </div>

    <div style="margin-bottom: 15px;">
        <strong style="display: inline-block; width: 120px;">Email:</strong>
        <span>{{ $user->email }}</span>
    </div>
</div>
@endsection