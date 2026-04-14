@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Lista de Usuarios</h2>
    <div>
        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nuevo Usuario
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
                        <th>1er Nombre</th>
                        <th>2do Nombre</th>
                        <th>1er Apellido</th>
                        <th>2do Apellido</th>
                        <th>EPS</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->Id }}</td>
                        <td>{{ $usuario->Identificacion }}</td>
                        <td>{{ $usuario->Primer_nombre }}</td>
                        <td>{{ $usuario->Segundo_nombre }}</td>
                        <td>{{ $usuario->Primer_apellido }}</td>
                        <td>{{ $usuario->Segundo_apellido }}</td>
                        <td>{{ $usuario->Aseguradora }}</td>
                        <td>
                            <a href="{{ route('usuarios.show', $usuario->Id) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('usuarios.edit', $usuario->Id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('usuarios.destroy', $usuario->Id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No hay usuarios registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $usuarios->links() }}
        </div>
    </div>
</div>
@endsection