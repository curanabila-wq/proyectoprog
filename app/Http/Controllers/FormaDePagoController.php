<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FormaDePago; // <-- Importamos el modelo

class FormaDePagoController extends Controller
{
    /**
     * Muestra la lista y el formulario para crear.
     */
    public function index()
    {
        $formasDePago = FormaDePago::all();
        return view('formasdepago.index', compact('formasDePago'));
    }

    /**
     * Guarda una nueva forma de pago.
     */
    public function store(Request $request)
    {
        // 1. Validación
        $request->validate([
            'TipoFormaPago' => 'required|string|max:45|unique:formasdepago'
        ], [
            'TipoFormaPago.required' => 'El nombre es obligatorio.',
            'TipoFormaPago.unique' => 'Esa forma de pago ya existe.'
        ]);

        // 2. Creación
        FormaDePago::create([
            'TipoFormaPago' => $request->TipoFormaPago,
            'AgregarInformacion' => 0 // Dejamos esto fijo en 0 por ahora
        ]);

        // 3. Redirección
        return redirect()->route('formasdepago.index')
                         ->with('success', '¡Forma de pago creada exitosamente!');
    }
}