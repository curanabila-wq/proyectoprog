@extends('layouts.app')

@section('content')
{{-- Contenedor principal para limitar el ancho --}}
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card shadow-lg border-0">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">Listado de Gastos</h1>
                    <a href="{{ route('gastos.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle-fill me-2"></i>
                        Agregar Nuevo Gasto
                    </a>
                </div>

                <div class="card-body">

                    {{-- 1. El Botón de Filtros Colapsable --}}
                    <p>
                        <a class="btn btn-outline-primary fw-bold" data-bs-toggle="collapse" href="#collapseFiltros" role="button" aria-expanded="false" aria-controls="collapseFiltros">
                            <i class="bi bi-funnel me-2"></i>
                            Mostrar / Ocultar Filtros
                        </a>
                    </p>

                    {{-- 2. El Contenido Colapsable --}}
                    <div class="collapse mb-4" id="collapseFiltros">
                        <div class="card card-body border-0 shadow-sm" style="background-color: #f8f9fa;">
                            <form method="GET" action="{{ route('gastos.index') }}">
                                
                                <div class="row g-3">
                                    {{-- Filtro Categoría --}}
                                    <div class="col-md-4">
                                        <label for="categoria_id" class="form-label">Categoría</label>
                                        <select name="categoria_id" id="categoria_id" class="form-select">
                                            <option value="">Todas las categorías</option>
                                            @foreach($categorias as $categoria)
                                                <option value="{{ $categoria->idcatgastos }}" 
                                                        {{ request('categoria_id') == $categoria->idcatgastos ? 'selected' : '' }}>
                                                    {{ $categoria->tipogasto }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    {{-- Filtro Forma de Pago --}}
                                    <div class="col-md-4">
                                        <label for="forma_pago_id" class="form-label">Forma de Pago</label>
                                        <select name="forma_pago_id" id="forma_pago_id" class="form-select">
                                            <option value="">Todas las formas</option>
                                            @foreach($formasDePago as $forma)
                                                <option value="{{ $forma->idFormasPago }}"
                                                        {{ request('forma_pago_id') == $forma->idFormasPago ? 'selected' : '' }}>
                                                    {{ $forma->TipoFormaPago }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    {{-- Filtro Rango de Monto --}}
                                    <div class="col-md-4">
                                        <label for="monto_rango" class="form-label">Rango de Monto</label>
                                        <select name="monto_rango" id="monto_rango" class="form-select">
                                            <option value="">Cualquier monto</option>
                                            <option value="0-25000" {{ request('monto_rango') == '0-25000' ? 'selected' : '' }}>
                                                $0 - $25.000
                                            </option>
                                            <option value="25000-50000" {{ request('monto_rango') == '25000-50000' ? 'selected' : '' }}>
                                                $25.000,01 - $50.000
                                            </option>
                                            <option value="50000-100000" {{ request('monto_rango') == '50000-100000' ? 'selected' : '' }}>
                                                $50.000,01 - $100.000
                                            </option>
                                            <option value="100000+" {{ request('monto_rango') == '100000+' ? 'selected' : '' }}>
                                                Más de $100.000
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <hr class="my-3">
                                
                                <div class="row">
                                    <div class="col-12 text-end">
                                        <a href="{{ route('gastos.index') }}" class="btn btn-outline-secondary">
                                            <i class="bi bi-x-lg me-1"></i> Limpiar
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-search me-1"></i> Filtrar
                                        </button>
                                    </div>
                                </div>
                                
                            </form>
                        </div>
                    </div>
                    {{-- Fin del Formulario de Filtros --}}


                    {{-- La tabla de gastos --}}
                    <div class="table-responsive">
                        <table id="tabla-gastos" class="table table-hover align-middle">
                            
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">Monto</th>
                                    <th scope="col">Categoría</th>
                                    <th scope="col">Forma de Pago</th>
                                    <th scope="col">Fecha</th>
                                    <th scope="col" class="text-end">Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($gastos as $gasto)
                                    <tr>
                                        <td class="fw-bold text-danger">
                                            ${{ number_format($gasto->monto, 2) }}
                                        </td>
                                        <td>
                                            <span class="badge" style="background-color: #0d6efd; color: white;">
                                                {{ $gasto->categoria->tipogasto ?? 'Sin Categoría' }}
                                            </span>
                                        </td>
                                        <td>{{ $gasto->formaDePago->TipoFormaPago ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($gasto->Fecha)->format('d/m/Y') }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('gastos.show', $gasto->idGastos) }}" class="btn btn-outline-info btn-sm" title="Ver Detalles">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end h5">Total General:</th>
                                    <th class="text-end h5 text-danger">${{ number_format($totalGastos, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- El script de DataTables --}}
<script>
    $(document).ready(function () {
        $('#tabla-gastos').DataTable({
            
            "destroy": true,
            
            "searching": false, 
            
            "language": {
                // "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json", // Reemplazamos el CDN
                "emptyTable": "Aún no hay gastos registrados",
                
                // --- ¡TRADUCCIONES A ESPAÑOL! ---
                // Para "Show X entries"
                "lengthMenu": "Mostrar _MENU_ registros",
                // Para "Showing 1 to X of Y entries"
                "info": "Mostrando del _START_ al _END_ de _TOTAL_ registros",
                // Para "Showing 0 to 0 of 0 entries"
                "infoEmpty": "Mostrando 0 registros",
                // Para "(filtered from X total entries)"
                "infoFiltered": "(filtrado de _MAX_ registros totales)",
                // Para los botones de paginación
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                },
                // Para "No matching records found"
                "zeroRecords": "No se encontraron resultados que coincidan"
                // --- FIN DE TRADUCCIONES ---
            },
            "columnDefs": [
                { "orderable": false, "targets": 4 } // Columna 4 (Acciones)
            ],
            "order": [[ 3, "desc" ]] // Ordenar por Columna 3 (Fecha)
        });

        // Script para mostrar el Toast (si existe)
        var successMessage = @json(session('success'));
        if (successMessage) {
            $('#toast-message-body').text(successMessage);
            var toastEl = document.getElementById('successToast');
            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    });
</script>
@endpush