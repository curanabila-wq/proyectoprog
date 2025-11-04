@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            
            {{-- ¡NUEVO! FORMULARIO DE SELECCIÓN DE MESES --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-calendar-range me-2 text-primary"></i>
                        Seleccionar Meses a Comparar
                    </h5>
                </div>
                <div class="card-body" style="background-color: #fcfcfc;">
                    <form method="GET" action="{{ route('comparativa.index') }}">
                        <div class="row g-3 align-items-end">
                            
                            {{-- MES A --}}
                            <div class="col-md-5">
                                <label for="mes_a" class="form-label">Mes A (Principal)</label>
                                <select name="mes_a" id="mes_a" class="form-select">
                                    @foreach($listaMeses as $value => $label)
                                        <option value="{{ $value }}" {{ $value == $mes_a_str ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- MES B --}}
                            <div class="col-md-5">
                                <label for="mes_b" class="form-label">Mes B (Comparar con)</label>
                                <select name="mes_b" id="mes_b" class="form-select">
                                    @foreach($listaMeses as $value => $label)
                                        <option value="{{ $value }}" {{ $value == $mes_b_str ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- BOTÓN --}}
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-search me-1"></i> Comparar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>


            {{-- SECCIÓN DE COMPARATIVA (La que ya tenías, pero con variables actualizadas) --}}
            <div class="card shadow-lg border-0">
                <div class="card-header bg-white border-0">
                    <h1 class="h3 mb-0">Comparativa Mensual</h1>
                    <p class="text-muted mb-0">
                        {{ $fechaA->format('F Y') }} (Mes A) vs. {{ $fechaB->format('F Y') }} (Mes B)
                    </p>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">

                        {{-- COLUMNA: MES A --}}
                        <div class="col-md-4">
                            <div class="card h-100 border-primary border-2 shadow-sm">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0 text-center">Mes A: {{ $fechaA->format('F Y') }}</h5>
                                </div>
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Ingresos</h6>
                                    <p class="h4 fw-bold text-success">${{ number_format($ingresosMesA, 2) }}</p>
                                    <hr>
                                    <h6 class="text-muted">Gastos</h6>
                                    <p class="h4 fw-bold text-danger">${{ number_format($gastosMesA, 2) }}</p>
                                    <hr>
                                    <h6 class="text-muted">Balance</h6>
                                    <p class="h4 fw-bold {{ $balanceMesA >= 0 ? 'text-success' : 'text-danger' }}">
                                        ${{ number_format($balanceMesA, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- COLUMNA: MES B --}}
                        <div class="col-md-4">
                            <div class="card h-100 border-secondary border-2 shadow-sm">
                                <div class="card-header bg-secondary text-white">
                                    <h5 class="mb-0 text-center">Mes B: {{ $fechaB->format('F Y') }}</h5>
                                </div>
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Ingresos</h6>
                                    <p class="h4 fw-bold text-success">${{ number_format($ingresosMesB, 2) }}</p>
                                    <hr>
                                    <h6 class="text-muted">Gastos</h6>
                                    <p class="h4 fw-bold text-danger">${{ number_format($gastosMesB, 2) }}</p>
                                    <hr>
                                    <h6 class="text-muted">Balance</h6>
                                    <p class="h4 fw-bold {{ $balanceMesB >= 0 ? 'text-success' : 'text-danger' }}">
                                        ${{ number_format($balanceMesB, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- COLUMNA: COMPARACIÓN --}}
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm" style="background-color: #f8f9fa;">
                                <div class="card-header bg-white border-0">
                                    <h5 class="mb-0 text-center text-primary">
                                        <i class="bi bi-graph-up-arrow me-2"></i>
                                        Diferencia (A vs B)
                                    </h5>
                                </div>
                                <div class="card-body text-center">
                                    
                                    {{-- Comparación GASTOS --}}
                                    <h6 class="fw-bold">Gastos</h6>
                                    @if($gastosMesB > 0)
                                        @php
                                            $diferencia = $gastosMesA - $gastosMesB;
                                            $porcentaje = ($diferencia / $gastosMesB) * 100;
                                        @endphp
                                        <p class="h5 {{ $diferencia > 0 ? 'text-danger' : 'text-success' }}">
                                            {{ $diferencia > 0 ? 'Aumentaron' : 'Disminuyeron' }}
                                            <span class="fw-bold">{{ number_format(abs($porcentaje), 0) }}%</span>
                                        </p>
                                        <small class="text-muted">(${{ number_format($diferencia, 2) }})</small>
                                    @else
                                        <p class="text-muted">No hay datos de gastos en Mes B.</p>
                                    @endif
                                    
                                    <hr>

                                    {{-- Comparación INGRESOS --}}
                                    <h6 class="fw-bold">Ingresos</h6>
                                    @if($ingresosMesB > 0)
                                        @php
                                            $diferencia = $ingresosMesA - $ingresosMesB;
                                            $porcentaje = ($diferencia / $ingresosMesB) * 100;
                                        @endphp
                                        <p class="h5 {{ $diferencia > 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $diferencia > 0 ? 'Aumentaron' : 'Disminuyeron' }}
                                            <span class="fw-bold">{{ number_format(abs($porcentaje), 0) }}%</span>
                                        </p>
                                        <small class="text-muted">(${{ number_format($diferencia, 2) }})</small>
                                    @else
                                        <p class="text-muted">No hay datos de ingresos en Mes B.</p>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- ¡NUEVA SECCIÓN DE GRÁFICOS DETALLADOS! --}}
            <div class="row g-4 mt-4">
                
                {{-- GRÁFICOS MES A --}}
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white border-0">
                            <h5 class="mb-0">Detalle Mes A: {{ $fechaA->format('F Y') }}</h5>
                        </div>
                        <div class="card-body">
                            <h6 class="text-center text-muted">Gastos por Categoría</h6>
                            <canvas id="chartACategory" style="max-height: 300px;"></canvas>
                            <hr class="my-4">
                            <h6 class="text-center text-muted">Gastos por Forma de Pago</h6>
                            <canvas id="chartAFormaPago" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>

                {{-- GRÁFICOS MES B --}}
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white border-0">
                            <h5 class="mb-0">Detalle Mes B: {{ $fechaB->format('F Y') }}</h5>
                        </div>
                        <div class="card-body">
                            <h6 class="text-center text-muted">Gastos por Categoría</h6>
                            <canvas id="chartBCategory" style="max-height: 300px;"></canvas>
                            <hr class="my-4">
                            <h6 class="text-center text-muted">Gastos por Forma de Pago</h6>
                            <canvas id="chartBFormaPago" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection


{{-- ¡NUEVO SCRIPT JAVASCRIPT! --}}
@push('scripts')
<script>
    $(document).ready(function() {
        
        // Colores base para los gráficos
        const backgroundColors = [
            '#0d6efd', '#dc3545', '#ffc107', '#198754', 
            '#6f42c1', '#fd7e14', '#20c997', '#6610f2',
            '#0dcaf0', '#d63384'
        ];

        /**
         * Función auxiliar para crear gráficos de Torta (Pie)
         */
        function createPieChart(canvasId, labels, data, chartTitle) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            
            // Si no hay datos, muestra un mensaje
            if (data.length === 0) {
                const canvas = document.getElementById(canvasId);
                ctx.font = "16px Arial";
                ctx.fillStyle = "#999";
                ctx.textAlign = "center";
                ctx.fillText("Sin datos para este mes.", canvas.width / 2, canvas.height / 2);
                return;
            }

            new Chart(ctx, {
                type: 'pie', // Usamos 'pie' (torta) que es mejor para "partes de un todo"
                data: {
                    labels: labels,
                    datasets: [{
                        label: chartTitle,
                        data: data,
                        backgroundColor: backgroundColors,
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            display: true
                        }
                    }
                }
            });
        }

        // --- INICIALIZAR LOS 4 GRÁFICOS ---
        
        // Gráficos Mes A
        createPieChart('chartACategory', @json($labelsCatA), @json($dataCatA), 'Gastos por Categoría (Mes A)');
        createPieChart('chartAFormaPago', @json($labelsFormaA), @json($dataFormaA), 'Gastos por Forma de Pago (Mes A)');

        // Gráficos Mes B
        createPieChart('chartBCategory', @json($labelsCatB), @json($dataCatB), 'Gastos por Categoría (Mes B)');
        createPieChart('chartBFormaPago', @json($labelsFormaB), @json($dataFormaB), 'Gastos por Forma de Pago (Mes B)');
    });
</script>
@endpush