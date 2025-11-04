<?php

namespace App\Http\Controllers;

use App\Models\Ubicacion;
use Illuminate\Http\Request;

class UbicacionController extends Controller
{
    // Obtener todas las ubicaciones
    public function getAll()
    {
        $ubicaciones = Ubicacion::all();
        return response()->json($ubicaciones);
    }

    // Guardar nueva ubicación
    public function store(Request $request)
    {
        $data = $request->validate([
            'descripcion' => 'required|string|max:255',
            'fila' => 'nullable|string|max:50',
            'posicion' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',
            'estado' => 'required|boolean',
            'usuario' => 'required|string|max:100',
        ]);

        $ubicacion = Ubicacion::create($data);

        return response()->json($ubicacion);
    }

    // Actualizar ubicación
    public function update(Request $request, $id)
    {
        $ubicacion = Ubicacion::findOrFail($id);

        $data = $request->validate([
            'descripcion' => 'required|string|max:255',
            'fila' => 'nullable|string|max:50',
            'posicion' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',
            'estado' => 'required|boolean',
            'usuario' => 'required|string|max:100',
        ]);

        $ubicacion->update($data);

        return response()->json($ubicacion);
    }

    // Cambiar estado activo/inactivo
    public function toggleEstado($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);
        $ubicacion->estado = !$ubicacion->estado;
        $ubicacion->save();

        return response()->json(['estado' => $ubicacion->estado]);
    }
}
