@extends('layout.app')

@section('contents')
<div class="-mx-4 sm:-mx-6 lg:-mx-8 mt-6">

    <!-- Encabezado -->
    <div class="bg-white shadow p-4 flex justify-between items-center w-full">
        <div>
            <h1 class="text-2xl font-semibold text-gray-700">
                Productos con Stock Bajo
            </h1>
        </div>
        <button onclick="imprimirBajas()" class="bg-[#11A1C5] hover:bg-[#0e90b2] text-white px-4 py-2 text-sm font-semibold rounded-lg shadow-md flex items-center gap-2">
    <i class="fas fa-print"></i>
    Imprimir bajas
</button>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden w-full mt-4">
        <div class="bg-blue-100 px-4 py-2 text-blue-800 font-semibold">PRODUCTOS</div>
        <div class="p-4">
            <table id="productos-table" class="w-full text-left border-collapse">
                <thead class="bg-gray-200 text-gray-700 text-sm uppercase">
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Nombre</th>
                        <th class="px-4 py-2">Categoría</th>
                        <th class="px-4 py-2">Stock</th>
                    </tr>
                </thead>
                <tbody id="productos-table-body" class="text-sm text-gray-700"></tbody>
            </table>
        </div>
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

function loadProductos() {
    fetch("{{ route('productos.getBajas') }}") // Ruta que devuelve productos con stock < stock_minimo
        .then(res => res.json())
        .then(data => {
            if (productosTable) productosTable.clear().destroy();
            const tbody = document.getElementById('productos-table-body');
            tbody.innerHTML = '';

            data.forEach(p => {
                // Solo mostrar productos con stock menor al stock_minimo
                if(p.stock < p.stock_minimo) {
                    tbody.innerHTML += `
                        <tr>
                            <td>${p.id_producto}</td>
                            <td>${p.nombre}</td>
                            <td>${p.categoria_nombre}</td>
                            <td class="text-red-600 font-semibold">${p.stock}</td>
                        </tr>
                    `;
                }
            });

            productosTable = $('#productos-table').DataTable();
        });
}

document.addEventListener('DOMContentLoaded', loadProductos);

// Función para imprimir bajas (puedes personalizar)
function imprimirBajas() {
    window.print();
}
function imprimirBajas() {
    window.open("{{ route('productos.bajasPDF') }}", "_blank");
}
</script>
@endsection
