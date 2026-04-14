@extends('layouts.app')

@section('title', 'Ver Usuario')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person"></i> Detalles del Usuario</h2>
    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>
</div>

<div class="card mb-4">
    <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
        <h5 class="mb-0">Datos del Usuario</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-2"><strong>Identificación:</strong> {{ $usuario->Identificacion }}</div>
            <div class="col-md-2"><strong>Tipo ID:</strong> {{ $usuario->Tipo_id }}</div>
            <div class="col-md-2"><strong>1er Nombre:</strong> {{ $usuario->Primer_nombre }}</div>
            <div class="col-md-2"><strong>2do Nombre:</strong> {{ $usuario->Segundo_nombre }}</div>
            <div class="col-md-2"><strong>1er Apellido:</strong> {{ $usuario->Primer_apellido }}</div>
            <div class="col-md-2"><strong>2do Apellido:</strong> {{ $usuario->Segundo_apellido }}</div>
        </div>
        <div class="row mt-2">
            <div class="col-md-2"><strong>Sexo:</strong> {{ $usuario->Sexo }}</div>
            <div class="col-md-2"><strong>Fecha Nac.:</strong> {{ $usuario->Fecha_nacimiento }}</div>
            <div class="col-md-3"><strong>Teléfono:</strong> {{ $usuario->Telefono }}</div>
            <div class="col-md-3"><strong>Celular:</strong> {{ $usuario->Celular }}</div>
            <div class="col-md-2"><strong>Dirección:</strong> {{ $usuario->Direccion }}</div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>EPS:</strong> {{ $usuario->Aseguradora }}</div>
            <div class="col-md-3"><strong>ID Cotizante:</strong> {{ $usuario->Identificacion_cotizante }}</div>
        </div>
    </div>
</div>

@if($usuario->remisiones->count() > 0)
<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
        <h5 class="mb-0">Remisiones del Usuario</h5>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Programa</th>
                    <th>Fecha Visita</th>
                    <th>Fecha Digitación</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuario->remisiones as $remision)
                <tr>
                    <td>{{ $remision->Id }}</td>
                    <td>{{ $remision->Programa }}</td>
                    <td>{{ $remision->Fecha_visita }}</td>
                    <td>{{ $remision->Fecha_digitacion }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="d-flex gap-2 mt-4">
    <a href="{{ route('usuarios.edit', $usuario->Id) }}" class="btn btn-warning">
        <i class="bi bi-pencil"></i> Editar
    </a>
    <form action="{{ route('usuarios.destroy', $usuario->Id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
            <i class="bi bi-trash"></i> Eliminar
        </button>
    </form>
</div>
@endsection