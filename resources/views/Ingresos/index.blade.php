@extends('layouts.app')

@section('content')
<div class="card shadow-lg border-0">
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
        <h1 class="h3 mb-0">Listado de Ingresos</h1>
        <a href="{{ route('ingresos.create') }}" class="btn btn-primary"> 
            <i class="bi bi-plus-circle-fill me-2"></i>
            Agregar Nuevo Ingreso
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table id="tabla-ingresos" class="table table-hover align-middle">
                
                {{-- <thead> TIENE 4 <th> --}}
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Monto</th>
                        <th scope="col">Descripción</th>
                        <th scope="col">Fecha</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>

                {{-- (AQUÍ ESTABA EL <thead> DUPLICADO QUE SE ELIMINÓ) --}}
                
               <tbody>
    @foreach ($ingresos as $ingreso)  {{-- <-- CAMBIO 1 --}}
        <tr>
            <td class="fw-bold text-success">
                ${{ number_format($ingreso->montoingreso, 2) }}
            </td>
            <td>{{ $ingreso->desc ?? 'Ingreso' }}</td>
            <td>{{ \Carbon\Carbon::parse($ingreso->FechaIngreso)->format('d/m/Y') }}</td>
            <td class="text-end">
                <a href="{{ route('ingresos.edit', $ingreso->idingreso) }}" class="btn btn-outline-primary btn-sm" title="Editar">
                    <i class="bi bi-pencil-fill"></i>
                </a>
                <form action="{{ route('ingresos.destroy', $ingreso->idingreso) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este ingreso?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Eliminar">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </form>
            </td>
        </tr>
    @endforeach {{-- <-- CAMBIO 2 (No hay @empty) --}}
</tbody>

                {{-- <tfoot> AHORA ESTÁ DESPUÉS DE <tbody> --}}
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-end h5">Total General:</th>
                        <th class="text-end h5 text-success">${{ number_format($totalIngresos, 2) }}</th> 
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabla-ingresos').DataTable({ 
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                "emptyTable": "Aún no hay ingresos registrados"
            },
            "columnDefs": [
                { "orderable": false, "targets": 3 } // <-- COLUMNA 3 (Acciones)
            ],
            "order": [[ 2, "desc" ]] // <-- ORDENAR POR COLUMNA 2 (Fecha)
        });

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