<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ComparativaController extends Controller
{
    /**
     * Muestra la página de comparativa con meses seleccionables.
     */
    public function index(Request $request)
    {
        // --- ¡CAMBIO 1! Establecer el idioma a Español ---
        Carbon::setLocale('es'); 

        $user = Auth::user();

        // --- 1. Crear la lista de meses para el dropdown ---
        $listaMeses = [];
        $fechaInicio = Carbon::now()->startOfMonth();
        for ($i = 0; $i < 12; $i++) { // Últimos 12 meses
            $fecha = $fechaInicio->copy()->subMonthsNoOverflow($i);
            
            // --- ¡CAMBIO 2! Usamos isoFormat para el nombre del mes y ucfirst para capitalizar ---
            $nombreMes = ucfirst($fecha->isoFormat('MMMM YYYY')); // Ej: "Noviembre 2025"
            $listaMeses[$fecha->format('Y-m')] = $nombreMes;
        }

        // --- 2. Definir Períodos (Mes A y Mes B) ---
        $mes_a_str = $request->input('mes_a', Carbon::now()->format('Y-m'));
        $mes_b_str = $request->input('mes_b', Carbon::now()->subMonthNoOverflow()->format('Y-m'));

        $fechaA = Carbon::parse($mes_a_str . '-01');
        $fechaB = Carbon::parse($mes_b_str . '-01');

        // --- 3. Obtener Datos para el MES A ---
        $ingresosMesA = $user->ingresos()
            ->whereBetween('FechaIngreso', [$fechaA->copy()->startOfMonth(), $fechaA->copy()->endOfMonth()])
            ->sum('montoingreso');
        $gastosMesA = $user->gastos()
            ->whereBetween('Fecha', [$fechaA->copy()->startOfMonth(), $fechaA->copy()->endOfMonth()])
            ->sum('monto');
        $balanceMesA = $ingresosMesA - $gastosMesA;

        // Gráfico A (Categoría)
        $chartDataACategory = $this->getChartData(
            $user, $fechaA, 'catgastos', 'CATGASTOS_idcatgastos', 'idcatgastos', 'tipogasto'
        );
        // Gráfico A (Forma de Pago)
        $chartDataAFormaPago = $this->getChartData(
            $user, $fechaA, 'formasdepago', 'FORMASDEPAGO_idFormasPago', 'idFormasPago', 'TipoFormaPago'
        );


        // --- 4. Obtener Datos para el MES B ---
        $ingresosMesB = $user->ingresos()
            ->whereBetween('FechaIngreso', [$fechaB->copy()->startOfMonth(), $fechaB->copy()->endOfMonth()])
            ->sum('montoingreso');
        $gastosMesB = $user->gastos()
            ->whereBetween('Fecha', [$fechaB->copy()->startOfMonth(), $fechaB->copy()->endOfMonth()])
            ->sum('monto');
        $balanceMesB = $ingresosMesB - $gastosMesB;
        
        // Gráfico B (Categoría)
        $chartDataBCategory = $this->getChartData(
            $user, $fechaB, 'catgastos', 'CATGASTOS_idcatgastos', 'idcatgastos', 'tipogasto'
        );
        // Gráfico B (Forma de Pago)
        $chartDataBFormaPago = $this->getChartData(
            $user, $fechaB, 'formasdepago', 'FORMASDEPAGO_idFormasPago', 'idFormasPago', 'TipoFormaPago'
        );


        // --- 5. Pasar todo a la vista ---
        return view('comparativa.index', [
            'listaMeses' => $listaMeses,
            'mes_a_str' => $mes_a_str,
            'mes_b_str' => $mes_b_str,
            'fechaA' => $fechaA,
            'fechaB' => $fechaB,
            
            'ingresosMesA' => $ingresosMesA,
            'gastosMesA' => $gastosMesA,
            'balanceMesA' => $balanceMesA,
            
            'ingresosMesB' => $ingresosMesB,
            'gastosMesB' => $gastosMesB,
            'balanceMesB' => $balanceMesB,

            // Datos de Gráficos
            'labelsCatA' => $chartDataACategory->pluck('label'),
            'dataCatA' => $chartDataACategory->pluck('total'),
            'labelsFormaA' => $chartDataAFormaPago->pluck('label'),
            'dataFormaA' => $chartDataAFormaPago->pluck('total'),
            
            'labelsCatB' => $chartDataBCategory->pluck('label'),
            'dataCatB' => $chartDataBCategory->pluck('total'),
            'labelsFormaB' => $chartDataBFormaPago->pluck('label'),
            'dataFormaB' => $chartDataBFormaPago->pluck('total'),
        ]);
    }

    /**
     * Función auxiliar privada para obtener datos de gráficos
     */
    private function getChartData($user, Carbon $fecha, $joinTable, $foreignKey, $primaryKey, $labelColumn)
    {
        return $user->gastos()
            ->whereBetween('Fecha', [$fecha->copy()->startOfMonth(), $fecha->copy()->endOfMonth()])
            ->join($joinTable, "gastos.$foreignKey", '=', "$joinTable.$primaryKey") 
            ->select(DB::raw("{$joinTable}.{$labelColumn} as label"), DB::raw('SUM(gastos.monto) as total'))
            ->groupBy('label')
            ->orderBy('total', 'desc')
            ->get();
    }
}