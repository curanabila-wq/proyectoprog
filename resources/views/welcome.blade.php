@extends('layouts.guest')


@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="card shadow-lg border-0">
                <div class="card-body p-5 text-center">

                    {{-- ¡AQUÍ ESTÁ TU LOGO! --}}
                   {{-- Reducimos el margen de abajo a 2 --}}
<img src="{{ asset('images/logo.png') }}" ... class="img-fluid mb-2" ...>
                    
{{-- Reducimos el margen de arriba a 3 --}}
<h1 class="display-4 fw-bold mt-3">Bienvenido</h1>
{{-- Reducimos el margen de arriba a 2 --}}
<p class="lead text-muted mt-2 mb-5">
   
</p>
                    {{-- Contenedor de Botones --}}
                    <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                        
                        {{-- Botón 1: Iniciar Sesión --}}
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 py-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Iniciar Sesión
                        </a>
                        
                        {{-- Botón 2: Registrarse --}}
                        <a href="{{ route('register') }}" class="btn btn-success btn-lg px-5 py-3">
                            <i class="bi bi-person-plus-fill me-2"></i>
                            Registrarse
                        </a>
                    </div>
                    
                </div>
            </div>

        </div>
    </div>
</div>
@endsection