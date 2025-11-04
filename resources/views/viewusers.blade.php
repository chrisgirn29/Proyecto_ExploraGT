@extends('layout.app')

@section('contents')
<div class="-mx-4 sm:-mx-6 lg:-mx-8 mt-6">

    <!-- Encabezado -->
    <div class="bg-white shadow p-4 flex justify-between items-center w-full">
        <div>
            <h1 class="text-2xl font-semibold text-gray-700">
                Administración de Usuarios
            </h1>
        </div>
        <button onclick="openModalUsuario()" class="bg-[#11A1C5] hover:bg-[#0e90b2] text-white px-6 py-2 text-sm font-semibold rounded-lg shadow-md flex items-center gap-2">
            <i class="fas fa-plus"></i>
            Agregar nuevo Usuario
        </button>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden w-full mt-4">
        <div class="bg-blue-100 px-4 py-2 text-blue-800 font-semibold">USUARIOS</div>
        <div class="p-4">
            <table id="usuarios-table" class="w-full text-left border-collapse">
                <thead class="bg-gray-200 text-gray-700 text-sm uppercase">
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Nombre</th>
                        <th class="px-4 py-2">Email</th>
                        <th class="px-4 py-2">Rol</th>
                        <th class="px-4 py-2">Estado</th>
                        <th class="px-4 py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody id="usuarios-table-body" class="text-sm text-gray-700"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal CREAR -->
<div id="modalUsuario" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-96 p-6">
        <div class="flex justify-between items-center border-b pb-2 mb-4">
            <h2 class="text-lg font-semibold text-gray-700">Registrar Usuario</h2>
            <button onclick="closeModalUsuario()" class="text-gray-500 hover:text-red-500 text-xl">&times;</button>
        </div>
        <form id="formUsuario" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-600">Nombre</label>
                <input type="text" name="name" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Email</label>
                <input type="email" name="email" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Rol</label>
                <select name="rol" id="rol_create" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    <option value="">Seleccione un rol</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Contraseña</label>
                <input type="password" name="password" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModalUsuario()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancelar</button>
                <button type="submit" class="bg-[#11A1C5] hover:bg-[#0e90b2] text-white px-4 py-2 rounded">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css" />
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<script>
let usuariosTable;

// CREAR
function openModalUsuario() {
    document.getElementById('formUsuario').reset();
    fetchRoles('rol_create');
    document.getElementById('modalUsuario').classList.remove('hidden');
}
function closeModalUsuario() {
    document.getElementById('modalUsuario').classList.add('hidden');
}

// Cargar roles
function fetchRoles(selectId, selectedId = '') {
    fetch("{{ route('rols.getActiveRoles') }}")
        .then(res => res.json())
        .then(data => {
            const select = document.getElementById(selectId);
            select.innerHTML = '<option value="">Seleccione un rol</option>';
            data.forEach(rol => {
                const isSelected = String(rol.id) === String(selectedId) ? 'selected' : '';
                select.innerHTML += `<option value="${rol.id}" ${isSelected}>${rol.rol}</option>`;
            });
        });
}

// Cargar usuarios
function loadUsuarios() {
    fetch("{{ route('users.getAll') }}")
        .then(res => res.json())
        .then(data => {
            if (usuariosTable) usuariosTable.clear().destroy();
            const tbody = document.getElementById('usuarios-table-body');
            tbody.innerHTML = '';
            data.forEach(user => {
                const estadoLabel = user.estado == 1
                    ? `<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Activo</span>`
                    : `<span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Inactivo</span>`;
                tbody.innerHTML += `
                    <tr>
                        <td>${user.id}</td>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td>${user.rol_nombre ?? 'Sin rol'}</td>
                        <td id="estado-${user.id}">${estadoLabel}</td>
                        <td>
                            <button
                                onclick="toggleEstado(${user.id}, ${user.estado})"
                                class="bg-red-500 hover:bg-red-600 text-white p-2 rounded"
                                title="Cambiar">
                                <i class="fas fa-exchange-alt"></i>
                            </button>
                        </td>
                    </tr>`;
            });
            usuariosTable = $('#usuarios-table').DataTable();
        });
}


// Cambiar estado
function toggleEstado(id, currentEstado) {
    const nuevoEstado = currentEstado == 1 ? 0 : 1;

    fetch(`{{ url('users') }}/${id}/toggle-status`, { // Asegúrate que tu ruta backend exista
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ estado: nuevoEstado })
    })
    .then(res => res.json())
    .then(data => {
        // Actualizar la fila
        const tdEstado = document.getElementById(`estado-${id}`);
        tdEstado.innerHTML = nuevoEstado == 1
            ? `<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Activo</span>`
            : `<span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Inactivo</span>`;

        // Actualizar el botón para el próximo toggle
        tdEstado.nextElementSibling.querySelector('button').setAttribute('onclick', `toggleEstado(${id}, ${nuevoEstado})`);
    });
}

// Guardar nuevo
document.getElementById('formUsuario').addEventListener('submit', e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    fetch("{{ route('users.store') }}", {
        method: "POST",
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: formData
    }).then(() => { closeModalUsuario(); loadUsuarios(); });
});

document.addEventListener('DOMContentLoaded', loadUsuarios);
</script>
@endsection
