<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    // Vista que carga el HTML (tabla vacía al inicio)
    public function index()
    {
        return view('roles.index'); // No envía $roles aquí
    }

    // API para obtener roles en JSON
    public function getRoles()
    {
        $roles = Rol::all();
        return response()->json($roles);
    }

    // Guardar nuevo rol (API)
    public function store(Request $request)
    {
        $request->validate([
            'rol' => 'required|string|max:100',
            'estado' => 'required|boolean',
        ]);

        $rol = Rol::create([
            'rol' => $request->rol,
            'estado' => $request->estado,
        ]);

        return response()->json($rol);
    }
     public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'rol' => 'required|string|max:255',
            'estado' => 'required|boolean',
        ]);

        $rol = Rol::findOrFail($id);
        $rol->update($validated);

        return response()->json($rol);
    }
    public function getActiveRoles()
{
    $roles = Rol::where('estado', 1)->get(['id', 'rol']);
    return response()->json($roles);
}

}
