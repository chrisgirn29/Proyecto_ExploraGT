@extends('layout.app')

@section('contents')
<div class="-mx-4 sm:-mx-6 lg:-mx-8 mt-6">

    <!-- Encabezado -->
    <div class="bg-white shadow p-4 flex justify-between items-center w-full">
        <div>
            <h1 class="text-2xl font-semibold text-gray-700">
                Administración de Productos
            </h1>
        </div>
        <button onclick="openModalProducto()"
            class="bg-[#11A1C5] hover:bg-[#0e90b2] text-white px-4 py-2 text-sm font-semibold rounded-lg shadow-md flex items-center gap-2">
            <i class="fas fa-plus"></i>
            Agregar nuevo Producto
        </button>
    </div>

    <!-- Tabla de productos -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden w-full mt-4">
        <div class="bg-blue-100 px-4 py-2 text-blue-800 font-semibold">PRODUCTOS</div>
        <div class="p-4">
            <table id="productos-table" class="w-full text-left border-collapse">
                <thead class="bg-gray-200 text-gray-700 text-sm uppercase">
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Nombre</th>
                        <th class="px-4 py-2">Categoría</th>
                        <th class="px-4 py-2">Ubicación</th>
                        <th class="px-4 py-2">Stock</th>
                        <th class="px-4 py-2">Precio Venta</th>
                        <th class="px-4 py-2">Precio Especial</th>
                        <th class="px-4 py-2">Precio Mayorista</th>
                        <th class="px-4 py-2">Estado</th>
                        <th class="px-4 py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody id="productos-table-body" class="text-sm text-gray-700"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal CREAR/EDITAR PRODUCTO -->
<div id="modalProducto" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-11/12 md:w-3/4 lg:w-2/3 p-6">
        <div class="flex justify-between items-center border-b pb-2 mb-4">
            <h2 id="modalTitle" class="text-lg font-semibold text-gray-700">Registrar Producto</h2>
            <button onclick="closeModalProducto()" class="text-gray-500 hover:text-red-500 text-xl">&times;</button>
        </div>

        <form id="formProducto" class="space-y-6">
            @csrf
            <input type="hidden" name="id_producto" id="productoId">
            <input type="hidden" name="usuario" value="{{ auth()->user()->name }}">
            <input type="hidden" name="estado" id="estado" value="1">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Datos -->
                <div class="border p-4 rounded-lg">
                    <h3 class="font-semibold mb-4 text-gray-700">Datos</h3>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Nombre</label>
                        <input type="text" name="nombre" id="nombre" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Marca</label>
                        <input type="text" name="marca" id="marca"
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Categoría</label>
                        <select name="id_categoria" id="id_categoria" required
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm"></select>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Medida (Yarda)</label>
                        <select name="id_medida" id="id_medida" required
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm"></select>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Ubicación</label>
                        <select name="id_ubicacion" id="id_ubicacion" required
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm"></select>
                    </div>
                </div>

                <!-- Stock y Precios -->
                <div class="border p-4 rounded-lg">
                    <h3 class="font-semibold mb-4 text-gray-700">Stock y Precios</h3>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Stock</label>
                        <input type="number" name="stock" id="stock" min="0" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Stock Mínimo</label>
                        <input type="number" name="stock_minimo" id="stock_minimo" min="0" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Precio Compra</label>
                        <input type="number" name="precio_compra" id="precio_compra" min="0" step="0.01" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Precio Venta</label>
                        <input type="number" name="precio_venta" id="precio_venta" min="0" step="0.01" required
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Precio Especial</label>
                        <input type="number" name="precio_especial" id="precio_especial" min="0" step="0.01"
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Precio Mayorista</label>
                        <input type="number" name="precio_mayorista" id="precio_mayorista" min="0" step="0.01"
                               class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closeModalProducto()"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancelar</button>
                <button type="submit"
                        class="bg-[#11A1C5] hover:bg-[#0e90b2] text-white px-4 py-2 rounded">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Scripts -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css" />
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
let productosTable;

function openModalProducto(edit=false, producto=null){
    document.getElementById('formProducto').reset();
    document.getElementById('productoId').value = '';
    document.getElementById('modalTitle').textContent = edit ? 'Editar Producto' : 'Registrar Producto';

    if(edit && producto){
        document.getElementById('productoId').value = producto.id_producto;
        document.getElementById('nombre').value = producto.nombre;
        document.getElementById('marca').value = producto.marca;
        document.getElementById('id_categoria').value = producto.id_categoria;
        document.getElementById('id_medida').value = producto.id_medida;
        document.getElementById('id_ubicacion').value = producto.id_ubicacion;
        document.getElementById('stock').value = producto.stock;
        document.getElementById('stock_minimo').value = producto.stock_minimo;
        document.getElementById('precio_compra').value = producto.precio_compra;
        document.getElementById('precio_venta').value = producto.precio_venta;
        document.getElementById('precio_especial').value = producto.precio_especial;
        document.getElementById('precio_mayorista').value = producto.precio_mayorista;
        document.getElementById('estado').value = producto.estado;
    }
    document.getElementById('modalProducto').classList.remove('hidden');
}

function closeModalProducto(){
    document.getElementById('modalProducto').classList.add('hidden');
}

function loadSelects(){
    fetch("{{ route('categorias.getAll') }}").then(res => res.json()).then(data=>{
        const select = document.getElementById('id_categoria');
        select.innerHTML = '';
        data.forEach(c=> select.innerHTML += `<option value="${c.id_categoria}">${c.descripcion}</option>`);
    });

    fetch("{{ route('medidas.getAll') }}").then(res => res.json()).then(data=>{
        const select = document.getElementById('id_medida');
        select.innerHTML = '';
        data.forEach(m=> select.innerHTML += `<option value="${m.id_medida}">${m.descripcion}</option>`);
    });

    fetch("{{ route('ubicaciones.getAll') }}").then(res => res.json()).then(data=>{
        const select = document.getElementById('id_ubicacion');
        select.innerHTML = '';
        data.forEach(u=> select.innerHTML += `<option value="${u.id_ubicacion}">${u.descripcion}</option>`);
    });
}

function loadProductos(){
    fetch("{{ route('productos.getAll') }}").then(res=>res.json()).then(data=>{
        if(productosTable) productosTable.clear().destroy();
        const tbody = document.getElementById('productos-table-body');
        tbody.innerHTML = '';

        data.forEach(p=>{
            const estadoLabel = p.estado==1
                ? `<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Activo</span>`
                : `<span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Inactivo</span>`;

            const acciones = `
                <div class="flex gap-2">
                    <button class="text-orange-600 hover:text-yellow-800 btn-edit"
                            data-producto='${JSON.stringify(p)}' title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="text-yellow-600 hover:text-orange-800 btn-toggle"
                            data-id="${p.id_producto}" title="Cambiar estado">
                        <i class="fas fa-exchange-alt"></i>
                    </button>
                </div>
            `;

            // Formateo de precios a Quetzales
            const precioVenta = `Q ${parseFloat(p.precio_venta).toFixed(2)}`;
            const precioEspecial = `Q ${parseFloat(p.precio_especial || 0).toFixed(2)}`;
            const precioMayorista = `Q ${parseFloat(p.precio_mayorista || 0).toFixed(2)}`;

            // Stock con alerta si es menor o igual al stock_minimo
            const stockLabel = p.stock <= p.stock_minimo
                ? `<span class="text-red-600 font-semibold flex items-center gap-1"><i class="fas fa-exclamation-triangle"></i> ${p.stock}</span>`
                : p.stock;

            tbody.innerHTML += `
                <tr>
                    <td>${p.id_producto}</td>
                    <td>${p.nombre}</td>
                    <td>${p.categoria}</td>
                    <td>${p.ubicacion}</td>
                    <td>${stockLabel}</td>
                    <td>${precioVenta}</td>
                    <td>${precioEspecial}</td>
                    <td>${precioMayorista}</td>
                    <td>${estadoLabel}</td>
                    <td>${acciones}</td>
                </tr>
            `;
        });
        productosTable = $('#productos-table').DataTable();
    });
}


document.addEventListener('DOMContentLoaded', ()=>{
    loadSelects();
    loadProductos();
});

document.addEventListener('click', function(e){
    if(e.target.closest('.btn-edit')){
        const producto = JSON.parse(e.target.closest('.btn-edit').dataset.producto);
        openModalProducto(true, producto);
    }

    if(e.target.closest('.btn-toggle')){
        const id = e.target.closest('.btn-toggle').dataset.id;
        fetch(`/productos/toggle-estado/${id}`,{
            method:'PATCH',
            headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}
        }).then(res=>res.json()).then(data=>{
            loadProductos();
            Swal.fire({
                icon:'success',
                title:'Estado actualizado',
                text:`El estado ahora es: ${data.estado==1?'Activo':'Inactivo'}`,
                timer:1500,
                showConfirmButton:false
            });
        });
    }
});

document.getElementById('formProducto').addEventListener('submit', e=>{
    e.preventDefault();
    const formData = new FormData(e.target);
    const id = document.getElementById('productoId').value;
    const url = id ? `/productos/${id}` : `{{ route('productos.store') }}`;
    const method = id ? 'POST' : 'POST';

    if(id) formData.append('_method','PUT');

    fetch(url,{
        method:method,
        headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
        body:formData
    }).then(res=>res.json()).then(data=>{
        closeModalProducto();
        loadProductos();
        Swal.fire({
            icon:'success',
            title:id?'Producto actualizado':'Producto registrado',
            timer:2000,
            showConfirmButton:false
        });
    });
});
</script>
@endsection
