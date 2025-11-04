<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // <-- ¡AÑADE ESTA LÍNEA!
use App\Models\Gasto; // <-- ¡AÑADE ESTA LÍNEA!

class DashboardController extends Controller
{
    /**
     * Muestra el dashboard principal con resúmenes y listas.
     */
    /**
 * Muestra el dashboard principal con resúmenes, listas y GRÁFICOS.
 */
/**
 * Muestra el dashboard principal con resúmenes, listas y GRÁFICOS.
 */
public function index()
{
    // 1. Obtenemos el usuario logueado
    $user = Auth::user();

    // 2. Obtenemos los totales
    $totalIngresos = $user->ingresos()->sum('montoingreso');
    $totalGastos = $user->gastos()->sum('monto');
    $balance = $totalIngresos - $totalGastos;

    // 3. Obtenemos las listas de transacciones recientes
    $ingresosRecientes = $user->ingresos()->orderBy('FechaIngreso', 'desc')->take(5)->get();
    $gastosRecientes = $user->gastos()->orderBy('Fecha', 'desc')->take(5)->get();

    // --- ¡NUEVA LÓGICA PARA GRÁFICOS! ---

    // 4a. GRÁFICO 1: Gastos por Categoría
    $gastosPorCategoria = $user->gastos()
        ->join('catgastos', 'gastos.CATGASTOS_idcatgastos', '=', 'catgastos.idcatgastos')
        ->select('catgastos.tipogasto', DB::raw('SUM(gastos.monto) as total'))
        ->groupBy('catgastos.tipogasto')
        ->orderBy('total', 'desc')
        ->get();

    // 4b. GRÁFICO 2: Gastos por Forma de Pago
    $gastosPorFormaDePago = $user->gastos()
        ->join('formasdepago', 'gastos.FORMASDEPAGO_idFormasPago', '=', 'formasdepago.idFormasPago')
        ->select('formasdepago.TipoFormaPago', DB::raw('SUM(gastos.monto) as total'))
        ->groupBy('formasdepago.TipoFormaPago')
        ->orderBy('total', 'desc')
        ->get();

    // 5. Preparamos los datos para Chart.js
    $categoryLabels = $gastosPorCategoria->pluck('tipogasto');
    $categoryData = $gastosPorCategoria->pluck('total');
    $formaPagoLabels = $gastosPorFormaDePago->pluck('TipoFormaPago');
    $formaPagoData = $gastosPorFormaDePago->pluck('total');

    // --- FIN DE LA NUEVA LÓGICA ---

    // 6. Pasamos todos los datos a la vista
    return view('dashboard', [
        'totalIngresos' => $totalIngresos,
        'totalGastos' => $totalGastos,
        'balance' => $balance,
        'ingresosRecientes' => $ingresosRecientes,
        'gastosRecientes' => $gastosRecientes,

        // Datos para ambos gráficos
        'categoryLabels' => $categoryLabels,
        'categoryData' => $categoryData,
        'formaPagoLabels' => $formaPagoLabels,
        'formaPagoData' => $formaPagoData,
    ]);
}
}