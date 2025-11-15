<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePreVentaRequest; // Importa el Request
use App\Models\PreVenta;
use Illuminate\Http\Request;

class PreVentaController extends Controller
{
    // (Mostrar la lista de registros)
    public function index()
    {
        $preventas = PreVenta::orderBy('created_at', 'desc')->get();
        return view('preventas.index', compact('preventas'));
    }

    // (Mostrar el formulario para crear)
    public function create()
    {
        return view('preventas.create');
    }

    // (Guardar el nuevo registro)
    public function store(StorePreVentaRequest $request) 
    {
        
        PreVenta::create($request->validated());

        return redirect()->route('preventas.index')
                         ->with('success', '¡Registro de preventa añadido con éxito!');
    }

    // (Mostrar el formulario para editar)
    public function edit(PreVenta $preventa)
    {
        return view('preventas.edit', compact('preventa'));
    }

    // (Actualizar el registro)
    public function update(Request $request, PreVenta $preventa)
    {
        
        $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:pre_ventas,email,' . $preventa->id,
            'telefono' => 'nullable|string|max:20',
        ]);

        $preventa->update($request->all());

        return redirect()->route('preventas.index')
                         ->with('success', 'Registro de preventa actualizado con éxito.');
    }

    // (Eliminar el registro)
    public function destroy(PreVenta $preventa)
    {
        $preventa->delete();

        return redirect()->route('preventas.index')
                         ->with('success', 'Registro de preventa eliminado correctamente.');
    }

    
    public function show(PreVenta $preventa) {}
}
