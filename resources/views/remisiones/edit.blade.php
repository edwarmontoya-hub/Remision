@extends('layouts.app')

@section('title', 'Editar Remisión')

@section('content')
<h2><i class="bi bi-pencil"></i> Editar Remisión</h2>

<form method="POST" action="{{ route('remisiones.update', $remision->Id) }}">
    @csrf
    @method('PUT')
    
    <div class="card mb-4">
        <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
            <h5 class="mb-0">Datos del Paciente</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Identificación</label>
                    <input type="text" class="form-control" name="Identificacion" value="{{ old('Identificacion', $remision->Identificacion) }}" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Tipo ID</label>
                    <select class="form-select" name="Tipo_id">
                        <option value="">Seleccionar</option>
                        <option value="CC" {{ old('Tipo_id', $remision->Tipo_id) == 'CC' ? 'selected' : '' }}>Cédula</option>
                        <option value="TI" {{ old('Tipo_id', $remision->Tipo_id) == 'TI' ? 'selected' : '' }}>Tarjeta Identidad</option>
                        <option value="RC" {{ old('Tipo_id', $remision->Tipo_id) == 'RC' ? 'selected' : '' }}>Registro Civil</option>
                        <option value="CE" {{ old('Tipo_id', $remision->Tipo_id) == 'CE' ? 'selected' : '' }}>Cédula Extranjería</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Nombres</label>
                    <input type="text" class="form-control" name="Nombre" value="{{ old('Nombre', $remision->Nombre) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Apellidos</label>
                    <input type="text" class="form-control" name="Apellido" value="{{ old('Apellido', $remision->Apellido) }}">
                </div>
                <div class="col-md-1 mb-3">
                    <label class="form-label">Sexo</label>
                    <select class="form-select" name="Sexo">
                        <option value="">...</option>
                        <option value="M" {{ old('Sexo', $remision->Sexo) == 'M' ? 'selected' : '' }}>M</option>
                        <option value="F" {{ old('Sexo', $remision->Sexo) == 'F' ? 'selected' : '' }}>F</option>
                    </select>
                </div>
            </div>
            
<div class="row">
                <div class="col-md-2 mb-3">
                    <label class="form-label">Primer Nombre</label>
                    <input type="text" class="form-control" name="Nombre" value="{{ old('Nombre', $remision->Nombre) }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Segundo Nombre</label>
                    <input type="text" class="form-control" name="Segundo_nombre" value="{{ old('Segundo_nombre', $remision->Segundo_nombre) }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Primer Apellido</label>
                    <input type="text" class="form-control" name="Apellido" value="{{ old('Apellido', $remision->Apellido) }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Segundo Apellido</label>
                    <input type="text" class="form-control" name="Segundo_apellido" value="{{ old('Segundo_apellido', $remision->Segundo_apellido) }}">
                </div>
                <div class="col-md-1 mb-3">
                    <label class="form-label">Sexo</label>
                    <select class="form-select" name="Sexo">
                        <option value="">...</option>
                        <option value="M" {{ old('Sexo', $remision->Sexo) == 'M' ? 'selected' : '' }}>M</option>
                        <option value="F" {{ old('Sexo', $remision->Sexo) == 'F' ? 'selected' : '' }}>F</option>
                    </select>
                </div>
            </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="Telefono" value="{{ old('Telefono', $remision->Telefono) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Celular</label>
                    <input type="text" class="form-control" name="Celular" value="{{ old('Celular', $remision->Celular) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control" name="Direccion" value="{{ old('Direccion', $remision->Direccion) }}">
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
            <h5 class="mb-0">Datos de Afiliación</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">EPS</label>
                    <select class="form-select" name="Aseguradora">
                        <option value="">Seleccionar EPS</option>
                        @foreach($eps as $e)
                            <option value="{{ $e->nombre_eps }}" {{ old('Aseguradora', $remision->Aseguradora) == $e->nombre_eps ? 'selected' : '' }}>{{ $e->nombre_eps }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Tipo Afiliación</label>
                    <input type="text" class="form-control" name="Tipo_afiliacion" value="{{ old('Tipo_afiliacion', $remision->Tipo_afiliacion) }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Régimen</label>
                    <input type="text" class="form-control" name="Regimen" value="{{ old('Regimen', $remision->Regimen) }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Nivel</label>
                    <input type="text" class="form-control" name="Nivel" value="{{ old('Nivel', $remision->Nivel) }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Tipo Usuario</label>
                    <input type="text" class="form-control" name="Tipo_usuario" value="{{ old('Tipo_usuario', $remision->Tipo_usuario) }}">
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
            <h5 class="mb-0">Datos de la Remisión</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Programa</label>
                    <select class="form-select" name="Programa">
                        <option value="">Seleccionar Programa</option>
                        <option value="EPS" {{ old('Programa', $remision->Programa) == 'EPS' ? 'selected' : '' }}>Programa EPS</option>
                        <option value="HMUA" {{ old('Programa', $remision->Programa) == 'HMUA' ? 'selected' : '' }}>HMUA</option>
                        <option value="Adicciones" {{ old('Programa', $remision->Programa) == 'Adicciones' ? 'selected' : '' }}>Adicciones</option>
                        <option value="Ambiente" {{ old('Programa', $remision->Programa) == 'Ambiente' ? 'selected' : '' }}>Medio Ambiente</option>
                        <option value="Aseguramiento" {{ old('Programa', $remision->Programa) == 'Aseguramiento' ? 'selected' : '' }}>Aseguramiento</option>
                        <option value="Bienestar Social" {{ old('Programa', $remision->Programa) == 'Bienestar Social' ? 'selected' : '' }}>Bienestar Social</option>
                        <option value="Desarrollo Económico" {{ old('Programa', $remision->Programa) == 'Desarrollo Económico' ? 'selected' : '' }}>Desarrollo Económico</option>
                        <option value="Educación" {{ old('Programa', $remision->Programa) == 'Educación' ? 'selected' : '' }}>Educación</option>
                        <option value="Gestión Salud" {{ old('Programa', $remision->Programa) == 'Gestión Salud' ? 'selected' : '' }}>Gestión en Salud</option>
                        <option value="OOPP" {{ old('Programa', $remision->Programa) == 'OOPP' ? 'selected' : '' }}>OOPP</option>
                        <option value="Seguridad Alimentaria" {{ old('Programa', $remision->Programa) == 'Seguridad Alimentaria' ? 'selected' : '' }}>Seguridad Alimentaria</option>
                        <option value="Secretaría Mujer" {{ old('Programa', $remision->Programa) == 'Secretaría Mujer' ? 'selected' : '' }}>Secretaría Mujer</option>
                        <option value="Seis Mil Familias" {{ old('Programa', $remision->Programa) == 'Seis Mil Familias' ? 'selected' : '' }}>Seis Mil Familias</option>
                        <option value="Salud Pública" {{ old('Programa', $remision->Programa) == 'Salud Pública' ? 'selected' : '' }}>Salud Pública</option>
                        <option value="Vigilancia Control" {{ old('Programa', $remision->Programa) == 'Vigilancia Control' ? 'selected' : '' }}>Vigilancia y Control</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Fecha Visita</label>
                    <input type="date" class="form-control" name="Fecha_visita" value="{{ old('Fecha_visita', $remision->Fecha_visita) }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Barrio</label>
                    <input type="text" class="form-control" name="Barrio" value="{{ old('Barrio', $remision->Barrio) }}">
                </div>
            </div>
            
            <div class="row">
                <div class="col-12 mb-3">
                    <label class="form-label">Observaciones</label>
                    <textarea class="form-control" name="Observaciones" rows="3">{{ old('Observaciones', $remision->Observaciones) }}</textarea>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-between">
        <a href="{{ route('remisiones.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Actualizar Remisión</button>
    </div>
</form>
@endsection