<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\DetalleCompraController;
use Illuminate\Support\Facades\DB;
use App\Models\DetalleCompra;
use App\Models\Compra;
USE App\Models\Producto;

class CompraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    DB::beginTransaction();
    try {
        // 1. Crear detalle de compra (encabezado)
        $detalle = DetalleCompra::create([
            'id_compra'    => $request->id_compra,   // viene del frontend
            'id_proveedor' => $request->proveedor,
            'serie_fac'    => $request->serie_fac,
            'num_fac'      => $request->num_fac,
            'fecha_fac'    => $request->fecha_fac,
            'monto_fac'    => $request->monto_fac,
        ]);

        // 2. Guardar cada producto asociado a ese id_compra y actualizar stock
        foreach ($request->productos as $prod) {
            // Insertar el producto en la tabla Compra
            Compra::create([
                'id_compra'   => $request->id_compra,
                'id_producto' => $prod['id_producto'],
                'cantidad'    => $prod['cantidad'],
                'monto'       => $prod['monto'],
                'usuario'     => $prod['usuario'],
            ]);

            // Actualizar stock en la tabla productos
            Producto::where('id_producto', $prod['id_producto'])
                    ->increment('stock', $prod['cantidad']); // suma al stock existente
        }

        DB::commit();
        return response()->json(['success' => true]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
public function getComprasDetalle(Request $request)
{
    $fecha_inicial = $request->input('fecha_inicial');
    $fecha_final   = $request->input('fecha_final');
    $estado        = $request->input('estado');

    $compras = DB::table('compras as c')
        ->join('detalle_compras as d', 'c.id_compra', '=', 'd.id_compra')
        ->join('proveedores as p', 'd.id_proveedor', '=', 'p.id')
        ->select(
            'c.id_compra',
            DB::raw('SUM(c.cantidad) as total_cantidad'),
            DB::raw('MAX(d.serie_fac) as serie_fac'),
            DB::raw('MAX(d.num_fac) as num_fac'),
            DB::raw('MAX(d.fecha_fac) as fecha_fac'),
            DB::raw('MAX(d.monto_fac) as monto_fac'),
            'p.nombre as proveedor'
        )
        ->when($estado !== null && $estado !== '', function ($q) use ($estado) {
            // Si el usuario envió un estado, filtra por ese estado
            $q->where('d.estado', $estado);
        }, function ($q) {
            // Si NO se envió estado, por defecto muestra solo estado = 1
            $q->where('d.estado', 1);
        })
        ->when($fecha_inicial, function ($q) use ($fecha_inicial) {
            $q->whereDate('d.fecha_fac', '>=', $fecha_inicial);
        })
        ->when($fecha_final, function ($q) use ($fecha_final) {
            $q->whereDate('d.fecha_fac', '<=', $fecha_final);
        })
        ->groupBy('c.id_compra', 'p.nombre')
        ->get();

    return response()->json($compras);
}


public function validar($id)
{
    DB::table('detalle_compras')
        ->where('id_compra', $id)
        ->update(['estado' => 0]);

    return response()->json(['success' => true]);
}








public function getNextIdCompra()
{
    // Obtiene el último id de la tabla compras y le suma 1
    $nextId = DB::table('compras')->max('id_compra') + 1;

    // Si no existe ningún registro, el siguiente ID será 1
    if (!$nextId) {
        $nextId = 1;
    }

    return response()->json(['nextId' => $nextId]);
}
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
