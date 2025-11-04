<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingreso; // <-- Importamos el modelo
use Illuminate\Support\Facades\Auth; // <-- Para saber el usuario logueado

class IngresoController extends Controller
{
    /**
     * NUEVO: Muestra la lista de ingresos del usuario.
     */
    public function index()
    {
        // 1. Preparamos la consulta base (solo ingresos del usuario)
        $ingresosQuery = Auth::user()->ingresos();

        // 2. Calculamos el total
        $totalIngresos = $ingresosQuery->sum('montoingreso');

        // 3. Obtenemos la lista de ingresos (ordenados)
        $ingresos = $ingresosQuery->orderBy('FechaIngreso', 'desc')->get();

        // 4. Pasamos ambas variables a la vista
        return view('ingresos.index', compact('ingresos', 'totalIngresos'));
    }

    /**
     * Muestra el formulario para crear un nuevo ingreso.
     * (Esta función ya la tenías)
     */
    public function create()
    {
        return view('ingresos.create');
    }

    /**
     * Guarda el nuevo ingreso en la base de datos.
     * (Actualizado para redirigir al 'index')
     */
    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'montoingreso' => 'required|numeric|min:0.01',
            'desc' => 'nullable|string|max:45',
            'FechaIngreso' => 'required|date',
        ]);

        $datosParaCrear = $datosValidados;
        $datosParaCrear['USUARIO_idUsuario'] = Auth::user()->idUsuario;

        Ingreso::create($datosParaCrear);

        // Redirigimos al NUEVO listado de ingresos
        return redirect()->route('ingresos.index')
                         ->with('success', '¡Ingreso registrado exitosamente!');
    }

    /**
     * NUEVO: Muestra el formulario para editar un ingreso.
     */
    public function edit($idIngreso)
    {
        // 1. Buscamos el ingreso por su Primary Key (idingreso)
        $ingreso = Ingreso::findOrFail($idIngreso);

        // 2. Seguridad: Verificamos que el ingreso pertenezca al usuario logueado
        if ($ingreso->USUARIO_idUsuario !== Auth::user()->idUsuario) {
            abort(403, 'Acción no autorizada.');
        }

        // 3. Mostramos la vista de edición y le pasamos el ingreso
        return view('ingresos.edit', compact('ingreso'));
    }

    /**
     * NUEVO: Actualiza el ingreso en la base de datos.
     */
    public function update(Request $request, $idIngreso)
    {
        // 1. Validación (igual que en store)
        $datosValidados = $request->validate([
            'montoingreso' => 'required|numeric|min:0.01',
            'desc' => 'nullable|string|max:45',
            'FechaIngreso' => 'required|date',
        ]);

        // 2. Buscamos el ingreso
        $ingreso = Ingreso::findOrFail($idIngreso);

        // 3. Seguridad: Verificamos la pertenencia
        if ($ingreso->USUARIO_idUsuario !== Auth::user()->idUsuario) {
            abort(403, 'Acción no autorizada.');
        }

        // 4. Actualizamos el ingreso
        $ingreso->update($datosValidados);

        // 5. Redirigimos al listado
        return redirect()->route('ingresos.index')
                         ->with('success', '¡Ingreso actualizado exitosamente!');
    }

    /**
     * NUEVO: Elimina un ingreso de la base de datos.
     */
    public function destroy($idIngreso)
    {
        // 1. Buscamos el ingreso
        $ingreso = Ingreso::findOrFail($idIngreso);

        // 2. Seguridad: Verificamos la pertenencia
        if ($ingreso->USUARIO_idUsuario !== Auth::user()->idUsuario) {
            abort(403, 'Acción no autorizada.');
        }

        // 3. Eliminamos
        $ingreso->delete();

        // 4. Redirigimos
        return redirect()->route('ingresos.index')
                         ->with('success', '¡Ingreso eliminado exitosamente!');
    }
}