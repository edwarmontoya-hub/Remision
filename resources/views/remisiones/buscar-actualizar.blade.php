@extends('layouts.app')

@section('title', 'Buscar / Actualizar Remisión')

@section('content')
<div class="container">
    <h2 class="mt-4"><i class="bi bi-search"></i> Buscar / Actualizar Remisión</h2>
    
    <div class="card mt-3">
        <div class="card-body">
            <form method="GET" action="{{ route('remisiones.buscar-actualizar') }}" class="row g-3">
                <div class="col-md-6">
                    <label for="id" class="form-label">Ingrese Identificación</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="id" name="id" 
                               value="{{ $identificacion ?? '' }}" 
                               placeholder="Ingrese número de identificación" required>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Buscar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(isset($usuario))
        <div class="card mt-3">
            <div class="card-header bg-primary text-white">
                <h5><i class="bi bi-person"></i> Información del Usuario</h5>
            </div>
            <div class="card-body">
                <form method="PUT" action="{{ url('/usuarios/' . $usuario->getKey()) }}" class="mb-4">
                    @csrf
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Identificación</label>
                            <input type="text" class="form-control" value="{{ $usuario->Identificacion }}" disabled>
                            <input type="hidden" name="Identificacion" value="{{ $usuario->Identificacion }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Tipo ID</label>
                            <select class="form-select" name="Tipo_id">
                                <option value="">Seleccionar</option>
                                <option value="CC" {{ old('Tipo_id', $usuario->Tipo_id) == 'CC' ? 'selected' : '' }}>Cédula</option>
                                <option value="TI" {{ old('Tipo_id', $usuario->Tipo_id) == 'TI' ? 'selected' : '' }}>Tarjeta Identidad</option>
                                <option value="RC" {{ old('Tipo_id', $usuario->Tipo_id) == 'RC' ? 'selected' : '' }}>Registro Civil</option>
                                <option value="CE" {{ old('Tipo_id', $usuario->Tipo_id) == 'CE' ? 'selected' : '' }}>Cédula Extranjería</option>
                                <option value="PA" {{ old('Tipo_id', $usuario->Tipo_id) == 'PA' ? 'selected' : '' }}>Pasaporte</option>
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
                    </div>
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Sexo</label>
                            <select class="form-select" name="Sexo">
                                <option value="">...</option>
                                <option value="M" {{ old('Sexo', $usuario->Sexo) == 'M' ? 'selected' : '' }}>M</option>
                                <option value="F" {{ old('Sexo', $usuario->Sexo) == 'F' ? 'selected' : '' }}>F</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Fecha Nac.</label>
                            <input type="date" class="form-control" name="Fecha_nacimiento" value="{{ old('Fecha_nacimiento', $usuario->Fecha_nacimiento ? $usuario->Fecha_nacimiento->format('Y-m-d') : '') }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="Telefono" value="{{ old('Telefono', $usuario->Telefono) }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Celular</label>
                            <input type="text" class="form-control" name="Celular" value="{{ old('Celular', $usuario->Celular) }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Dirección</label>
                            <input type="text" class="form-control" name="Direccion" value="{{ old('Direccion', $usuario->Direccion) }}">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Barrio</label>
                            <select class="form-select" name="Barrio">
                                <option value="">Seleccionar</option>
                                @php $barrioSeleccionado = old('Barrio', $usuario->Barrio ?? ''); @endphp
                                @foreach($barrios as $barrio)
                                    <option value="{{ $barrio->Codigo }}" {{ (string)$barrioSeleccionado === (string)$barrio->Codigo ? 'selected' : '' }}>{{ $barrio->descripcion }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">ID Cotizante</label>
                            <input type="text" class="form-control" name="Identificacion_cotizante" value="{{ old('Identificacion_cotizante', $usuario->Identificacion_cotizante) }}">
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-save"></i> Actualizar Registro
                            </button>
                        </div>
                    </div>
                </form>
                
                <div class="mt-3">
                    <a href="{{ route('remisiones.create', ['id' => $usuario->Identificacion]) }}" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Nueva Remisión
                    </a>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-secondary text-white">
                <h5><i class="bi bi-file-text"></i> Remisiones del Usuario</h5>
            </div>
            <div class="card-body">
                @if($remisiones->count() > 0)
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha Digitación</th>
                                <th>Fecha Visita</th>
                                <th>Programa</th>
                                <th>Aseguradora</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($remisiones as $remision)
                                <tr>
                                    <td>{{ $remision->Id }}</td>
                                    <td>{{ $remision->Fecha_digitacion }}</td>
                                    <td>{{ $remision->Fecha_visita }}</td>
                                    <td>{{ $remision->Programa }}</td>
                                    <td>{{ $remision->Aseguradora }}</td>
                                    <td>
                                        <a href="{{ route('remisiones.edit', $remision->Id) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Editar
                                        </a>
                                        <a href="{{ route('remisiones.show', $remision->Id) }}" class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">No existen remisiones para este usuario.</p>
                    <a href="{{ route('remisiones.create', ['id' => $usuario->Identificacion]) }}" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Crear Primera Remisión
                    </a>
                @endif
            </div>
        </div>
    @elseif(isset($identificacion) && $identificacion)
        <div class="card mt-3 border-warning">
            <div class="card-header bg-warning bg-opacity-25">
                <h5><i class="bi bi-exclamation-triangle text-warning"></i> Usuario No Encontrado</h5>
            </div>
            <div class="card-body">
                <p>No se encontró un usuario con la identificación: <strong>{{ $identificacion }}</strong></p>
                
                @if($remisiones->count() > 0)
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Esta identificación tiene <strong>{{ $remisiones->count() }}</strong> remisión(es) registrada(s), pero el usuario no existe en el maestro.
                    </div>
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha Digitación</th>
                                <th>Fecha Visita</th>
                                <th>Programa</th>
                                <th>Aseguradora</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($remisiones as $remision)
                                <tr>
                                    <td>{{ $remision->Id }}</td>
                                    <td>{{ $remision->Fecha_digitacion }}</td>
                                    <td>{{ $remision->Fecha_visita }}</td>
                                    <td>{{ $remision->Programa }}</td>
                                    <td>{{ $remision->Aseguradora }}</td>
                                    <td>
                                        <a href="{{ route('remisiones.edit', $remision->Id) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Editar
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <a href="{{ route('remisiones.crear-usuario', ['id' => $identificacion]) }}" class="btn btn-primary mt-2">
                        <i class="bi bi-person-plus"></i> Crear Usuario con Estos Datos
                    </a>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No existe el usuario ni remisiones asociadas.
                    </div>
                    <a href="{{ route('remisiones.crear-usuario', ['id' => $identificacion]) }}" class="btn btn-success">
                        <i class="bi bi-person-plus"></i> Crear Usuario
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    @if(isset($identificacion) && $identificacion && !isset($usuario))
        @if($remisiones->count() > 0)
            Swal.fire({
                icon: 'info',
                title: 'Usuario No Encontrado',
                html: 'La identificación <strong>{{ $identificacion }}</strong> tiene <strong>{{ $remisiones->count() }}</strong> remisión(es) pero el usuario no existe en el maestro.',
                confirmButtonColor: '#EB7711'
            });
        @else
            Swal.fire({
                icon: 'question',
                title: 'Usuario No Encontrado',
                html: 'No se encontró el usuario con identificación <strong>{{ $identificacion }}</strong>.<br>¿Desea crearlo?',
                showCancelButton: true,
                confirmButtonText: 'Crear Usuario',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#008400'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '{{ route("remisiones.crear-usuario", ["id" => $identificacion]) }}';
                }
            });
        @endif
    @endif
</script>
@endsection
