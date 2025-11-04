@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h1 class="h3 mb-0">Editar Gasto</h1>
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
                    
                    <form method="POST" action="{{ route('gastos.update', $gasto->idGastos) }}">
                        @csrf 
                        @method('PUT') 
                        
                        {{-- Campo Monto --}}
                        <div class="mb-3">
                            <label for="monto" class="form-label">Monto:</label>
                            <input type="number" step="0.01" id="monto" name="monto" 
                                   class="form-control" value="{{ old('monto', $gasto->monto) }}" required autofocus>
                        </div>

                        {{-- Campo Descripción --}}
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción:</label>
                            <input type="text" id="descripcion" name="descripcion" 
                                   class="form-control" value="{{ old('descripcion', $gasto->descripcion) }}" required>
                        </div>
                        
                        {{-- Dropdown Categoría --}}
                        <div class="mb-3">
                            <label for="CATGASTOS_idcatgastos" class="form-label">Categoría:</label>
                            <select id="CATGASTOS_idcatgastos" name="CATGASTOS_idcatgastos" 
                                    class="form-select @error('CATGASTOS_idcatgastos') is-invalid @enderror" required>
                                
                                <option value="" disabled>Elige una categoría</option>
                                
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->idcatgastos }}" 
                                            {{ old('CATGASTOS_idcatgastos', $gasto->CATGASTOS_idcatgastos) == $categoria->idcatgastos ? 'selected' : '' }}>
                                        {{ $categoria->tipogasto }}
                                    </option>
                                @endforeach
                            </select>
                            
                            @error('CATGASTOS_idcatgastos')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
              
                        {{-- Dropdown Forma de Pago --}}
                        <div class="mb-3">
                            <label for="FORMASDEPAGO_idFormasPago" class="form-label">Forma de Pago:</label>
                            <select id="FORMASDEPAGO_idFormasPago" name="FORMASDEPAGO_idFormasPago" 
                                    class="form-select @error('FORMASDEPAGO_idFormasPago') is-invalid @enderror" required>
                                
                                <option value="" disabled>Elige una forma de pago</option>
                                
                                @foreach ($formasDePago as $forma)
                                    <option value="{{ $forma->idFormasPago }}" 
                                            {{ old('FORMASDEPAGO_idFormasPago', $gasto->FORMASDEPAGO_idFormasPago) == $forma->idFormasPago ? 'selected' : '' }}
                                            data-requires-info="{{ (int)$forma->AgregarInformacion }}">
                                        {{ $forma->TipoFormaPago }}
                                    </option>
                                @endforeach
                            </select>
                            
                            @error('FORMASDEPAGO_idFormasPago')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- ¡BLOQUE DE TRANSFERENCIA CON DATOS CARGADOS! --}}
                        <div id="info-transferencia-bloque" style="display: none; border-left: 4px solid #0d6efd; padding-left: 15px; margin-bottom: 1rem; background-color: #f8f9fa;">
                            <div class="mb-3">
                                <label for="aliasdestinatario" class="form-label">Alias o CBU/CVU:</label>
                                {{-- ESTA LÍNEA CARGA EL DATO --}}
                                <input type="text" id="aliasdestinatario" name="aliasdestinatario" class="form-control" 
                                       value="{{ old('aliasdestinatario', $gasto->transferencia->aliasdestinatario ?? '') }}">
                            </div>
                            <div class="mb-3">
                                <label for="destinatario" class="form-label">Nombre del Destinatario:</label>
                                {{-- ESTA LÍNEA CARGA EL DATO --}}
                                <input type="text" id="destinatario" name="destinatario" class="form-control" 
                                       value="{{ old('destinatario', $gasto->transferencia->destinatario ?? '') }}">
                            </div>
                        </div>
                        
                        {{-- Campo Fecha --}}
                        <div class="mb-3">
                            <label for="Fecha" class="form-label">Fecha:</label>
                            <input type="date" id="Fecha" name="Fecha" 
                                   class="form-control" value="{{ old('Fecha', $gasto->Fecha) }}" required>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Actualizar Gasto</button>
                        </div>

                        <div class="text-center mt-3">
                            <a href="{{ route('gastos.index') }}" class="text-muted">Cancelar y volver al listado</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- SCRIPT CORREGIDO Y LIMPIO --}}
<script>
    $(document).ready(function() {
        // Elementos del DOM
        const formaDePagoSelect = $('#FORMASDEPAGO_idFormasPago'); // <-- ID Corregido
        const infoTransferenciaBloque = $('#info-transferencia-bloque');
        const aliasInput = $('#aliasdestinatario');
        const nombreInput = $('#destinatario');

        function toggleInfoBloque() {
            const selectedOption = formaDePagoSelect.find('option:selected');
            const requiresInfo = selectedOption.data('requires-info');

            if (requiresInfo == 1) {
                // Muestra el bloque
                infoTransferenciaBloque.slideDown();
                aliasInput.prop('required', true); 
                nombreInput.prop('required', true);
            } else {
                // Oculta el bloque
                infoTransferenciaBloque.slideUp();
                aliasInput.prop('required', false); 
                nombreInput.prop('required', false);
            }
        }

        // 1. Ejecutamos la función cuando cambia el select
        formaDePagoSelect.on('change', toggleInfoBloque);

        // 2. Ejecutamos la función al cargar la página (para mostrar/ocultar al inicio)
        toggleInfoBloque();
    });
</script>
@endpush