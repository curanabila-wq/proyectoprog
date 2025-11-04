@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h1 class="h3 mb-0">Editar Ingreso</h1>
                </div>
                <div class="card-body p-4 p-md-5">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('ingresos.update', $ingreso->idingreso) }}">
                        @csrf 
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="montoingreso" class="form-label">Monto:</label>
                            <input type="number" step="0.01" id="montoingreso" name="montoingreso" 
                                   class="form-control" value="{{ old('montoingreso', $ingreso->montoingreso) }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="desc" class="form-label">Descripción (Opcional):</label>
                            <input type="text" id="desc" name="desc" 
                                   class="form-control" value="{{ old('desc', $ingreso->desc) }}">
                        </div>
              
                        <div class="mb-3">
                            <label for="FechaIngreso" class="form-label">Fecha:</label>
                            {{-- ¡CORRECCIÓN AQUÍ! --}}
                            {{-- Era $ingreso->fecha, ahora es $ingreso->FechaIngreso --}}
                            <input type="date" id="FechaIngreso" name="FechaIngreso" 
                                   class="form-control" value="{{ old('FechaIngreso', $ingreso->FechaIngreso) }}" required>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Actualizar Ingreso</button>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('ingresos.index') }}" class="text-muted">Cancelar y volver al listado</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection