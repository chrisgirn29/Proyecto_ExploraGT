<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Estilo Tabla con Logo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 flex items-start justify-center min-h-screen pt-16">
    <div class="w-full max-w-4xl">
        <div class="bg-white shadow-lg rounded-none overflow-hidden flex">

            <div class="w-48 bg-gray-100 flex items-center justify-center p-4">
                <img src="ruta-del-logo.png" alt="Logo" class="object-contain h-32">
            </div>

            <!-- Formulario -->
            <div class="flex-1 divide-y divide-gray-300">
                <form action="{{ route('viewventas') }}" method="GET" class="divide-y divide-gray-300">

                    <!-- NIT o CF -->
                    <div class="flex items-center p-4">
                        <label class="w-32 font-semibold text-gray-700">NIT / CF</label>
                        <input type="text" id="nit" name="nit" placeholder="Ingrese NIT o CF"
                            class="flex-1 border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
                            required onblur="buscarCliente()">
                    </div>

                    <!-- Nombre -->
                    <div class="flex items-center p-4 bg-gray-50">
                        <label class="w-32 font-semibold text-gray-700">Nombre</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Nombre del cliente"
                            class="flex-1 border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">
                    </div>

                    <!-- Dirección -->
                    <div class="flex items-start p-4">
                        <label class="w-32 font-semibold text-gray-700 pt-2">Dirección</label>
                        <textarea id="direccion" name="direccion" rows="3" placeholder="Ingrese dirección"
                            class="flex-1 border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-green-400 focus:border-green-400"></textarea>
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-center p-4 bg-gray-50 gap-4">
                        <!-- Botón Continuar -->
                        <button type="submit" class="bg-blue-500 text-white px-5 py-2 rounded shadow hover:bg-blue-600 transition flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                            Continuar
                        </button>

                        <!-- Botón Cancelar -->
                        <button type="button" onclick="window.history.back();"
                                class="bg-gray-300 text-gray-700 px-5 py-2 rounded shadow hover:bg-gray-400 transition flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function buscarCliente() {
            const nit = document.getElementById("nit").value?.trim();
            if (!nit) return;

            fetch(`/clientes/buscar/${encodeURIComponent(nit)}`)
                .then(r => r.json())
                .then(data => {
                    if (data.exists) {
                        document.getElementById("nombre").value = data.nombre ?? '';
                        document.getElementById("direccion").value = data.direccion ?? '';
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Contribuyente no Encontrado',
                            text: 'Complete los datos y presione Continuar para registrarlo.',
                            confirmButtonText: 'Acep<!DOCTYPE html>
                        });
                        document.getElementById("nombre").value = '';
                        document.getElementById("direccion").value = '';
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error al buscar el cliente.'
                    });
                });
        }
    </script>
</body>
</html>
