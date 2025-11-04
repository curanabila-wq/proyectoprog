<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-g">
    <title>Detalle de Gasto</title>
    {{-- Estilos CSS muy básicos para el PDF --}}
    <style>
        body { font-family: sans-serif; margin: 25px; }
        h1 { font-size: 24px; text-align: center; color: #333; }
        .content { margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .monto { font-size: 28px; font-weight: bold; color: #d9534f; text-align: center; margin-bottom: 20px; }
        .seccion-transferencia { margin-top: 20px; background-color: #f9f9f9; padding: 10px; border-left: 4px solid #0d6efd; }
    </style>
</head>
<body>

    <h1>Detalles del Gasto</h1>

    <div class="monto">
        Monto: ${{ number_format($gasto->monto, 2) }}
    </div>

    <div class="content">
        <table>
            <tr>
                <th>Descripción:</th>
                <td>{{ $gasto->descripcion }}</td>
            </tr>
            <tr>
                <th>Fecha:</th>
                <td>{{ \Carbon\Carbon::parse($gasto->Fecha)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Categoría:</th>
                <td>{{ $gasto->categoria->tipogasto ?? 'Sin Categoría' }}</td>
            </tr>
            <tr>
                <th>Forma de Pago:</th>
                <td>{{ $gasto->formaDePago->TipoFormaPago ?? 'N/A' }}</td>
            </tr>
        </table>

        {{-- Información de Transferencia (Solo si existe) --}}
        @if ($gasto->transferencia)
            <div class="seccion-transferencia">
                <h3 style="margin-top: 0;">Datos de la Transferencia</h3>
                <table>
                    <tr>
                        <th>Alias/CBU/CVU:</th>
                        <td>{{ $gasto->transferencia->aliasdestinatario }}</td>
                    </tr>
                    <tr>
                        <th>Destinatario:</th>
                        <td>{{ $gasto->transferencia->destinatario }}</td>
                    </tr>
                </table>
            </div>
        @endif
    </div>

</body>
</html>