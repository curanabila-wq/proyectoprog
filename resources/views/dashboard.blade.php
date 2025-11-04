{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app') {{-- <-- ¡Sigue usando 'app', que ahora es la plantilla nueva! --}}

@section('content')

    {{-- Mensaje de éxito (si vienes de crear un gasto/ingreso) --}}
    @if (session('success'))
        <div class="alert alert-success text-center" role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- 2. Tarjetas de Resumen (Parte de "Analítica") --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow border-0 text-center h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total Ingresos</h5>
                    <p class="card-text h2 fw-bold text-success">${{ number_format($totalIngresos, 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow border-0 text-center h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total Gastos</h5>
                    <p class="card-text h2 fw-bold text-danger">${{ number_format($totalGastos, 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow border-0 text-center h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted">Balance General</h5>
                    <p class="card-text h2 fw-bold {{ $balance >= 0 ? 'text-primary' : 'text-danger' }}">
                        ${{ number_format($balance, 2) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

{{-- ¡BLOQUE DE HTML ACTUALIZADO! --}}
    <div class="card-header bg-white border-0 d-flex flex-wrap justify-content-between align-items-center">
        <h3 class="h5 mb-0">Gastos por Categoría</h3>
        
        <div class="d-flex flex-wrap gap-2"> {{-- Contenedor para ambos selectores --}}
            
            {{-- Selector de DATOS (Categoría / Forma de Pago) --}}
            <div class="btn-group btn-group-sm" role="group" aria-label="Selector de Datos">
                <input type="radio" class="btn-check" name="dataType" id="dataTypeCategory" value="category" autocomplete="off" checked>
                <label class="btn btn-outline-secondary" for="dataTypeCategory">
                    <i class="bi bi-tags-fill me-1"></i> Categoría
                </label>

                <input type="radio" class="btn-check" name="dataType" id="dataTypeFormaPago" value="formaPago" autocomplete="off">
                <label class="btn btn-outline-secondary" for="dataTypeFormaPago">
                    <i class="bi bi-credit-card-fill me-1"></i> Forma de Pago
                </label>
            </div>

            {{-- Selector de TIPO (Barras / Torta) --}}
            <div class="btn-group btn-group-sm" role="group" aria-label="Selector de Gráfico">
                <input type="radio" class="btn-check" name="chartType" id="chartBar" value="bar" autocomplete="off" checked>
                <label class="btn btn-outline-primary" for="chartBar">
                    <i class="bi bi-bar-chart-fill me-1"></i> Barras
                </label>

                <input type="radio" class="btn-check" name="chartType" id="chartPie" value="pie" autocomplete="off">
                <label class="btn btn-outline-primary" for="chartPie">
                    <i class="bi bi-pie-chart-fill me-1"></i> Torta
                </label>
            </div>
        </div>
    </div>
    <div class="card-body">
        {{-- Aquí es donde se dibujará el gráfico --}}
        <canvas id="expenseChart" style="max-height: 400px;"></canvas>
    </div>
</div>
    
    
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        
        // 1. Obtenemos TODOS los datos pasados desde el controlador
        const chartDataSets = {
            category: {
                labels: @json($categoryLabels),
                data: @json($categoryData)
            },
            formaPago: {
                labels: @json($formaPagoLabels),
                data: @json($formaPagoData)
            }
        };

        // 2. Referencia al <canvas>
        const ctx = document.getElementById('expenseChart').getContext('2d');
        
        // Variable para guardar la instancia del gráfico
        let expenseChart; 
        
        // Variables para guardar el estado actual
        let currentChartType = 'bar';
        let currentDataType = 'category';

        // 3. Función ÚNICA para crear/actualizar el gráfico
        function updateChart() {
            
            // Si ya existe un gráfico, lo destruimos
            if (expenseChart) {
                expenseChart.destroy();
            }

            // Seleccionamos el conjunto de datos correcto
            const currentData = chartDataSets[currentDataType];

            // Colores
            const backgroundColors = [
                '#0d6efd', '#dc3545', '#ffc107', '#198754', 
                '#6f42c1', '#fd7e14', '#20c997', '#6610f2',
                '#0dcaf0', '#d63384'
            ];

            // 4. Creamos la nueva instancia de Chart.js
            expenseChart = new Chart(ctx, {
                type: currentChartType, // usa el estado actual
                data: {
                    labels: currentData.labels, // usa los labels correctos
                    datasets: [{
                        label: 'Total Gastado',
                        data: currentData.data, // usa los data correctos
                        backgroundColor: backgroundColors,
                        borderColor: '#fff',
                        borderWidth: (currentChartType === 'pie') ? 2 : 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: (currentChartType === 'pie') 
                        }
                    },
                    scales: {
                        x: { display: (currentChartType === 'bar') },
                        y: { display: (currentChartType === 'bar') }
                    }
                }
            });
        }

        // 5. Event listener para el TIPO de gráfico (bar/pie)
        $('input[name="chartType"]').on('change', function() {
            currentChartType = this.value; // Actualiza el estado
            updateChart(); // Re-dibuja el gráfico
        });

        // 6. Event listener para los DATOS (category/formaPago)
        $('input[name="dataType"]').on('change', function() {
            currentDataType = this.value; // Actualiza el estado
            updateChart(); // Re-dibuja el gráfico
        });

        // 7. Renderizamos el gráfico por primera vez
        updateChart();

    });
</script>
@endpush