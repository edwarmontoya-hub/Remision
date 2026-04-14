@extends('layouts.app')

@section('title', 'Lista de Contraseñas')

@section('content')
<div class="container">
    <h2 class="mt-4"><i class="bi bi-key"></i> Lista de Contraseñas</h2>
    
    <div class="card mt-3">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Tipo</th>
                        <th>Contraseña</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $user)
                    <tr>
                        <td>{{ $user->login }}</td>
                        <td>{{ $user->tipo }}</td>
                        <td>{{ $user->clave }}</td>
                        <td>
                            <a href="{{ route('actualizar-contrasena', $user->login) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i> Actualizar
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
