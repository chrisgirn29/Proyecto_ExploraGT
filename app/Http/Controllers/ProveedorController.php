<?php

// app/Http/Controllers/ProveedorController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;
USE Illuminate\Support\Facades\DB;

class ProveedorController extends Controller
{
    // Mostrar todos los proveedores (para DataTables)
    public function getAll()
    {
        return response()->json(Proveedor::all());
    }
    public function buscar(Request $request)
    {
        $termino = $request->input('q');

        $proveedores = DB::table('proveedores')
            ->where('nombre', 'like', "%{$termino}%")
            ->orWhere('nit', 'like', "%{$termino}%")
            ->select('id', 'nombre', 'nit') // Solo las columnas que existen
            ->get();

        return response()->json($proveedores);
    }



    // Guardar nuevo proveedor
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'nit' => 'nullable|string|max:50',
            'dpi' => 'nullable|string|max:50',
            'telefono' => 'nullable|string|max:50',
            'correo' => 'nullable|email|max:100',
            'name_user' => 'required|string|max:255',
            'estado' => 'required|boolean',
            'condicion' => 'nullable|string|max:255',
        ]);

        Proveedor::create($request->all());

        return response()->json(['message' => 'Proveedor creado correctamente']);
    }
     public function update(Request $request, $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'nit' => 'nullable|string|max:50',
            'dpi' => 'nullable|string|max:50',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:255',
            'condicion' => 'required|string|in:Solvente,Pendiente',
        ]);

        $proveedor->update($request->all());

        return response()->json([
            'message' => 'Proveedor actualizado correctamente',
            'data' => $proveedor
        ]);
    }

    // Cambiar estado de proveedor
    public function toggleEstado($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->estado = $proveedor->estado == 1 ? 0 : 1;
        $proveedor->save();

        return response()->json([
            'message' => 'Estado actualizado correctamente',
            'estado' => $proveedor->estado
        ]);
    }
}
