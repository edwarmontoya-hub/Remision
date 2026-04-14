@extends('layouts.app')

@section('title', 'Nueva Remisión')

@section('content')
<h2><i class="bi bi-plus-circle"></i> Nueva Remisión</h2>

<form method="POST" action="{{ route('remisiones.store') }}">
    @csrf
    
    <div class="card mb-4">
        <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
            <h5 class="mb-0">Datos del Paciente</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Identificación</label>
                    <input type="text" class="form-control" name="Identificacion" value="{{ old('Identificacion', $usuario->Identificacion ?? '') }}" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Tipo ID</label>
                    <select class="form-select" name="Tipo_id">
                        <option value="">Seleccionar</option>
                        <option value="CC" {{ old('Tipo_id', $usuario->Tipo_id ?? '') == 'CC' ? 'selected' : '' }}>Cédula</option>
                        <option value="TI" {{ old('Tipo_id', $usuario->Tipo_id ?? '') == 'TI' ? 'selected' : '' }}>Tarjeta Identidad</option>
                        <option value="RC" {{ old('Tipo_id', $usuario->Tipo_id ?? '') == 'RC' ? 'selected' : '' }}>Registro Civil</option>
                        <option value="CE" {{ old('Tipo_id', $usuario->Tipo_id ?? '') == 'CE' ? 'selected' : '' }}>Cédula Extranjería</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Nombres</label>
                    <input type="text" class="form-control" name="Nombre" value="{{ old('Nombre', $usuario->Nombres ?? '') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Apellidos</label>
                    <input type="text" class="form-control" name="Apellido" value="{{ old('Apellido', $usuario->Apellidos ?? '') }}">
                </div>
                <div class="col-md-1 mb-3">
                    <label class="form-label">Sexo</label>
                    <select class="form-select" name="Sexo">
                        <option value="">...</option>
                        <option value="M" {{ old('Sexo', $usuario->Sexo ?? '') == 'M' ? 'selected' : '' }}>M</option>
                        <option value="F" {{ old('Sexo', $usuario->Sexo ?? '') == 'F' ? 'selected' : '' }}>F</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Fecha Nacimiento</label>
                    <input type="date" class="form-control" name="Fecha_nacimiento" value="{{ old('Fecha_nacimiento', $usuario->Fecha_nacimiento ?? '') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="Telefono" value="{{ old('Telefono', $usuario->Telefono ?? '') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Celular</label>
                    <input type="text" class="form-control" name="Celular" value="{{ old('Celular', $usuario->Celular ?? '') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control" name="Direccion" value="{{ old('Direccion', $usuario->Direccion ?? '') }}">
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
                            <option value="{{ $e->nombre_eps }}" {{ old('Aseguradora', $usuario->Aseguradora ?? '') == $e->nombre_eps ? 'selected' : '' }}>{{ $e->nombre_eps }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Tipo Afiliación</label>
                    <input type="text" class="form-control" name="Tipo_afiliacion" value="{{ old('Tipo_afiliacion') }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Régimen</label>
                    <input type="text" class="form-control" name="Regimen" value="{{ old('Regimen') }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Nivel</label>
                    <input type="text" class="form-control" name="Nivel" value="{{ old('Nivel') }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Tipo Usuario</label>
                    <input type="text" class="form-control" name="Tipo_usuario" value="{{ old('Tipo_usuario') }}">
                </div>
            </div>
            
<div class="row">
                <div class="col-md-2 mb-3">
                    <label class="form-label">Primer Nombre</label>
                    <input type="text" class="form-control" name="Nombre" value="{{ old('Nombre', $usuario->Primer_nombre ?? '') }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Segundo Nombre</label>
                    <input type="text" class="form-control" name="Segundo_nombre" value="{{ old('Segundo_nombre', $usuario->Segundo_nombre ?? '') }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Primer Apellido</label>
                    <input type="text" class="form-control" name="Apellido" value="{{ old('Apellido', $usuario->Primer_apellido ?? '') }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Segundo Apellido</label>
                    <input type="text" class="form-control" name="Segundo_apellido" value="{{ old('Segundo_apellido', $usuario->Segundo_apellido ?? '') }}">
                </div>
                <div class="col-md-1 mb-3">
                    <label class="form-label">Sexo</label>
                    <select class="form-select" name="Sexo">
                        <option value="">...</option>
                        <option value="M" {{ old('Sexo', $usuario->Sexo ?? '') == 'M' ? 'selected' : '' }}>M</option>
                        <option value="F" {{ old('Sexo', $usuario->Sexo ?? '') == 'F' ? 'selected' : '' }}>F</option>
                    </select>
                </div>
            </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Identificación Cotizante</label>
                    <input type="text" class="form-control" name="Identificacion_cotizante" value="{{ old('Identificacion_cotizante') }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Tipo ID Cotizante</label>
                    <input type="text" class="form-control" name="Tipo_id_cotizante" value="{{ old('Tipo_id_cotizante') }}">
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
                        <option value="EPS" {{ old('Programa') == 'EPS' ? 'selected' : '' }}>Programa EPS</option>
                        <option value="HMUA" {{ old('Programa') == 'HMUA' ? 'selected' : '' }}>HMUA</option>
                        <option value="Adicciones" {{ old('Programa') == 'Adicciones' ? 'selected' : '' }}>Adicciones</option>
                        <option value="Ambiente" {{ old('Programa') == 'Ambiente' ? 'selected' : '' }}>Medio Ambiente</option>
                        <option value="Aseguramiento" {{ old('Programa') == 'Aseguramiento' ? 'selected' : '' }}>Aseguramiento</option>
                        <option value="Bienestar Social" {{ old('Programa') == 'Bienestar Social' ? 'selected' : '' }}>Bienestar Social</option>
                        <option value="Desarrollo Económico" {{ old('Programa') == 'Desarrollo Económico' ? 'selected' : '' }}>Desarrollo Económico</option>
                        <option value="Educación" {{ old('Programa') == 'Educación' ? 'selected' : '' }}>Educación</option>
                        <option value="Gestión Salud" {{ old('Programa') == 'Gestión Salud' ? 'selected' : '' }}>Gestión en Salud</option>
                        <option value="OOPP" {{ old('Programa') == 'OOPP' ? 'selected' : '' }}>OOPP</option>
                        <option value="Seguridad Alimentaria" {{ old('Programa') == 'Seguridad Alimentaria' ? 'selected' : '' }}>Seguridad Alimentaria</option>
                        <option value="Secretaría Mujer" {{ old('Programa') == 'Secretaría Mujer' ? 'selected' : '' }}>Secretaría Mujer</option>
                        <option value="Seis Mil Familias" {{ old('Programa') == 'Seis Mil Familias' ? 'selected' : '' }}>Seis Mil Familias</option>
                        <option value="Salud Pública" {{ old('Programa') == 'Salud Pública' ? 'selected' : '' }}>Salud Pública</option>
                        <option value="Vigilancia Control" {{ old('Programa') == 'Vigilancia Control' ? 'selected' : '' }}>Vigilancia y Control</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Fecha Visita</label>
                    <input type="date" class="form-control" name="Fecha_visita" value="{{ old('Fecha_visita') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Barrio</label>
                    <input type="text" class="form-control" name="Barrio" value="{{ old('Barrio') }}">
                </div>
            </div>
            
            <div class="row">
                <div class="col-12 mb-3">
                    <label class="form-label">Observaciones</label>
                    <textarea class="form-control" name="Observaciones" rows="3">{{ old('Observaciones') }}</textarea>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-between">
        <a href="{{ route('remisiones.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Guardar Remisión</button>
    </div>
</form>
@endsection