@extends('layout.app')

@section('contents')
<div class="-mx-4 sm:-mx-6 lg:-mx-8 mt-6">

    <!-- Encabezado -->
    <div class="bg-white shadow p-4 flex justify-between items-center w-full">
        <div>
            <h1 class="text-2xl font-semibold text-gray-700">
                Detalle de compras efectuadas.:
            </h1>
        </div>
        <button onclick="validarCompra()"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 text-sm font-semibold rounded-none shadow-md flex items-center gap-2">
            <i class="fas fa-check-circle"></i> Validar
        </button>
    </div>

    <!-- Filtros -->
    <div class="bg-white shadow p-4 flex flex-wrap gap-4 items-end mt-4">
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600">Fecha inicial</label>
            <input type="date" id="fecha_inicial" class="border border-gray-300 rounded-none px-3 py-2 text-sm">
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-600">Fecha final</label>
            <input type="date" id="fecha_final" class="border border-gray-300 rounded-none px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-600">Estado</label>
            <select id="estado" class="border border-gray-300 rounded-none px-3 py-2 text-sm">
                <option value="">Todos</option>
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>
        </div>
        <div class="flex items-center">
            <button onclick="consultarCompras()"
                class="bg-blue-600 text-white px-4 py-2 rounded-none shadow-md flex items-center gap-2 hover:bg-blue-700">
                <i class="fas fa-search"></i> Consultar
            </button>
        </div>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden w-full mt-4">
        <div class="bg-blue-100 px-4 py-2 text-blue-800 font-semibold">LISTADO COMPRAS</div>
        <div class="p-4">
            <table id="clientes-table" class="w-full text-left border-collapse">
                <thead class="bg-gray-200 text-gray-700 text-sm uppercase">
                    <tr>
                        <th class="px-4 py-2">SEL</th>
                        <th class="px-4 py-2">ID COMPRA</th>
                        <th class="px-4 py-2">TOTAL DE PRODUCTOS</th>
                        <th class="px-4 py-2">SERIE FACTURA</th>
                        <th class="px-4 py-2">NUMERO FACTURA</th>
                        <th class="px-4 py-2">FECHA FACTURA</th>
                        <th class="px-4 py-2">MONTO FACTURA</th>
                        <th class="px-4 py-2">PROVEEDOR</th>
                    </tr>
                </thead>
                <tbody id="clientes-table-body" class="text-sm text-gray-700"></tbody>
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
    let comprasTable;

    // ✅ Cargar compras con filtros
    function loadCompras(fecha_inicial = '', fecha_final = '', estado = '') {
        let url = `{{ route('compras.getDetalle') }}?fecha_inicial=${fecha_inicial}&fecha_final=${fecha_final}&estado=${estado}`;

        fetch(url)
            .then(res => res.json())
            .then(data => {
                if (comprasTable) comprasTable.clear().destroy();
                const tbody = document.getElementById('clientes-table-body');
                tbody.innerHTML = '';

                data.forEach(c => {
                    tbody.innerHTML += `
                        <tr>
                            <td class="text-center">
                                <input type="radio" name="selectedCompra" value="${c.id_compra}">
                            </td>
                            <td>${c.id_compra}</td>
                            <td>${c.total_cantidad}</td>
                            <td>${c.serie_fac ?? ''}</td>
                            <td>${c.num_fac ?? ''}</td>
                            <td>${c.fecha_fac ?? ''}</td>
                            <td>${c.monto_fac ?? ''}</td>
                            <td>${c.proveedor ?? ''}</td>
                        </tr>
                    `;
                });

                comprasTable = $('#clientes-table').DataTable();
            });
    }

    // ✅ Ejecutar consulta con filtros
    function consultarCompras() {
        let fecha_inicial = document.getElementById('fecha_inicial').value;
        let fecha_final = document.getElementById('fecha_final').value;
        let estado = document.getElementById('estado').value;
        loadCompras(fecha_inicial, fecha_final, estado);
    }

    // ✅ Validar compra seleccionada
    function validarCompra() {
        const selected = document.querySelector('input[name="selectedCompra"]:checked');
        if (!selected) {
            Swal.fire({
                icon: 'warning',
                title: 'Atención',
                text: 'Debe seleccionar una compra antes de validar',
            });
            return;
        }

        const id_compra = selected.value;

        fetch(`/compras/validar/${id_compra}`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(() => {
            consultarCompras();
            Swal.fire({
                icon: 'success',
                title: 'Validación correcta',
                text: 'La compra ha sido validada y su estado actualizado',
                timer: 2000,
                showConfirmButton: false
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => loadCompras());
</script>
@endsection
