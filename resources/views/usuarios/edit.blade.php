@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<h2><i class="bi bi-pencil"></i> Editar Usuario</h2>

<form method="POST" action="{{ route('usuarios.update', $usuario->Id) }}">
    @csrf
    @method('PUT')
    
    <div class="card mb-4">
        <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
            <h5 class="mb-0">Datos del Usuario</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Identificación</label>
                    <input type="text" class="form-control" name="Identificacion" value="{{ old('Identificacion', $usuario->Identificacion) }}" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Tipo ID</label>
                    <select class="form-select" name="Tipo_id">
                        <option value="">Seleccionar</option>
                        <option value="CC" {{ old('Tipo_id', $usuario->Tipo_id) == 'CC' ? 'selected' : '' }}>Cédula</option>
                        <option value="TI" {{ old('Tipo_id', $usuario->Tipo_id) == 'TI' ? 'selected' : '' }}>Tarjeta Identidad</option>
                        <option value="RC" {{ old('Tipo_id', $usuario->Tipo_id) == 'RC' ? 'selected' : '' }}>Registro Civil</option>
                        <option value="CE" {{ old('Tipo_id', $usuario->Tipo_id) == 'CE' ? 'selected' : '' }}>Cédula Extranjería</option>
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Primer Nombre</label>
                    <input type="text" class="form-control" name="Primer_nombre" value="{{ old('Primer_nombre', $usuario->Primer_nombre) }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Segundo Nombre</label>
                    <input type="text" class="form-control" name="Segundo_nombre" value="{{ old('Segundo_nombre', $usuario->Segundo_nombre) }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Primer Apellido</label>
                    <input type="text" class="form-control" name="Primer_apellido" value="{{ old('Primer_apellido', $usuario->Primer_apellido) }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Segundo Apellido</label>
                    <input type="text" class="form-control" name="Segundo_apellido" value="{{ old('Segundo_apellido', $usuario->Segundo_apellido) }}">
                </div>
                <div class="col-md-1 mb-3">
                    <label class="form-label">Sexo</label>
                    <select class="form-select" name="Sexo">
                        <option value="">...</option>
                        <option value="M" {{ old('Sexo', $usuario->Sexo) == 'M' ? 'selected' : '' }}>M</option>
                        <option value="F" {{ old('Sexo', $usuario->Sexo) == 'F' ? 'selected' : '' }}>F</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Fecha Nacimiento</label>
                    <input type="date" class="form-control" name="Fecha_nacimiento" value="{{ old('Fecha_nacimiento', $usuario->Fecha_nacimiento) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="Telefono" value="{{ old('Telefono', $usuario->Telefono) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Celular</label>
                    <input type="text" class="form-control" name="Celular" value="{{ old('Celular', $usuario->Celular) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control" name="Direccion" value="{{ old('Direccion', $usuario->Direccion) }}">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">EPS</label>
                    <input type="text" class="form-control" name="Aseguradora" value="{{ old('Aseguradora', $usuario->Aseguradora) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Identificación Cotizante</label>
                    <input type="text" class="form-control" name="Identificacion_cotizante" value="{{ old('Identificacion_cotizante', $usuario->Identificacion_cotizante) }}">
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-between">
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
    </div>
</form>
@endsection