<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CatGasto; // <-- Importamos el modelo

class CatGastoController extends Controller
{
    /**
     * Muestra una lista de todas las categorías y el formulario para crear una nueva.
     */
    public function index()
    {
        // 1. Obtenemos todas las categorías de la BD
        $categorias = CatGasto::all();
        
        // 2. Mostramos la vista y le pasamos la lista de categorías
        return view('catgastos.index', compact('categorias'));
    }

    /**
     * Guarda una nueva categoría en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validación
        $request->validate([
            'tipogasto' => 'required|string|max:45|unique:catgastos'
        ], [
            'tipogasto.required' => 'El nombre de la categoría es obligatorio.',
            'tipogasto.unique' => 'Esa categoría ya existe.'
        ]);

        // 2. Creación
        CatGasto::create([
            'tipogasto' => $request->tipogasto
        ]);

        // 3. Redirección
        return redirect()->route('catgastos.index')
                         ->with('success', '¡Categoría creada exitosamente!');
    }
}
