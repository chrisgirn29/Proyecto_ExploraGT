@extends('layout.app')

@section('contents')
<div class="-mx-4 sm:-mx-6 lg:-mx-8 mt-6">

    <!-- Encabezado -->
    <div class="bg-white shadow p-4 flex justify-between items-center w-full">
        <div>
            <h1 class="text-2xl font-semibold text-gray-700">
                Administración de Clientes
            </h1>
        </div>
        <button onclick="openModalCliente()"
            class="bg-[#11A1C5] hover:bg-[#0e90b2] text-white px-4 py-2 text-sm font-semibold rounded-lg shadow-md flex items-center gap-2">
            <i class="fas fa-plus"></i>
            Agregar nuevo Cliente
        </button>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden w-full mt-4">
        <div class="bg-blue-100 px-4 py-2 text-blue-800 font-semibold">CLIENTES</div>
        <div class="p-4">
            <table id="clientes-table" class="w-full text-left border-collapse">
                <thead class="bg-gray-200 text-gray-700 text-sm uppercase">
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Nombre</th>
                        <th class="px-4 py-2">NIT</th>
                        <th class="px-4 py-2">Dirección</th>
                        <th class="px-4 py-2">DPI</th>
                        <th class="px-4 py-2">Condición</th>
                        <th class="px-4 py-2">Teléfono</th>
                        <th class="px-4 py-2">Estado</th>
                        <th class="px-4 py-2">Tipo Cliente</th>
                        <th class="px-4 py-2">Usuario</th>
                        <th class="px-4 py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody id="clientes-table-body" class="text-sm text-gray-700"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal CREAR/EDITAR -->
<div id="modalCliente" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-96 p-6">
        <div class="flex justify-between items-center border-b pb-2 mb-4">
            <h2 id="modalTitle" class="text-lg font-semibold text-gray-700">Registrar Cliente</h2>
            <button onclick="closeModalCliente()" class="text-gray-500 hover:text-red-500 text-xl">&times;</button>
        </div>
        <form id="formCliente" class="space-y-4">
            @csrf
            <input type="hidden" name="id_cliente" id="clienteId">

            <div>
                <label class="block text-sm font-medium text-gray-600">Nombre</label>
                <input type="text" name="nombre" id="nombre" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">NIT</label>
                <input type="text" name="nit" id="nit" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Dirección</label>
                <input type="text" name="direccion" id="direccion" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">DPI</label>
                <input type="text" name="dpi" id="dpi" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Teléfono</label>
                <input type="text" name="telefono" id="telefono" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Condición</label>
                <select name="condicion" id="condicion" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    <option value="">Seleccione</option>
                    <option value="Solvente">Solvente</option>
                    <option value="Pendiente">Pendiente</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Tipo Cliente</label>
                <input type="text" name="tipo_cliente" id="tipo_cliente" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <input type="hidden" name="usuario" value="{{ auth()->user()->name }}">
            <input type="hidden" name="estado" id="estado" value="activo">

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModalCliente()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancelar</button>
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
let clientesTable;

function openModalCliente(edit = false, cliente = null) {
    document.getElementById('formCliente').reset();
    document.getElementById('clienteId').value = '';
    document.getElementById('modalTitle').textContent = edit ? 'Editar Cliente' : 'Registrar Cliente';

    if (edit && cliente) {
        document.getElementById('clienteId').value = cliente.id_cliente;
        document.getElementById('nombre').value = cliente.nombre;
        document.getElementById('nit').value = cliente.nit;
        document.getElementById('direccion').value = cliente.direccion;
        document.getElementById('dpi').value = cliente.dpi;
        document.getElementById('telefono').value = cliente.telefono;
        document.getElementById('condicion').value = cliente.condicion;
        document.getElementById('tipo_cliente').value = cliente.tipo_cliente;
        document.getElementById('estado').value = cliente.estado;
    }
    document.getElementById('modalCliente').classList.remove('hidden');
}

function closeModalCliente() {
    document.getElementById('modalCliente').classList.add('hidden');
}

function loadClientes() {
    fetch("{{ route('clientes.getAll') }}")
        .then(res => res.json())
        .then(data => {
            if (clientesTable) clientesTable.clear().destroy();
            const tbody = document.getElementById('clientes-table-body');
            tbody.innerHTML = '';
            data.forEach(c => {
                const estadoLabel = c.estado === 'activo'
                    ? `<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Activo</span>`
                    : `<span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Inactivo</span>`;

                const acciones = `
                    <div class="flex gap-2">
                        <button class="text-orange-600 hover:text-yellow-800 btn-edit" data-cliente='${JSON.stringify(c)}'><i class="fas fa-edit"></i></button>
                        <button class="text-yellow-600 hover:text-orange-800 btn-toggle" data-id="${c.id_cliente}"><i class="fas fa-exchange-alt"></i></button>
                    </div>
                `;

                tbody.innerHTML += `
                    <tr>
                        <td>${c.id_cliente}</td>
                        <td>${c.nombre}</td>
                        <td>${c.nit ?? ''}</td>
                        <td>${c.direccion ?? ''}</td>
                        <td>${c.dpi ?? ''}</td>
                        <td>${c.condicion ?? ''}</td>
                        <td>${c.telefono ?? ''}</td>
                        <td>${estadoLabel}</td>
                        <td>${c.tipo_cliente ?? ''}</td>
                        <td>${c.usuario ?? ''}</td>
                        <td>${acciones}</td>
                    </tr>
                `;
            });
            clientesTable = $('#clientes-table').DataTable();
        });
}

document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-edit')) {
        const cliente = JSON.parse(e.target.closest('.btn-edit').dataset.cliente);
        openModalCliente(true, cliente);
    }
    if (e.target.closest('.btn-toggle')) {
        const id = e.target.closest('.btn-toggle').dataset.id;
        fetch(`/clientes/toggle-estado/${id}`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            loadClientes();
            Swal.fire({
                icon: 'success',
                title: 'Estado actualizado',
                text: `El estado ahora es: ${data.estado}`,
                timer: 1500,
                showConfirmButton: false
            });
        });
    }
});

document.getElementById('formCliente').addEventListener('submit', e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const id = document.getElementById('clienteId').value;
    const url = id ? `/clientes/${id}` : `{{ route('clientes.store') }}`;
    const method = id ? 'POST' : 'POST';
    if (id) formData.append('_method', 'PUT');

    fetch(url, {
        method: method,
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: formData
    })
    .then(res => res.json())
    .then(() => {
        closeModalCliente();
        loadClientes();
        Swal.fire({
            icon: 'success',
            title: id ? 'Cliente actualizado' : 'Cliente registrado',
            timer: 2000,
            showConfirmButton: false
        });
    });
});

document.addEventListener('DOMContentLoaded', loadClientes);
</script>
@endsection
