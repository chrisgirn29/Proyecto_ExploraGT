<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        return view('clientes.index'); // Tu vista Blade
    }

    public function getAll()
    {
        return Cliente::orderBy('id_cliente', 'desc')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|string|max:150',
            'nit'          => 'nullable|string|max:20',
            'direccion'    => 'nullable|string|max:255',
            'dpi'          => 'nullable|string|max:25',
            'condicion'    => 'nullable|string|max:50',
            'telefono'     => 'nullable|string|max:20',
            'estado'       => 'required|string',
            'tipo_cliente' => 'nullable|string|max:50',
            'usuario'      => 'required|string|max:100'
        ]);

        Cliente::create($request->all());

        return response()->json(['message' => 'Cliente registrado correctamente']);
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);

        $request->validate([
            'nombre'       => 'required|string|max:150',
            'nit'          => 'nullable|string|max:20',
            'direccion'    => 'nullable|string|max:255',
            'dpi'          => 'nullable|string|max:25',
            'condicion'    => 'nullable|string|max:50',
            'telefono'     => 'nullable|string|max:20',
            'estado'       => 'required|string',
            'tipo_cliente' => 'nullable|string|max:50',
            'usuario'      => 'required|string|max:100'
        ]);

        $cliente->update($request->all());

        return response()->json(['message' => 'Cliente actualizado correctamente']);
    }

    public function toggleEstado($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->estado = $cliente->estado === 'activo' ? 'inactivo' : 'activo';
        $cliente->save();

        return response()->json(['estado' => $cliente->estado]);
    }

   // GET /clientes/buscar/{nit}  o  GET /clientes/buscar?nit=...
    public function buscarCliente(Request $request, $nit = null)
    {
        $nit = $nit ?? $request->query('nit'); // soporta ambas rutas
        if (!$nit) {
            return response()->json(['exists' => false, 'message' => 'NIT requerido'], 422);
        }

        $cliente = Cliente::where('nit', $nit)->first();

        if ($cliente) {
            return response()->json([
                'exists'    => true,
                'id'        => $cliente->id_cliente,
                'nombre'    => $cliente->nombre,
                'direccion' => $cliente->direccion,
                'telefono'  => $cliente->telefono,
            ]);
        }

        return response()->json(['exists' => false]);
    }

    // POST /clientes/seleccionar
    public function seleccionarCliente(Request $request)
    {
        $request->validate([
            'nit'       => 'required|string|max:20',
            'nombre'    => 'nullable|string|max:100',
            'direccion' => 'nullable|string|max:150',
            'telefono'  => 'nullable|string|max:20',
        ]);

        // Buscar por NIT
        $cliente = Cliente::where('nit', $request->nit)->first();

        // Si no existe, se crea (registro rápido)
        if (!$cliente) {
            $cliente = Cliente::create([
                'nit'       => $request->nit,
                'nombre'    => $request->nombre,
                'direccion' => $request->direccion,
                'telefono'  => $request->telefono,
            ]);
        }

        // Guardar en sesión
        session(['id_cliente' => $cliente->id_cliente]);

        // Redirige al paso 2 (asegúrate de tener esta ruta)
        return redirect()->route('ventas.create')->with('success', 'Cliente seleccionado.');
    }
}
