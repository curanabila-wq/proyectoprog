@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">Detalles del Gasto</h1>
                    {{-- Botón para volver al listado --}}
                    <a href="{{ route('gastos.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>
                        Volver al listado
                    </a>
                </div>

                <div class="card-body p-4 p-md-5">

                    {{-- 1. MONTO (Grande y visible) --}}
                    <div class="text-center mb-4">
                        <h4 class="text-muted mb-0">Monto del Gasto</h4>
                        <h1 class="display-4 fw-bold text-danger">
                            ${{ number_format($gasto->monto, 2) }}
                        </h1>
                    </div>

                    <ul class="list-group list-group-flush">
                        
                        {{-- 2. DESCRIPCIÓN (La que quitamos del index) --}}
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="fw-bold">Descripción:</span>
                            <span class="text-end">{{ $gasto->descripcion }}</span>
                        </li>

                        {{-- 3. FECHA --}}
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="fw-bold">Fecha:</span>
                            <span class="text-end">{{ \Carbon\Carbon::parse($gasto->Fecha)->format('d/m/Y') }}</span>
                        </li>

                        {{-- 4. CATEGORÍA --}}
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="fw-bold">Categoría:</span>
                            <span class="badge fs-6" style="background-color: #0d6efd; color: white;">
                                {{ $gasto->categoria->tipogasto ?? 'Sin Categoría' }}
                            </span>
                        </li>

                        {{-- 5. FORMA DE PAGO --}}
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="fw-bold">Forma de Pago:</span>
                            <span class="text-end">{{ $gasto->formaDePago->TipoFormaPago ?? 'N/A' }}</span>
                        </li>
                    </ul>

                    {{-- 6. INFORMACIÓN DE TRANSFERENCIA (Solo si existe) --}}
                    @if ($gasto->transferencia)
                        <div class="mt-4 p-3 rounded" style="background-color: #f8f9fa; border-left: 4px solid #0d6efd;">
                            <h5 class="mb-3">Datos de la Transferencia</h5>
                            <ul class="list-group list-group-flush bg-transparent">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                    <span class="fw-bold">Alias/CBU/CVU:</span>
                                    <span class="text-end">{{ $gasto->transferencia->aliasdestinatario }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent">
                                    <span class="fw-bold">Destinatario:</span>
                                    <span class="text-end">{{ $gasto->transferencia->destinatario }}</span>
                                </li>
                            </ul>
                        </div>
                    @endif

                </div>

                {{-- 7. PIE DE TARJETA CON BOTONES DE ACCIÓN --}}
                <div class="card-footer bg-white d-flex justify-content-end gap-2">

                    {{-- ¡NUEVO BOTÓN DE EXPORTAR! --}}
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownExportar" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-download me-2"></i>
                            Exportar
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownExportar">
                            <li>
                                <a class="dropdown-item" href="{{ route('gastos.export.pdf', $gasto->idGastos) }}">
                                    <i class="bi bi-file-earmark-pdf-fill me-2"></i> Exportar a PDF
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('gastos.export.csv', $gasto->idGastos) }}">
                                    <i class="bi bi-filetype-csv me-2"></i> Exportar a CSV
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    {{-- Botones existentes --}}
                    <a href="{{ route('gastos.edit', $gasto->idGastos) }}" class="btn btn-primary">
                        <i class="bi bi-pencil-fill me-2"></i>
                        Editar
                    </a>
                    <form action="{{ route('gastos.destroy', $gasto->idGastos) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este gasto?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash-fill me-2"></i>
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection