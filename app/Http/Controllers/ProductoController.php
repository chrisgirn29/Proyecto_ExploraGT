<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Medida;
use App\Models\Ubicacion;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class ProductoController extends Controller
{
    public function bajasPDF()
{
    $productos = Producto::join('categorias', 'productos.id_categoria', '=', 'categorias.id_categoria')
        ->select(
            'productos.id_producto',
            'productos.nombre',
            'productos.stock',
            'productos.stock_minimo',
            'categorias.descripcion as categoria_nombre'
        )
        ->whereColumn('productos.stock', '<', 'productos.stock_minimo')
        ->get();

    $pdf = Pdf::loadView('bajas_pdf', compact('productos')); // 👈 Nota que es Pdf, no PDF

    return $pdf->stream('productos_bajas.pdf');
}


    public function getBajas()
{
    $productos = Producto::join('categorias', 'productos.id_categoria', '=', 'categorias.id_categoria')
        ->select('productos.id_producto', 'productos.nombre', 'productos.stock', 'productos.stock_minimo', 'categorias.descripcion as categoria_nombre')
        ->whereColumn('productos.stock', '<', 'productos.stock_minimo')
        ->get();

    return response()->json($productos);
}
    // Obtener todos los productos
    public function getAll()
    {
        $productos = Producto::with(['categoria', 'medida', 'ubicacion'])->get();

        // Formatear para que la vista muestre las descripciones
        $data = $productos->map(function($p) {
            return [
                'id_producto' => $p->id_producto,
                'nombre' => $p->nombre,
                'stock' => $p->stock,
                'precio_venta' => $p->precio_venta,
                'categoria' => $p->categoria ? $p->categoria->descripcion : '',
                'medida' => $p->medida ? $p->medida->descripcion : '',
                'ubicacion' => $p->ubicacion ? $p->ubicacion->descripcion : '',
                'usuario' => $p->usuario,
                'id_categoria' => $p->id_categoria,
                'id_medida' => $p->id_medida,
                'id_ubicacion' => $p->id_ubicacion,
                'precio_compra' => $p->precio_compra,
                'precio_especial' => $p->precio_especial,
                'precio_mayorista' => $p->precio_mayorista,
                'stock_minimo' => $p->stock_minimo,
                'marca' => $p->marca,
                'estado' => $p->estado
            ];
        });

        return response()->json($data);
    }

    // Guardar producto
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'stock' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'precio_especial' => 'nullable|numeric|min:0',
            'precio_mayorista' => 'nullable|numeric|min:0',
            'marca' => 'nullable|string',
            'estado' => 'nullable|in:0,1',
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'id_medida' => 'required|exists:medidas,id_medida',
            'id_ubicacion' => 'required|exists:ubicaciones,id_ubicacion',
            'usuario' => 'required|string'
        ]);

        Producto::updateOrCreate(
            ['id_producto' => $request->id_producto],
            $data
        );

        return response()->json(['success' => true]);
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->update($request->all());
        return response()->json($producto);
    }

    public function toggleEstado($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->estado = $producto->estado == 1 ? 0 : 1;
        $producto->save();

        return response()->json(['estado' => $producto->estado]);
    }
    // Obtener un producto
    public function show($id)
    {
        $producto = Producto::with(['categoria','medida','ubicacion'])->findOrFail($id);
        return response()->json($producto);
    }

    // Eliminar un producto
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();
        return response()->json(['success' => true]);
    }

public function buscar(Request $request)
{
    $query = $request->input('query');

    $productos = DB::table('productos')
        ->select('id_producto', 'nombre', 'precio_venta')
        ->where('nombre', 'like', "%{$query}%")
        ->orWhere('id_producto', 'like', "%{$query}%")
        ->limit(10)
        ->get();

    return response()->json($productos);
}
public function autocomplete(Request $request)
    {
        $query = $request->get('q');

        $productos = Producto::where('nombre', 'LIKE', "%{$query}%")
            ->orWhere('id_producto', 'LIKE', "%{$query}%")
            ->select('id_producto', 'nombre', "marca")
            ->limit(10)
            ->get();

        return response()->json($productos);
    }
}
