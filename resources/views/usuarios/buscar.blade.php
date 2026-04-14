@extends('layouts.app')

@section('title', 'Buscar Usuarios')

@section('content')
<h2><i class="bi bi-search"></i> Buscar Usuarios</h2>

<form method="GET" action="{{ route('usuarios.buscar') }}" class="mb-4">
    <div class="row">
        <div class="col-md-8">
            <input type="text" class="form-control" name="q" placeholder="Buscar por identificación, nombre o apellido..." value="{{ $query ?? '' }}">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100">Buscar</button>
        </div>
    </div>
</form>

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
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No se encontraron resultados</td>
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