@extends('layouts.app')

@section('title', 'Ver Remisión')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-file-text"></i> Detalles de Remisión</h2>
    <a href="{{ route('remisiones.index') }}" class="btn btn-secondary">Volver</a>
</div>

<div class="card mb-4">
    <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
        <h5 class="mb-0">Datos del Paciente</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><strong>Identificación:</strong> {{ $remision->Identificacion }}</div>
            <div class="col-md-2"><strong>Tipo ID:</strong> {{ $remision->Tipo_id }}</div>
            <div class="col-md-3"><strong>Nombre:</strong> {{ $remision->Nombre }}</div>
            <div class="col-md-3"><strong>Apellido:</strong> {{ $remision->Apellido }}</div>
            <div class="col-md-1"><strong>Sexo:</strong> {{ $remision->Sexo }}</div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><strong>Fecha Nac.:</strong> {{ $remision->Fecha_nacimiento }}</div>
            <div class="col-md-3"><strong>Teléfono:</strong> {{ $remision->Telefono }}</div>
            <div class="col-md-3"><strong>Celular:</strong> {{ $remision->Celular }}</div>
            <div class="col-md-3"><strong>Dirección:</strong> {{ $remision->Direccion }}</div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
        <h5 class="mb-0">Datos de Afiliación</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><strong>EPS:</strong> {{ $remision->Aseguradora }}</div>
            <div class="col-md-2"><strong>Tipo Afiliación:</strong> {{ $remision->Tipo_afiliacion }}</div>
            <div class="col-md-2"><strong>Régimen:</strong> {{ $remision->Regimen }}</div>
            <div class="col-md-2"><strong>Nivel:</strong> {{ $remision->Nivel }}</div>
            <div class="col-md-3"><strong>Tipo Usuario:</strong> {{ $remision->Tipo_usuario }}</div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
        <h5 class="mb-0">Datos de la Remisión</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><strong>Programa:</strong> {{ $remision->Programa }}</div>
            <div class="col-md-3"><strong>Fecha Visita:</strong> {{ $remision->Fecha_visita }}</div>
            <div class="col-md-3"><strong>Fecha Digitación:</strong> {{ $remision->Fecha_digitacion }}</div>
            <div class="col-md-3"><strong>Usuario Digitó:</strong> {{ $remision->Usuario_digita }}</div>
        </div>
        <div class="row mt-2">
            <div class="col-12"><strong>Observaciones:</strong> {{ $remision->Observaciones }}</div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('remisiones.edit', $remision->Id) }}" class="btn btn-warning">
        <i class="bi bi-pencil"></i> Editar
    </a>
    <form action="{{ route('remisiones.destroy', $remision->Id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta remisión?')">
            <i class="bi bi-trash"></i> Eliminar
        </button>
    </form>
</div>
@endsection