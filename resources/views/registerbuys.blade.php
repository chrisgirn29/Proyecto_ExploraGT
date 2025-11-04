@extends('layout.app')
@section('contents')
<div class="-mx-4 sm:-mx-6 lg:-mx-8">

    <!-- Contenedor Principal -->
    <div class="bg-white rounded-none shadow-lg overflow-hidden w-full p-6 space-y-6 border border-gray-300">

        <!-- Encabezado -->
        <div>
            <h2 class="text-xl font-semibold text-[#11A1C5] mt-2 flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-6 h-6"></i> Nueva Compra
            </h2>
        </div>

        <!-- Proveedor -->
        <div class="bg-gray-50 p-4 shadow-sm border border-gray-300 rounded-none">
            <div class="relative flex items-center gap-2">
                <input id="buscarProveedor" type="text" placeholder="Buscar Proveedor..."
                    class="flex-1 border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#11A1C5]">

                <a href="/proveedores/view"
                   class="bg-[#11A1C5] hover:bg-[#0d7d98] text-white px-4 py-2 rounded shadow border border-[#0d7d98] flex items-center gap-1">
                    <i data-lucide="user-plus" class="w-5 h-5"></i> Agregar Proveedor
                </a>

                <button id="quitarProveedor"
                        class="bg-red-600 hover:bg-red-800 text-white px-4 py-2 rounded shadow flex items-center gap-1">
                    <i data-lucide="trash-2" class="w-5 h-5"></i> Quitar
                </button>
            </div>

            <!-- Resultados Proveedor -->
            <div id="resultadosProveedor"
                class="absolute z-10 bg-white border border-gray-300 w-full mt-1 rounded shadow-md hidden">
            </div>

            <!-- Hidden inputs -->
            <input type="hidden" id="idProveedor" name="id_proveedor">
            <input type="hidden" id="inputIdCompra" name="id_compra">

            <div class="grid grid-cols-2 gap-6 mt-4 text-sm">
                <div class="space-y-1">
                    <p><span class="font-semibold">Codigo Proveedor.:</span> <span id="idProveedorLabel"></span></p>
                    <p><span class="font-semibold">Nombre Proveedor.:</span> <span id="nombreProveedor"></span></p>
                    <p><span class="font-semibold">NIT Emisor.:</span> <span id="nitProveedor"></span></p>
                    <p><span class="font-semibold">Codigo Compra.:</span> <span id="idCompra"></span></p>
                </div>
                <div class="space-y-1">
                    <p class="flex items-center gap-2">
                        <span class="font-semibold w-32">Número Factura:</span>
                        <input type="text" id="numFactura" name="num_factura"
                               class="flex-1 border border-gray-300 p-1 rounded focus:outline-none focus:ring-2 focus:ring-[#11A1C5]">
                    </p>
                    <p class="flex items-center gap-2">
                        <span class="font-semibold w-32">Serie Factura:</span>
                        <input type="text" id="serieFactura" name="serie_factura"
                               class="flex-1 border border-gray-300 p-1 rounded focus:outline-none focus:ring-2 focus:ring-[#11A1C5]">
                    </p>
                    <p class="flex items-center gap-2">
                        <span class="font-semibold w-32">Fecha Emisión:</span>
                        <input type="date" id="fechaFactura" name="fecha_factura"
                               class="flex-1 border border-gray-300 p-1 rounded focus:outline-none focus:ring-2 focus:ring-[#11A1C5]">
                    </p>
                    <p class="flex items-center gap-2">
                        <span class="font-semibold w-32">Total Factura:</span>
                        <input type="number" step="0.01" id="totalFactura" name="total_factura"
                               class="flex-1 border border-gray-300 p-1 rounded focus:outline-none focus:ring-2 focus:ring-[#11A1C5]">
                    </p>
                </div>
            </div>
        </div>

        <!-- Producto -->
        <div class="bg-[#11A1C5]/10 p-4 shadow-sm flex flex-col gap-2 border border-gray-300 rounded-none relative">
            <div class="flex items-center gap-3">
                <label class="w-28 font-semibold text-gray-700 flex items-center gap-2">
                    <i data-lucide="package" class="w-5 h-5 text-[#11A1C5]"></i> Producto:
                </label>
                <input type="text" id="buscarProducto" placeholder="Buscar producto..."
                    class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#11A1C5]">
            </div>

            <!-- Resultados Producto -->
            <div id="resultadosProducto"
                class="absolute top-16 left-0 right-0 z-10 bg-white border border-gray-300 rounded shadow-md hidden">
            </div>
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse border border-gray-300 rounded-none" id="tablaProductos">
                <thead class="bg-[#11A1C5] text-white text-sm">
                    <tr>
                        <th class="px-4 py-2 text-left">Código</th>
                        <th class="px-4 py-2 text-left">Producto</th>
                        <th class="px-4 py-2 text-left">Marca</th>
                        <th class="px-4 py-2 text-center">Cantidad</th>
                        <th class="px-4 py-2 text-center">Costo</th>
                        <th class="px-4 py-2 text-center">Subtotal</th>
                        <th class="px-4 py-2 text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="bg-white text-sm divide-y divide-gray-200">
                </tbody>
            </table>
        </div>

        <!-- Total -->
        <div class="bg-gray-50 p-4 shadow-inner flex justify-between items-center border border-gray-300 rounded-none">
            <span class="text-lg font-semibold">TOTAL</span>
            <span class="text-2xl font-bold text-[#11A1C5]" id="totalGeneral">Q. 0.00</span>
        </div>

        <!-- Usuario autenticado -->
        <input type="hidden" id="usuario" value="{{ Auth::user()->name }}">

        <div class="flex justify-end">
            <button id="btnGuardarCompra"
                class="flex items-center gap-2 bg-[#11A1C5] hover:bg-[#0d7d98] text-white px-6 py-3 shadow font-semibold border border-[#0d7d98] rounded">
                <i data-lucide="check-circle" class="w-6 h-6"></i> Realizar Operación
            </button>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://unpkg.com/lucide@latest"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
lucide.createIcons();

$(document).ready(function () {
    // OBTENER SIGUIENTE ID_COMPRA
    $.ajax({
        url: "{{ route('compras.nextId') }}",
        type: "GET",
        success: function (data) {
            $('#idCompra').text(data.nextId);
            $('#inputIdCompra').val(data.nextId);
        },
        error: function () {
            $('#idCompra').text("Error");
        }
    });

    // BUSCAR PROVEEDOR
    $('#buscarProveedor').on('keyup', function () {
        let query = $(this).val();
        if (query.length > 1) {
            $.ajax({
                url: "{{ route('proveedores.buscar') }}",
                type: "GET",
                data: { q: query },
                success: function (data) {
                    let html = '';
                    if (data.length > 0) {
                        data.forEach(proveedor => {
                            html += `<div class="px-4 py-2 hover:bg-gray-100 cursor-pointer seleccionarProveedor"
                                        data-id="${proveedor.id}"
                                        data-nombre="${proveedor.nombre}"
                                        data-nit="${proveedor.nit}">
                                        ${proveedor.id} - ${proveedor.nombre} - ${proveedor.nit}
                                    </div>`;
                        });
                    } else {
                        html = `<div class="px-4 py-2 text-gray-500">No se encontraron resultados</div>`;
                    }
                    $('#resultadosProveedor').html(html).removeClass('hidden');
                }
            });
        } else {
            $('#resultadosProveedor').addClass('hidden');
        }
    });

    $(document).on('click', '.seleccionarProveedor', function () {
        let id = $(this).data('id');
        let nombre = $(this).data('nombre');
        let nit = $(this).data('nit');

        $('#idProveedor').val(id);
        $('#idProveedorLabel').text(id);
        $('#nombreProveedor').text(nombre);
        $('#nitProveedor').text(nit);
        $('#buscarProveedor').val(nombre);
        $('#resultadosProveedor').addClass('hidden');
    });

    $('#quitarProveedor').on('click', function () {
        $('#idProveedor').val('');
        $('#idProveedorLabel').text('');
        $('#nombreProveedor').text('');
        $('#nitProveedor').text('');
        $('#buscarProveedor').val('');
    });

    // BUSCAR PRODUCTO
    $('#buscarProducto').on('keyup', function () {
        let query = $(this).val();
        if (query.length > 1) {
            $.ajax({
                url: "{{ route('productos.autocomplete') }}",
                type: "GET",
                data: { q: query },
                success: function (data) {
                    let html = '';
                    if (data.length > 0) {
                        data.forEach(prod => {
                            html += `<div class="px-4 py-2 hover:bg-gray-100 cursor-pointer seleccionarProducto"
                                        data-id="${prod.id_producto}"
                                        data-nombre="${prod.nombre}"
                                        data-marca="${prod.marca}">
                                        ${prod.id_producto}-${prod.nombre} - ${prod.marca}
                                    </div>`;
                        });
                    } else {
                        html = `<div class="px-4 py-2 text-gray-500">No se encontraron productos</div>`;
                    }
                    $('#resultadosProducto').html(html).removeClass('hidden');
                }
            });
        } else {
            $('#resultadosProducto').addClass('hidden');
        }
    });

    // AGREGAR PRODUCTO A TABLA
    $(document).on('click', '.seleccionarProducto', function () {
        let id = $(this).data('id');
        let nombre = $(this).data('nombre');
        let marca = $(this).data('marca');

        if ($(`#fila-${id}`).length > 0) {
            Swal.fire({
                icon: 'info',
                title: 'Producto ya agregado',
                text: 'El producto ya está agregado a la lista.',
                confirmButtonColor: '#11A1C5'
            });
            return;
        }

        let nuevaFila = `
            <tr id="fila-${id}">
                <td class="px-4 py-2">${id}</td>
                <td class="px-4 py-2">${nombre}</td>
                <td class="px-4 py-2">${marca}</td>
                <td class="px-4 py-2 text-center">
                    <input type="number" class="cantidad border w-16 text-center rounded" value="1" min="1">
                </td>
                <td class="px-4 py-2 text-center">
                    <input type="number" class="costo border w-20 text-center rounded" value="0" step="0.01">
                </td>
                <td class="px-4 py-2 text-center subtotal">Q. 0.00</td>
                <td class="px-4 py-2 text-center">
                    <button class="eliminar text-red-600 hover:text-red-800">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#tablaProductos tbody').append(nuevaFila);
        $('#resultadosProducto').addClass('hidden');
        $('#buscarProducto').val('');
        lucide.createIcons();
        actualizarTotal();
    });

    // CALCULO DE SUBTOTAL Y TOTAL
    $(document).on('input', '.cantidad, .costo', function () {
        let fila = $(this).closest('tr');
        let cantidad = parseFloat(fila.find('.cantidad').val()) || 0;
        let costo = parseFloat(fila.find('.costo').val()) || 0;
        let subtotal = cantidad * costo;
        fila.find('.subtotal').text(`Q. ${subtotal.toFixed(2)}`);
        actualizarTotal();
    });

    $(document).on('click', '.eliminar', function () {
        $(this).closest('tr').remove();
        actualizarTotal();
    });

    function actualizarTotal() {
        let total = 0;
        $('#tablaProductos tbody tr').each(function () {
            let subtotal = $(this).find('.subtotal').text().replace('Q. ', '');
            total += parseFloat(subtotal) || 0;
        });
        $('#totalGeneral').text(`Q. ${total.toFixed(2)}`);
    }

    // GUARDAR COMPRA
    $('#btnGuardarCompra').on('click', function (e) {
        e.preventDefault();

        let idCompra = $('#inputIdCompra').val();
        let idProveedor = $('#idProveedor').val();
        let numFactura = $('#numFactura').val();
        let serieFactura = $('#serieFactura').val();
        let fechaFactura = $('#fechaFactura').val();
        let totalFactura = $('#totalFactura').val();
        let usuario = $('#usuario').val();

        if (!idProveedor || !numFactura || !fechaFactura || !totalFactura) {
            Swal.fire({
                icon: 'warning',
                title: 'Campos incompletos',
                text: 'Completa todos los campos de factura y proveedor.',
                confirmButtonColor: '#11A1C5'
            });
            return;
        }

        let productos = [];
        $('#tablaProductos tbody tr').each(function () {
            let id = $(this).find('td').eq(0).text();
            let cantidad = $(this).find('.cantidad').val();
            let monto = $(this).find('.costo').val();

            productos.push({
                id_producto: id,
                cantidad: cantidad,
                monto: monto,
                usuario: usuario
            });
        });

        if (productos.length === 0) {
            Swal.fire({
                icon: 'info',
                title: 'Sin productos',
                text: 'Agrega al menos un producto.',
                confirmButtonColor: '#11A1C5'
            });
            return;
        }

        $.ajax({
            url: "{{ route('compras.store') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id_compra: idCompra,
                proveedor: idProveedor,
                num_fac: numFactura,
                serie_fac: serieFactura,
                fecha_fac: fechaFactura,
                monto_fac: totalFactura,
                usuario: usuario,
                productos: productos
            },
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: 'Compra registrada correctamente.',
                    confirmButtonColor: '#11A1C5'
                }).then(() => {
                    location.reload();
                });
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error al registrar la compra.',
                    confirmButtonColor: '#11A1C5'
                });
            }
        });
    });

});
</script>
@endsection
