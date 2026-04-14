@extends('layouts.app')

@section('title', 'Estadísticas')

@section('content')
<h2><i class="bi bi-graph-up"></i> Estadísticas de Remisiones</h2>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h3>{{ $totalRemisiones }}</h3>
                <p class="mb-0">Total de Remisiones</p>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
        <h5 class="mb-0">Remisiones por Programa</h5>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Programa</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($remisionesPorPrograma as $programa)
                <tr>
                    <td>{{ $programa->Programa }}</td>
                    <td>{{ $programa->total }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center">Sin datos</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
        <h5 class="mb-0">Remisiones por Fecha</h5>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($remisionesPorFecha as $fecha)
                <tr>
                    <td>{{ $fecha->fecha }}</td>
                    <td>{{ $fecha->total }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center">Sin datos</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection