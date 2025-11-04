@extends('layouts.guest')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        {{-- Hacemos la tarjeta un poco más estrecha --}}
        <div class="col-md-5">

            {{-- Icono grande de usuario --}}
            <div class="text-center mb-4">
                <i class="bi bi-person-circle text-primary" style="font-size: 6rem;"></i>
            </div>

            <div class="card shadow-lg border-0">
                {{-- Quitamos el header de color, es más limpio --}}
                <div class="card-body p-4 p-md-5"> {{-- Más padding --}}

                    <h2 class="h3 text-center mb-4">Iniciar Sesión</h2>

                    {{-- Mostramos el error de credenciales --}}
                    @if ($errors->has('correo'))
                        <div class="alert alert-danger text-center p-2" role="alert">
                            {{ $errors->first('correo') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf 
                        
                        {{-- Usamos "Input Groups" para los iconos --}}
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">
                                <i class="bi bi-envelope-fill"></i>
                            </span>
                            <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required class="form-control form-control-lg" placeholder="Correo Electrónico" autofocus>
                        </div>
                        
                        <div class="input-group mb-4">
                            <span class="input-group-text" id="basic-addon2">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" id="password" name="password" required class="form-control form-control-lg" placeholder="Contraseña">
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Entrar
                            </button>
                        </div>
                        
                        <div class="text-center mt-4">
                            <p class="mb-0">¿No tienes una cuenta?
                                {{-- Enlazamos a la ruta de registro --}}
                                <a href="{{ route('register') }}" class="fw-bold">Regístrate aquí</a>
                            </p>
                        </div>
                        <div class="text-center mt-3">
                             <a href="{{ route('password.emailForm') }}" class="fw-bold">
                                 ¿Olvidaste tu contraseña?
                             </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection