@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header text-center" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
                    <h4><i class="bi bi-hospital"></i> Sistema de Remisiones</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo de Usuario</label>
                            <select class="form-select" id="tipo" name="tipo" required>
                                <option value="">Seleccionar tipo de usuario</option>
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo }}" {{ old('tipo') == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="login" class="form-label">Usuario</label>
                            <select class="form-select" id="login" name="login" required>
                                <option value="">Seleccione un usuario</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="clave" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="clave" name="clave" required>
                        </div>
                        @if($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('tipo').addEventListener('change', function() {
    const tipo = this.value;
    const usuarioSelect = document.getElementById('login');
    usuarioSelect.innerHTML = '<option value="">Seleccione un usuario</option>';
    
    if (tipo) {
        fetch('/get-usuarios?tipo=' + encodeURIComponent(tipo))
            .then(response => response.json())
            .then(data => {
                data.forEach(function(login) {
                    const option = document.createElement('option');
                    option.value = login;
                    option.textContent = login;
                    usuarioSelect.appendChild(option);
                });
            })
            .catch(function(error) {
                console.error('Error:', error);
            });
    }
});
</script>
@endsection