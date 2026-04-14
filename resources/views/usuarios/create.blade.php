@extends('layouts.app')

@section('title', 'Nuevo Usuario')

@section('content')
<h2><i class="bi bi-plus-circle"></i> Nuevo Usuario</h2>

<form method="POST" action="{{ route('usuarios.store') }}">
    @csrf
    
    <div class="card mb-4">
        <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
            <h5 class="mb-0">Datos del Usuario</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Identificación</label>
                    <input type="text" class="form-control" name="Identificacion" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Tipo ID</label>
                    <select class="form-select" name="Tipo_id">
                        <option value="">Seleccionar</option>
                        <option value="CC">Cédula</option>
                        <option value="TI">Tarjeta Identidad</option>
                        <option value="RC">Registro Civil</option>
                        <option value="CE">Cédula Extranjería</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Primer Nombre</label>
                    <input type="text" class="form-control" name="Primer_nombre" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Segundo Nombre</label>
                    <input type="text" class="form-control" name="Segundo_nombre">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Primer Apellido</label>
                    <input type="text" class="form-control" name="Primer_apellido" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Segundo Apellido</label>
                    <input type="text" class="form-control" name="Segundo_apellido">
                </div>
                <div class="col-md-1 mb-3">
                    <label class="form-label">Sexo</label>
                    <select class="form-select" name="Sexo">
                        <option value="">...</option>
                        <option value="M">M</option>
                        <option value="F">F</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Fecha Nacimiento</label>
                    <input type="date" class="form-control" name="Fecha_nacimiento">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="Telefono">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Celular</label>
                    <input type="text" class="form-control" name="Celular">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control" name="Direccion">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">EPS</label>
                    <input type="text" class="form-control" name="Aseguradora">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Identificación Cotizante</label>
                    <input type="text" class="form-control" name="Identificacion_cotizante">
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-between">
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Guardar Usuario</button>
    </div>
</form>
@endsection