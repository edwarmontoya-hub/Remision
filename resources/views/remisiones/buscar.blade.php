@extends('layouts.app')

@section('title', 'Buscar Remisiones')

@section('content')
<h2><i class="bi bi-search"></i> Buscar Remisiones</h2>

<form method="GET" action="{{ route('remisiones.buscar') }}" class="mb-4">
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
                        <th>Nombre</th>
                        <th>Programa</th>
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
                        <td>{{ $remision->Fecha_digitacion }}</td>
                        <td>
                            <a href="{{ route('remisiones.show', $remision->Id) }}" class="btn btn-sm btn-info">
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
            {{ $remisiones->links() }}
        </div>
    </div>
</div>
@endsection