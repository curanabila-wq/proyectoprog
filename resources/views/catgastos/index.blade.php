@extends('layouts.app')
@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        
        {{-- COLUMNA PARA EL FORMULARIO DE CREACIÓN --}}
        <div class="col-md-4">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center">
                    <h1 class="h4 mb-0">Nueva Categoría</h1>
                </div>
                <div class="card-body p-4">
                    
                    {{-- Mensaje de éxito --}}
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    {{-- Formulario --}}
                    <form method="POST" action="{{ route('catgastos.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="tipogasto" class="form-label">Nombre de la Categoría:</label>
                            <input type="text" id="tipogasto" name="tipogasto" 
                                   class="form-control @error('tipogasto') is-invalid @enderror" 
                                   value="{{ old('tipogasto') }}" required autofocus>
                            
                            @error('tipogasto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Guardar Categoría</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('dashboard') }}" class="text-muted">← Volver al Dashboard</a>
            </div>
        </div>

        {{-- COLUMNA PARA LA LISTA DE CATEGORÍAS --}}
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white text-center">
                    <h1 class="h4 mb-0">Categorías Existentes</h1>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse ($categorias as $categoria)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $categoria->tipogasto }}
                                
                                {{-- (Aquí irán los botones de Editar/Borrar) --}}
                                <div>
                                    <a href="#" class="btn btn-sm btn-outline-primary disabled">Editar</a>
                                    <a href="#" class="btn btn-sm btn-outline-danger disabled">Borrar</a>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">
                                No hay categorías registradas.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection