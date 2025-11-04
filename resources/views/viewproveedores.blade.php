@extends('layout.app')

@section('contents')
<div class="-mx-4 sm:-mx-6 lg:-mx-8 mt-6">

    <!-- Encabezado -->
    <div class="bg-white shadow p-4 flex justify-between items-center w-full">
        <div>
            <h1 class="text-2xl font-semibold text-gray-700">
                Administración de Proveedores
            </h1>
        </div>
        <button onclick="openModalProveedor()" class="bg-[#11A1C5] hover:bg-[#0e90b2] text-white px-4 py-2 text-sm font-semibold rounded-lg shadow-md flex items-center gap-2">
            <i class="fas fa-plus"></i>
            Agregar nuevo Proveedor
        </button>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden w-full mt-4">
        <div class="bg-blue-100 px-4 py-2 text-blue-800 font-semibold">PROVEEDORES</div>
        <div class="p-4">
            <table id="proveedores-table" class="w-full text-left border-collapse">
                <thead class="bg-gray-200 text-gray-700 text-sm uppercase">
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Nombre</th>
                        <th class="px-4 py-2">Direccion</th>
                        <th class="px-4 py-2">Nit</th>
                        <th class="px-4 py-2">DPI</th>
                        <th class="px-4 py-2">Telefono</th>
                        <th class="px-4 py-2">Correo</th>
                        <th class="px-4 py-2">Usuario</th>
                        <th class="px-4 py-2">Estado</th>
                        <th class="px-4 py-2">Condicion</th>
                        <th class="px-4 py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody id="proveedores-table-body" class="text-sm text-gray-700"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal CREAR/EDITAR -->
<div id="modalProveedor" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-96 p-6">
        <div class="flex justify-between items-center border-b pb-2 mb-4">
            <h2 id="modalTitle" class="text-lg font-semibold text-gray-700">Registrar Proveedor</h2>
            <button onclick="closeModalProveedor()" class="text-gray-500 hover:text-red-500 text-xl">&times;</button>
        </div>
        <form id="formProveedor" class="space-y-4">
            @csrf
            <input type="hidden" name="id" id="proveedorId">
            <div>
                <label class="block text-sm font-medium text-gray-600">Nombre</label>
                <input type="text" name="nombre" id="nombre" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Direccion</label>
                <input type="text" name="direccion" id="direccion" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Nit</label>
                <input type="text" name="nit" id="nit" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">DPI</label>
                <input type="text" name="dpi" id="dpi" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Telefono</label>
                <input type="text" name="telefono" id="telefono" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Correo</label>
                <input type="email" name="correo" id="correo" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Condición</label>
                <select name="condicion" id="condicion" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    <option value="">Seleccione una opción</option>
                    <option value="Solvente">Solvente</option>
                    <option value="Pendiente">Pendiente</option>
                </select>
            </div>

            <input type="hidden" name="name_user" value="{{ auth()->user()->name }}">
            <input type="hidden" name="estado" id="estado" value="1">

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModalProveedor()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancelar</button>
                <button type="submit" class="bg-[#11A1C5] hover:bg-[#0e90b2] text-white px-4 py-2 rounded">Guardar</button>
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
let proveedoresTable;

function openModalProveedor(edit = false, proveedor = null) {
    document.getElementById('formProveedor').reset();
    document.getElementById('proveedorId').value = '';
    document.getElementById('modalTitle').textContent = edit ? 'Editar Proveedor' : 'Registrar Proveedor';

    if (edit && proveedor) {
        document.getElementById('proveedorId').value = proveedor.id;
        document.getElementById('nombre').value = proveedor.nombre;
        document.getElementById('direccion').value = proveedor.direccion;
        document.getElementById('nit').value = proveedor.nit;
        document.getElementById('dpi').value = proveedor.dpi;
        document.getElementById('telefono').value = proveedor.telefono;
        document.getElementById('correo').value = proveedor.correo;
        document.getElementById('condicion').value = proveedor.condicion;
        document.getElementById('estado').value = proveedor.estado;
    }
    document.getElementById('modalProveedor').classList.remove('hidden');
}
function closeModalProveedor() {
    document.getElementById('modalProveedor').classList.add('hidden');
}

function loadProveedores() {
    fetch("{{ route('proveedores.getAll') }}")
        .then(res => res.json())
        .then(data => {
            if (proveedoresTable) proveedoresTable.clear().destroy();
            const tbody = document.getElementById('proveedores-table-body');
            tbody.innerHTML = '';
            data.forEach(p => {
                const estadoLabel = p.estado == 1
                    ? `<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Activo</span>`
                    : `<span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Inactivo</span>`;

                let condicionLabel = '';
                if(p.condicion === 'Solvente'){
                    condicionLabel = `<span class="bg-orange-200 text-orange-800 px-2 py-1 rounded-full text-xs">Solvente</span>`;
                } else if(p.condicion === 'Pendiente'){
                    condicionLabel = `<span class="bg-red-200 text-red-800 px-2 py-1 rounded-full text-xs">Pendiente</span>`;
                }

                const acciones = `
                    <div class="flex gap-2">
                        <button class="text-orange-600 hover:text-yellow-800 btn-edit" data-proveedor='${JSON.stringify(p)}' title="Editar"><i class="fas fa-edit"></i></button>
                        <button class="text-yellow-600 hover:text-orange-800 btn-toggle" data-id="${p.id}" title="Cambiar"><i class="fas fa-exchange-alt"></i></button>
                        <button class="text-green-600 hover:text-green-800" title="Ver cuenta"><i class="fas fa-user-circle"></i></button>
                    </div>
                `;

                tbody.innerHTML += `
                    <tr>
                        <td>${p.id}</td>
                        <td>${p.nombre}</td>
                        <td>${p.direccion ?? ''}</td>
                        <td>${p.nit ?? ''}</td>
                        <td>${p.dpi ?? ''}</td>
                        <td>${p.telefono ?? ''}</td>
                        <td>${p.correo ?? ''}</td>
                        <td>${p.name_user}</td>
                        <td>${estadoLabel}</td>
                        <td>${condicionLabel}</td>
                        <td>${acciones}</td>
                    </tr>`;
            });
            proveedoresTable = $('#proveedores-table').DataTable();
        });
}

document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-edit')) {
        const proveedor = JSON.parse(e.target.closest('.btn-edit').dataset.proveedor);
        openModalProveedor(true, proveedor);
    }

    if (e.target.closest('.btn-toggle')) {
        const id = e.target.closest('.btn-toggle').dataset.id;
        fetch(`/proveedores/toggle-estado/${id}`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            loadProveedores();
            Swal.fire({
                icon: 'success',
                title: 'Estado actualizado',
                text: `El estado ahora es: ${data.estado == 1 ? 'Activo' : 'Inactivo'}`,
                timer: 1500,
                showConfirmButton: false
            });
        });
    }
});

document.getElementById('formProveedor').addEventListener('submit', e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const id = document.getElementById('proveedorId').value;
    const url = id ? `/proveedores/${id}` : `{{ route('proveedores.store') }}`;
    const method = id ? 'POST' : 'POST';

    if (id) formData.append('_method', 'PUT');

    fetch(url, {
        method: method,
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        closeModalProveedor();
        loadProveedores();
        Swal.fire({
            icon: 'success',
            title: id ? 'Proveedor actualizado' : 'Proveedor registrado',
            timer: 2000,
            showConfirmButton: false
        });
    });
});

document.addEventListener('DOMContentLoaded', loadProveedores);
</script>
@endsection
