@extends('layouts.app')

@section('title', 'Remisiones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-file-text"></i> Lista de Remisiones</h2>
    <div>
        <a href="{{ route('remisiones.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nueva Remisión
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Identificación</th>
                        <th>Nombre</th>
                        <th>Programa</th>
                        <th>Fecha Visita</th>
                        <th>Fecha Digitación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($remisiones as $remision)
                    <tr>
                        <td>{{ $remision->Id }}</td>
                        <td>{{ $remision->Identificacion }}</td>
                        <td>{{ $remision->Nombre }} {{ $remision->Apellido }}</td>
                        <td>{{ $remision->Programa }}</td>
                        <td>{{ $remision->Fecha_visita }}</td>
                        <td>{{ $remision->Fecha_digitacion }}</td>
                        <td>
                            <a href="{{ route('remisiones.show', $remision->Id) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('remisiones.edit', $remision->Id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('remisiones.destroy', $remision->Id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta remisión?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay remisiones registradas</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $remisiones->links() }}
        </div>
    </div>
</div>
@endsection