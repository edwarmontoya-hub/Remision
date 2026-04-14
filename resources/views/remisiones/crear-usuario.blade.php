@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
<div class="container">
    <h2 class="mt-4"><i class="bi bi-person-plus"></i> Crear Usuario</h2>
    
    <div class="card mt-3">
        <div class="card-body">
            <form method="POST" action="{{ route('remisiones.crear-usuario') }}">
                @csrf
                <input type="hidden" name="Identificacion" value="{{ $identificacion }}">
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Tipo_id" class="form-label">Tipo ID</label>
                            <select class="form-select" id="Tipo_id" name="Tipo_id">
                                <option value="">Seleccionar</option>
                                <option value="CC">Cédula</option>
                                <option value="TI">Tarjeta Identidad</option>
                                <option value="RC">Registro Civil</option>
                                <option value="CE">Cédula Extranjería</option>
                                <option value="PA">Pasaporte</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Identificación</label>
                            <input type="text" class="form-control" value="{{ $identificacion }}" readonly>
                            <input type="hidden" name="Identificacion" value="{{ $identificacion }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Sexo" class="form-label">Sexo</label>
                            <select class="form-select" id="Sexo" name="Sexo">
                                <option value="">Seleccionar</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Fecha_nacimiento" class="form-label">Fecha Nacimiento</label>
                            <input type="date" class="form-control" id="Fecha_nacimiento" name="Fecha_nacimiento">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Primer_nombre" class="form-label">Primer Nombre *</label>
                            <input type="text" class="form-control" id="Primer_nombre" name="Primer_nombre" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Segundo_nombre" class="form-label">Segundo Nombre</label>
                            <input type="text" class="form-control" id="Segundo_nombre" name="Segundo_nombre">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Primer_apellido" class="form-label">Primer Apellido *</label>
                            <input type="text" class="form-control" id="Primer_apellido" name="Primer_apellido" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Segundo_apellido" class="form-label">Segundo Apellido</label>
                            <input type="text" class="form-control" id="Segundo_apellido" name="Segundo_apellido">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="Telefono" name="Telefono">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Celular" class="form-label">Celular</label>
                            <input type="text" class="form-control" id="Celular" name="Celular">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="Direccion" name="Direccion">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Barrio" class="form-label">Barrio</label>
                            <select class="form-select" id="Barrio" name="Barrio">
                                <option value="">Seleccionar</option>
                                @foreach($barrios as $barrio)
                                    <option value="{{ $barrio->Codigo }}">{{ $barrio->descripcion }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="Identificacion_cotizante" class="form-label">ID Cotizante</label>
                            <input type="text" class="form-control" id="Identificacion_cotizante" name="Identificacion_cotizante">
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{ route('remisiones.buscar-actualizar') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Crear Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: '{{ session('success') }}',
            confirmButtonColor: '#EB7711'
        });
    @endif
</script>
@endsection
