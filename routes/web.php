<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MedidaController;
use App\Models\Medida;
use App\Http\Controllers\UbicacionController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\CompraController;


Route::get('/app', [UserController::class, 'appView'])->name('app');

Route::get('/', function () {
    return view('login');
});
Route::get('/pdf-test', function() {
    return Pdf::loadView('productos.bajas_pdf')->stream('test.pdf');
});
//Vista para compras
Route::get('/view/register/cbuys', function () {
    return view('registerbuys');
});
//Vista para bajas de Productos
Route::get('/bajas/products', function () {
    return view('viewbajasproductos');
});

//Vista para detalle de compras
Route::get('/detail/buys/list', function () {
    return view('detailbuys');
});

Route::get('/ejemplo/dns', function () {
    return "La ruta /vista funciona ";
});

Route::get('/productos/bajas/pdf', function() {
    return Pdf::loadView('productos.bajas_pdf')->stream('test.pdf');
})->name('productos.bajasPDF');
Route::get('/productos/bajas/pdf', [ProductoController::class, 'bajasPDF'])->name('productos.bajasPDF');
Route::get('/ventas/ventas', function (Request $request) {
    $empresa = \App\Models\Empresa::first();

    // Capturamos lo que viene en la URL o lo ponemos por defecto
    $nombre = $request->input('nombre', 'No proporcionado');
    $nit = $request->input('nit', 'No proporcionado');
    $direccion = $request->input('direccion', 'No proporcionada');

    // Pasamos todas las variables a la vista
    return view('ventas.ventas', compact('empresa', 'nit', 'direccion'));
})->name('viewventas');

Route::get('/sel/view', function () {
    return view('buscar');
})->name('buscar');
Route::get('/view/catergories', function () {
    return view('viewcategories');
});
Route::get('/users/view', function () {
    return view('viewusers');
});
Route::get('/roles/view', function () {
    return view('viewroles');
});
Route::get('/company', function () {
    return view('viewempresa');
});

Route::get('/api/roles', [RolController::class, 'getRoles'])->name('rols.getRoles');
Route::post('/api/roles', [RolController::class, 'store'])->name('rols.store');
Route::patch('/rols/{id}', [RolController::class, 'update'])->name('rols.update');

Route::get('/api/rols/active', [RolController::class, 'getActiveRoles'])->name('rols.getActiveRoles');
Route::get('/api/users', [UserController::class, 'getUsers'])->name('users.getUsers');
Route::post('/api/users', [UserController::class, 'store'])->name('users.store');
Route::get('/usuarios/list', [App\Http\Controllers\UserController::class, 'getAll'])->name('users.getAll');


// Ruta para obtener usuario (show)
Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
Route::patch('/users/{id}', [UserController::class, 'update'])->name('users.update');
Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus']);
//Ruta para iniciar sesion


Route::get('/login', [UserController::class, 'loginView'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.post');
Route::get('/app', [UserController::class, 'appView'])->name('app');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

//Ruta para modificar los datos de la empresa
Route::put('/empresa/{id}', [EmpresaController::class, 'update'])->name('empresa.update');
// Carga la vista
Route::get('/empresa', function(){
    return view('empresa'); // Blade: resources/views/empresa.blade.php
})->name('empresa.view');

// Devuelve los datos de la empresa en JSON
Route::get('/empresa/data', [EmpresaController::class, 'index'])->name('empresa.data');

//cargar la vista de Proveedores
Route::get('/proveedores/view', function () {
    return view('viewproveedores');
});

//Rutas para la tabla Proveedores
Route::get('/proveedores/getAll', [ProveedorController::class, 'getAll'])->name('proveedores.getAll');
    Route::post('/proveedores/store', [ProveedorController::class, 'store'])->name('proveedores.store');
Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
Route::put('/update/{id}', [ProveedorController::class, 'update'])->name('proveedores.update');
    Route::patch('/toggle-estado/{id}', [ProveedorController::class, 'toggleEstado'])->name('proveedores.toggleEstado');
Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores.index');
Route::get('/proveedores/get-all', [ProveedorController::class, 'getAll'])->name('proveedores.getAll');
Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
Route::put('/proveedores/{id}', [ProveedorController::class, 'update'])->name('proveedores.update');
Route::patch('/proveedores/toggle-estado/{id}', [ProveedorController::class, 'toggleEstado'])->name('proveedores.toggleEstado');

//Rutas para la tabla Categorias
Route::get('/categorias/getAll', [CategoriaController::class, 'getAll'])->name('categorias.getAll');
Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
Route::put('/categorias/{id}', [CategoriaController::class, 'update'])->name('categorias.update');
Route::patch('/categorias/toggle-estado/{id}', [CategoriaController::class, 'toggleEstado'])->name('categorias.toggle');

//cargar la vista de medidas
Route::get('/medidas/view', function () {
    return view('viewmedidas');
});
//Rutas para la tabla Medidas
Route::get('/medidas/getAll', [MedidaController::class, 'getAll'])->name('medidas.getAll');
Route::post('/medidas', [MedidaController::class, 'store'])->name('medidas.store');
Route::put('/medidas/{id}', [MedidaController::class, 'update'])->name('medidas.update');
Route::patch('/medidas/toggle-estado/{id}', [MedidaController::class, 'toggleEstado'])->name('medidas.toggle');

//cargar la vista de Ubicaciones
Route::get('/ubicaciones/view', function () {
    return view('viewubicaciones');
});
//Rutas para la tabla Ubicaciones
Route::get('/getAll', [UbicacionController::class, 'getAll'])->name('ubicaciones.getAll');
    Route::post('/store', [UbicacionController::class, 'store'])->name('ubicaciones.store');
    Route::post('ubicaciones/store', [UbicacionController::class, 'store'])->name('ubicaciones.store');
    Route::put('/ubicaciones/{id}', [UbicacionController::class, 'update']);
    Route::patch('/toggle-estado/{id}', [UbicacionController::class, 'toggleEstado'])->name('ubicaciones.toggleEstado');


//cargar la vista de productos
Route::get('/productos/view', function () {
    return view('viewproducts');
});
//Rutas para la tabla Productos
    Route::get('/getAll', [ProductoController::class, 'getAll'])->name('productos.getAll');
    Route::post('/store', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/{id}', [ProductoController::class, 'show'])->name('productos.show');
    Route::delete('/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');
Route::post('/productos/store', [ProductoController::class, 'store'])->name('productos.store');
Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('productos.update');
Route::patch('/productos/toggle-estado/{id}', [ProductoController::class, 'toggleEstado']);




Route::get('/ubicaciones/getAll', [UbicacionController::class, 'getAll'])->name('ubicaciones.getAll');
Route::get('/categorias/getAll', [CategoriaController::class, 'getAll'])->name('categorias.getAll');
Route::get('/medidas/getAll', [MedidaController::class, 'getAll'])->name('medidas.getAll');



//cargar la vista de Clientes
Route::get('/clientes/view', function () {
    return view('viewclientes');
});
//Rutas para la tabla Clientes
 Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/get-all', [ClienteController::class, 'getAll'])->name('clientes.getAll');
    Route::post('/', [ClienteController::class, 'store'])->name('clientes.store');
    Route::put('/clientes/{id}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::patch('/clientes/toggle-estado/{id}', [ClienteController::class, 'toggleEstado'])->name('clientes.toggleEstado');


//Ruta para Inicializar Buscador de Cliente
Route::get('/view/see/client', function () {
    return view('buscar');
});
// Buscar por parámetro (la que ya usas en fetch `/clientes/buscar/${nit}`)
Route::get('/clientes/buscar/{nit}', [ClienteController::class, 'buscarCliente'])
    ->name('clientes.buscar');

// Opcional: también permitir ?nit= (por si quieres llamar /clientes/buscar?nit=123)
Route::get('/clientes/buscar', [ClienteController::class, 'buscarCliente']);

// Seleccionar/crear y guardar en sesión (POST del botón Continuar)
Route::post('/clientes/seleccionar', [ClienteController::class, 'seleccionarCliente'])
    ->name('clientes.seleccionar');


//Ruta para mostrar vista de cobros


/*Route::get('/ventas/view', function () {
    return view('viewventas');
});*/

Route::get('/ventas/ventas', function () {
    return view('viewventas');
})->name('viewventas');
Route::get('/ventas/ventas', [EmpresaController::class, 'viewVentas'])
    ->middleware('auth')
    ->name('viewventas');

Route::get('/productos/buscar', [ProductoController::class, 'buscar'])->name('productos.buscar');




Route::get('/productos/bajas', [ProductoController::class, 'index'])->name('productos.bajas');

// Obtener productos con stock < stock_minimo en JSON
Route::get('/productos/get-bajas', [ProductoController::class, 'getBajas'])->name('productos.getBajas');

//Ruta para agregar un proveedor en compras
Route::get('/proveedores/buscar', [ProveedorController::class, 'buscar'])->name('proveedores.buscar');

// Ruta para autocompletar productos (AJAX)
Route::get('/productos/autocomplete', [App\Http\Controllers\ProductoController::class, 'autocomplete'])
    ->name('productos.autocomplete');

// Si usas auth, puedes envolver esto con ->middleware('auth')
Route::get('/compras/nueva', [CompraController::class, 'create'])->name('compras.create');

// Guarda la compra y el detalle (AJAX de "Realizar Operación")
Route::post('/compras', [CompraController::class, 'store'])->name('compras.store');
Route::get('/compras/next-id', [CompraController::class, 'getNextIdCompra'])->name('compras.nextId');

Route::get('/compras/detalle', [CompraController::class, 'getComprasDetalle'])->name('compras.getDetalle');
Route::get('/compras/detalle', [CompraController::class, 'getComprasDetalle'])
    ->name('compras.getDetalle');
Route::patch('/compras/validar/{id}', [CompraController::class, 'validar'])->name('compras.validar');
