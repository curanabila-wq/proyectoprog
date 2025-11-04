@extends('layouts.guest')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center"> {{-- Cambiado a 'success' para registro --}}
                    <h1 class="h3 mb-0">Crear Cuenta</h1>
                </div>
                <div class="card-body p-4 p-md-5">
                    
                    <form method="POST" action="{{ route('usuarios.store') }}">
                        @csrf 
                        
                        <div class="mb-3">
                            <label for="Nombre" class="form-label">Nombre Completo:</label>
                            <input type="text" id="Nombre" name="Nombre" value="{{ old('Nombre') }}" required 
                                   class="form-control @error('Nombre') is-invalid @enderror">
                            @error('Nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- CAMPO DE CORREO CON ERROR --}}
                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo Electrónico:</label>
                            <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required 
                                   class="form-control @error('correo') is-invalid @enderror">
                            {{-- Aquí se mostrará el mensaje "Email ya existente" --}}
                            @error('correo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- CAMPO DE CONTRASEÑA CON ERROR --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña:</label>
                            <input type="password" id="password" name="password" required 
                                   class="form-control @error('password') is-invalid @enderror">
                            {{-- Aquí se mostrará "Las contraseñas no coinciden" --}}
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NUEVO CAMPO "REPETIR CONTRASEÑA" --}}
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Repetir Contraseña:</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required class="form-control">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">Registrarme</button>
                        </div>
                        
                        <div class="text-center mt-4">
                            <p class="mb-0">¿Ya tienes una cuenta?
                                <a href="{{ route('login') }}" class="fw-bold">Inicia sesión</a>
                            </p>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection