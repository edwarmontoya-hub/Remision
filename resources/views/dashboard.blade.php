@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2><i class="bi bi-house"></i> Bienvenido al Sistema de Remisiones</h2>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
                <h5><i class="bi bi-shield-lock"></i> Administración de Contraseñas</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('cambiar-contrasena') }}" class="btn btn-outline-primary">
                        <i class="bi bi-key"></i> Cambiar mi Contraseña
                    </a>
                    <a href="{{ route('listar-contrasena') }}" class="btn btn-outline-success">
                        <i class="bi bi-key-fill"></i> Actualizar Contraseña (Admin)
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-file-text" style="font-size: 3rem; color: #EB7711;"></i>
                <h4 class="mt-3">Remisiones</h4>
                <a href="{{ route('remisiones.index') }}" class="btn btn-primary mt-2">Ver Remisiones</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-people" style="font-size: 3rem; color: #008400;"></i>
                <h4 class="mt-3">Usuarios</h4>
                <a href="{{ route('usuarios.index') }}" class="btn btn-primary mt-2">Ver Usuarios</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-graph-up" style="font-size: 3rem; color: #EB7711;"></i>
                <h4 class="mt-3">Estadísticas</h4>
                <a href="{{ route('remisiones.estadisticas') }}" class="btn btn-primary mt-2">Ver Estadísticas</a>
            </div>
        </div>
    </div>
</div>
@endsection