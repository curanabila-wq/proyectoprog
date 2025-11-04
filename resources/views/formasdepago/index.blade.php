@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        
        {{-- COLUMNA PARA EL FORMULARIO DE CREACIÓN --}}
        <div class="col-md-4">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center">
                    <h1 class="h4 mb-0">Nueva Forma de Pago</h1>
                </div>
                <div class="card-body p-4">
                    
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('formasdepago.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="TipoFormaPago" class="form-label">Nombre:</label>
                            <input type="text" id="TipoFormaPago" name="TipoFormaPago" 
                                   class="form-control @error('TipoFormaPago') is-invalid @enderror" 
                                   value="{{ old('TipoFormaPago') }}" required autofocus>
                            
                            @error('TipoFormaPago')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Guardar Forma de Pago</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- COLUMNA PARA LA LISTA --}}
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white text-center">
                    <h1 class="h4 mb-0">Formas de Pago Existentes</h1>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($formasDePago as $forma)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $forma->TipoFormaPago }}
                                
                                <div>
                                    <a href="#" class="btn btn-sm btn-outline-primary disabled">Editar</a>
                                    <a href="#" class="btn btn-sm btn-outline-danger disabled">Borrar</a>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted">
                                No hay formas de pago registradas.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection