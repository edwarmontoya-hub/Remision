@extends('layouts.app')

@section('title', 'Actualizar Contraseña')

@section('content')
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center" style="background: linear-gradient(135deg, #EB7711 0%, #008400 100%); color: white;">
                    <h4><i class="bi bi-key"></i> Actualizar Contraseña</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('guardar-contrasena') }}">
                        @csrf
                        <input type="hidden" name="login" value="{{ $user->login }}">
                        
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <input type="text" class="form-control" value="{{ $user->login }}" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contraseña Actual</label>
                            <input type="text" class="form-control" value="{{ $user->clave }}" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label for="clave_nueva" class="form-label">Nueva Contraseña</label>
                            <input type="text" class="form-control" id="clave_nueva" name="clave_nueva" required>
                            @error('clave_nueva')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirmar_clave" class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="text" class="form-control" id="confirmar_clave" name="confirmar_clave" required>
                            @error('confirmar_clave')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Guardar Nueva Contraseña</button>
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
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: '{{ session('success') }}',
            confirmButtonColor: '#EB7711'
        }).then(() => {
            window.location.href = '{{ route("listar-contrasena") }}';
        });
    @endif
    
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '@foreach($errors->all() as $error){{ $error }}@endforeach',
            confirmButtonColor: '#EB7711'
        });
    @endif
</script>
@endsection
