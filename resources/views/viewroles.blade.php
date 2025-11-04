@extends('layout.app')

@section('contents')
<!-- Wrapper con márgenes negativos para cancelar el padding del layout y dejar el contenido pegado al sidebar -->
<div class="-mx-4 sm:-mx-6 lg:-mx-8 mt-6">

    <!-- Encabezado (recuadro pegado al sidebar) -->
    <div class="bg-white shadow p-4 flex justify-between items-center w-full">
        <div>
            <h1 class="text-2xl font-semibold text-gray-700">Administración de Roles.: <span class="text-gray-500"></span></h1>
        </div>
        <button onclick="openModalRol()" class="bg-[#11A1C5] hover:bg-[#0e90b2] text-white px-6 py-2 text-sm font-semibold rounded-lg shadow-md flex items-center gap-2">
            <i class="fas fa-plus"></i>
            Agregar nuevo Rol
        </button>
    </div>

    <!-- Tabla -->
    <div class="bg-white rounded-none shadow-lg overflow-hidden w-full mt-4">
        <div class="bg-blue-100 px-4 py-2 text-blue-800 font-semibold">ROLES</div>

        <div class="p-4">
            <table id="roles-table" class="w-full text-left border-collapse">
                <thead class="bg-gray-200 text-gray-700 text-sm uppercase">
                    <tr>
                        <th class="px-4 py-2">ID</th>
                        <th class="px-4 py-2">Rol</th>
                        <th class="px-4 py-2">Estado</th>
                        <th class="px-4 py-2">Acciones</th>
                    </tr>
                </thead>
                <tbody id="roles-table-body" class="text-sm text-gray-700">
                    <!-- Aquí se cargan los roles vía JS -->
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Rol -->
<div id="modalRol" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg w-96 p-6">
        <div class="flex justify-between items-center border-b pb-2 mb-4">
            <h2 id="modalRolTitle" class="text-lg font-semibold text-gray-700">Registrar Rol</h2>
            <button onclick="closeModalRol()" class="text-gray-500 hover:text-red-500 text-xl">&times;</button>
        </div>
        <form id="formRol" class="space-y-4">
            @csrf
            <input type="hidden" name="id" id="rol_id">

            <div>
                <label class="block text-sm font-medium text-gray-600">Descripción</label>
                <input type="text" name="rol" id="rol_nombre" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600">Estado</label>
                <select name="estado" id="rol_estado" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">Seleccione un estado</option>
                    <option value="1">Activo</option>
                    <option value="0">Inactivo</option>
                </select>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModalRol()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Cancelar</button>
                <button type="submit" class="bg-[#11A1C5] hover:bg-[#0e90b2] text-white px-4 py-2 rounded">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css" />

<!-- jQuery y DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<script>
let editMode = false;
let rolesTable;  // DataTable instance

function openModalRol() {
    editMode = false;
    document.getElementById('modalRolTitle').innerText = 'Registrar Rol';
    document.getElementById('rol_id').value = '';
    document.getElementById('rol_nombre').value = '';
    document.getElementById('rol_estado').value = '';
    document.getElementById('modalRol').classList.remove('hidden');
}

function closeModalRol() {
    document.getElementById('modalRol').classList.add('hidden');
}

function openEditModal(rol) {
    editMode = true;
    document.getElementById('modalRolTitle').innerText = 'Editar Rol';
    document.getElementById('rol_id').value = rol.id;
    document.getElementById('rol_nombre').value = rol.rol;
    document.getElementById('rol_estado').value = rol.estado;
    document.getElementById('modalRol').classList.remove('hidden');
}

// Función para cargar y renderizar roles en DataTable
function loadRoles() {
    fetch("{{ route('rols.getRoles') }}")
        .then(response => response.json())
        .then(data => {
            if (rolesTable) {
                rolesTable.clear().destroy();
            }

            const tbody = document.getElementById('roles-table-body');
            tbody.innerHTML = '';

            data.forEach(rol => {
                const estadoTexto = rol.estado == 1
                    ? `<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Activo</span>`
                    : `<span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Inactivo</span>`;
                tbody.innerHTML += `
                    <tr>
                        <td>${rol.id}</td>
                        <td>${rol.rol}</td>
                        <td>${estadoTexto}</td>
                        <td>
                            <button onclick='openEditModal(${JSON.stringify(rol)})' class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded flex items-center gap-2">
                                <i class="fas fa-edit"></i> Editar
                            </button>
                        </td>
                    </tr>
                `;
            });

            rolesTable = $('#roles-table').DataTable({
                pageLength: 7,
                lengthMenu: [7, 10, 25, 50],
                language: {
                    search: "Buscar:",
                    lengthMenu: "Mostrar _MENU_ registros por página",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    paginate: {
                        previous: "Anterior",
                        next: "Siguiente"
                    },
                    zeroRecords: "No se encontraron registros",
                },
                autoWidth: false
            });
        })
        .catch(err => console.error('Error cargando roles:', err));
}

document.addEventListener('DOMContentLoaded', () => {
    loadRoles();
});

document.getElementById('formRol').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    let url = "{{ route('rols.store') }}";
    let method = "POST";

    if (editMode) {
        const id = document.getElementById('rol_id').value;
        url = `/rols/${id}`;
        method = "POST";
        formData.append('_method', 'PATCH');
    }

    fetch(url, {
        method: method,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => Promise.reject(err));
        }
        return response.json();
    })
    .then(data => {
        closeModalRol();
        form.reset();
        loadRoles();
    })
    .catch(error => {
        alert('Error al guardar el rol. Verifica los datos.');
        console.error(error);
    });
});
</script>
@endsection
