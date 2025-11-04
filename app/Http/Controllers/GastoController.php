<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gasto;
use App\Models\CatGasto;
use Illuminate\Support\Facades\Auth;
use App\Models\FormaDePago;
use App\Models\Transferencia;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GastoController extends Controller
{
    /**
     * NUEVO: Muestra la lista de gastos del usuario.
     */
    /**
     * Muestra la lista de gastos del usuario.
     */
   /**
     * Muestra la lista de gastos del usuario.
     */
    /**
 * Muestra la lista de gastos del usuario (CON FILTROS).
 */
/**
     * Muestra la lista de gastos del usuario (CON FILTROS por RANGO).
     */
    public function index(Request $request) 
    {
        // 1. Obtenemos los catálogos para los menús desplegables del filtro
        $categorias = CatGasto::all();
        $formasDePago = FormaDePago::all();

        // 2. Preparamos la consulta base (solo gastos del usuario)
        $gastosQuery = Auth::user()->gastos();

        // 3. APLICAMOS LOS FILTROS
        // Filtrar por Categoría
        if ($request->filled('categoria_id')) {
            $gastosQuery->where('CATGASTOS_idcatgastos', $request->categoria_id);
        }

        // Filtrar por Forma de Pago
        if ($request->filled('forma_pago_id')) {
            $gastosQuery->where('FORMASDEPAGO_idFormasPago', $request->forma_pago_id);
        }

        // ¡NUEVA LÓGICA DE FILTRO POR RANGO!
        if ($request->filled('monto_rango')) {
            $rango = $request->monto_rango;
            
            switch ($rango) {
                case '0-25000':
                    // whereBetween es inclusivo (monto >= 0 Y monto <= 25000)
                    $gastosQuery->whereBetween('monto', [0, 25000]);
                    break;
                case '25000-50000':
                    // Para que no se superpongan, empezamos en .01
                    $gastosQuery->whereBetween('monto', [25000.01, 50000]);
                    break;
                case '50000-100000':
                    $gastosQuery->whereBetween('monto', [50000.01, 100000]);
                    break;
                case '100000+':
                    $gastosQuery->where('monto', '>', 100000);
                    break;
            }
        }
        
        // 4. Calculamos el total DESPUÉS de aplicar los filtros.
        $totalGastos = (clone $gastosQuery)->sum('monto');

        // 5. Obtenemos la lista de gastos para la tabla
        $gastos = $gastosQuery->with(['categoria', 'formaDePago'])
                             ->orderBy('Fecha', 'desc')
                             ->get();

        // 6. Pasamos todos los datos a la vista
        return view('gastos.index', [
            'gastos' => $gastos,
            'totalGastos' => $totalGastos,
            'categorias' => $categorias,   
            'formasDePago' => $formasDePago 
        ]);
    }

    /**
     * Muestra el formulario para crear un nuevo gasto.
     * (Esta función ya la tenías)
     */
   public function create()
{
    $categorias = CatGasto::all();
    $formasDePago = FormaDePago::all(); // <-- NUEVO
    return view('gastos.create', compact('categorias', 'formasDePago')); // <-- NUEVO
}
    /**
     * Guarda el nuevo gasto en la base de datos.
     * (Esta función ya la tenías, pero la actualizamos un poco)
     */
 public function store(Request $request)
{
    // 1. Validación (con los nombres de campo de tu .sql)
    $datosValidados = $request->validate([
        'monto' => 'required|numeric|min:0.01',
        'descripcion' => 'required|string|max:45',
        'Fecha' => 'required|date',
        'CATGASTOS_idcatgastos' => 'required|integer|exists:catgastos,idcatgastos',
        'FORMASDEPAGO_idFormasPago' => 'required|integer|exists:formasdepago,idFormasPago',
        
        // Campos de transferencia (con los nombres de tu .sql)
        'destinatario' => 'nullable|string|max:45',
        'aliasdestinatario' => 'nullable|string|max:45',
    ]);

    // 2. Preparamos los datos del Gasto
    $datosGasto = $datosValidados;
    $datosGasto['USUARIO_idUsuario'] = Auth::user()->idUsuario;

    // 3. ¡LÓGICA NUEVA! Creamos el Gasto PRIMERO
    $gasto = Gasto::create($datosGasto);

    // 4. Revisamos si debemos crear la transferencia
    $formaDePago = FormaDePago::find($datosValidados['FORMASDEPAGO_idFormasPago']);

    if ($formaDePago->AgregarInformacion && $request->filled('aliasdestinatario')) {
        
        // 5. Creamos la transferencia USANDO los IDs del gasto recién creado
        Transferencia::create([
            'GASTOS_idGastos' => $gasto->idGastos, // <-- ID del gasto
            'GASTOS_USUARIO_idUsuario' => $gasto->USUARIO_idUsuario, // <-- ID del usuario
            'destinatario' => $datosValidados['destinatario'],
            'aliasdestinatario' => $datosValidados['aliasdestinatario']
        ]);
    }

    return redirect()->route('gastos.index')
                     ->with('success', '¡Gasto registrado exitosamente!');
}


    /**
     * NUEVO: Muestra el formulario para editar un gasto.
     */
 /**
     * Muestra el formulario para editar un gasto.
     * (VERSIÓN CORREGIDA)
     */
  public function edit($idGasto)
{
    // ¡ESTE CÓDIGO ESTÁ BIEN!
    // Carga el gasto y su transferencia asociada (si existe)
    $gasto = Gasto::with('transferencia')->findOrFail($idGasto); 

    if ($gasto->USUARIO_idUsuario !== Auth::user()->idUsuario) {
        abort(403, 'Acción no autorizada.');
    }
    
    $categorias = CatGasto::all();
    $formasDePago = FormaDePago::all(); 

    return view('gastos.edit', compact('gasto', 'categorias', 'formasDePago'));
}
    /**
     * NUEVO: Actualiza el gasto en la base de datos.
     */
   /**
     * Actualiza el gasto en la base de datos.
     * (VERSIÓN CORREGIDA)
     */
 /**
     * Actualiza el gasto en la base de datos.
     * (¡VERSIÓN CORREGIDA!)
     */
    public function update(Request $request, $idGasto)
    {
        // 1. Validación (nombres de campo de tu .sql)
        $datosValidados = $request->validate([
            'monto' => 'required|numeric|min:0.01',
            'descripcion' => 'required|string|max:45',
            'Fecha' => 'required|date',
            'CATGASTOS_idcatgastos' => 'required|integer|exists:catgastos,idcatgastos',
            'FORMASDEPAGO_idFormasPago' => 'required|integer|exists:formasdepago,idFormasPago',
            
            'destinatario' => 'nullable|string|max:45',
            'aliasdestinatario' => 'nullable|string|max:45',
        ]);

        $gasto = Gasto::findOrFail($idGasto);

        if ($gasto->USUARIO_idUsuario !== Auth::user()->idUsuario) {
            abort(403, 'Acción no autorizada.');
        }

        // 2. Actualizamos el Gasto (la tabla principal)
        $gasto->update($datosValidados);

        // --- ¡LÓGICA DE TRANSFERENCIA CORREGIDA! ---
        
        // 3. Revisamos la Forma de Pago seleccionada
        $formaDePago = FormaDePago::find($datosValidados['FORMASDEPAGO_idFormasPago']);

        // 4. Se basa SÓLO en el tipo de Forma de Pago
        if ($formaDePago->AgregarInformacion) {
            // CASO 1: Es "Transferencia" o "Billetera Virtual".
            // Siempre actualizamos o creamos el registro de transferencia.
            // Si los campos van vacíos, se guardarán vacíos, pero no se borrará.
            $gasto->transferencia()->updateOrCreate(
                [
                    'GASTOS_idGastos' => $gasto->idGastos, // Clave para buscar
                ],
                [
                    // Valores para actualizar o crear
                    'GASTOS_USUARIO_idUsuario' => $gasto->USUARIO_idUsuario,
                    'destinatario' => $datosValidados['destinatario'],
                    'aliasdestinatario' => $datosValidados['aliasdestinatario']
                ]
            );

        } else {
            // CASO 2: Es "Efectivo" o "Tarjeta".
            // Si el gasto TENÍA una transferencia, la borramos.
            if ($gasto->transferencia) {
                $gasto->transferencia->delete();
            }
        }
        // --- FIN DE LA CORRECCIÓN ---

        return redirect()->route('gastos.index')
                         ->with('success', '¡Gasto actualizado exitosamente!');
    }
    /**
     * NUEVO: Elimina un gasto de la base de datos.
     */
    public function destroy($idGasto)
    {
        // 1. Buscamos el gasto
        $gasto = Gasto::findOrFail($idGasto);

        // 2. Seguridad: Verificamos la pertenencia
        if ($gasto->USUARIO_idUsuario !== Auth::user()->idUsuario) {
            abort(403, 'Acción no autorizada.');
        }

        // 3. Eliminamos el gasto
        $gasto->delete();

        // 4. Redirigimos al listado
        return redirect()->route('gastos.index')
                         ->with('success', '¡Gasto eliminado exitosamente!');
    }
    
    /**
     * NUEVO: Muestra los detalles de un gasto específico.
     */
    public function show($idGasto)
    {
        // 1. Buscamos el gasto con TODAS sus relaciones
        $gasto = Gasto::with(['categoria', 'formaDePago', 'transferencia'])
                        ->findOrFail($idGasto);

        // 2. Seguridad: Verificamos que pertenezca al usuario
        if ($gasto->USUARIO_idUsuario !== Auth::user()->idUsuario) {
            abort(403, 'Acción no autorizada.');
        }

        // 3. Pasamos el gasto a la nueva vista
        return view('gastos.show', compact('gasto'));
    }
    
    /**
     * NUEVO: Exporta los detalles de un gasto a PDF.
     */
    public function exportPDF($idGasto)
    {
        $gasto = Gasto::with(['categoria', 'formaDePago', 'transferencia'])
                        ->findOrFail($idGasto);

        // Seguridad: Verificar pertenencia
        if ($gasto->USUARIO_idUsuario !== Auth::user()->idUsuario) {
            abort(403, 'Acción no autorizada.');
        }

        // Cargar la vista 'pdf.blade.php'
        $pdf = Pdf::loadView('gastos.pdf', compact('gasto'));

        // Descargar el archivo
        return $pdf->download('gasto-'.$gasto->idGastos.'.pdf');
    }

    /**
     * NUEVO: Exporta los detalles de un gasto a CSV.
     */
    public function exportCSV($idGasto)
    {
        $gasto = Gasto::with(['categoria', 'formaDePago', 'transferencia'])
                        ->findOrFail($idGasto);
        
        // Seguridad: Verificar pertenencia
        if ($gasto->USUARIO_idUsuario !== Auth::user()->idUsuario) {
            abort(403, 'Acción no autorizada.');
        }

        $fileName = "gasto-{$gasto->idGastos}.csv";

        // Cabeceras para forzar la descarga del archivo
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        // Usamos una StreamedResponse para crear el CSV
        $callback = function() use ($gasto) {
            $handle = fopen('php://output', 'w');

            // Encabezados del CSV
            fputcsv($handle, [
                'ID Gasto', 
                'Monto', 
                'Fecha', 
                'Descripcion', 
                'Categoria', 
                'Forma de Pago', 
                'Alias/CBU', 
                'Destinatario'
            ]);

            // Fila de datos
            fputcsv($handle, [
                $gasto->idGastos,
                $gasto->monto,
                $gasto->Fecha,
                $gasto->descripcion,
                $gasto->categoria->tipogasto ?? 'N/A',
                $gasto->formaDePago->TipoFormaPago ?? 'N/A',
                $gasto->transferencia->aliasdestinatario ?? '', // Dejar vacío si no existe
                $gasto->transferencia->destinatario ?? '' // Dejar vacío si no existe
            ]);

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}