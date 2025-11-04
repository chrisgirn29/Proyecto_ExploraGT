<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Punto de Venta</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    * {margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif;}
    body {
      background: #f5f6fa;
      height: 100vh;
      width: 100vw;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .container {
      background: #fff;
      border-radius: 0;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      overflow: hidden;
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      position: relative;
    }
    .header {
      display: grid;
      grid-template-columns: 150px 1fr 1fr auto;
      background: #2980b9;
      color: white;
      padding: 15px;
      align-items: center;
      gap: 20px;
      position: relative;
    }
    .logo input {display: none;}
    .logo label {
      display: inline-block;
      background: #1f6390;
      padding: 8px 12px;
      border-radius: 0;
      cursor: pointer;
      font-size: 14px;
    }
    .info {display: flex; flex-direction: column; gap: 5px;}
    .info span {font-size: 14px;}
    .client-info {display: flex; flex-direction: column; gap: 5px;}
    .user-menu {position: relative; cursor: pointer;}
    .user-menu i { font-size: 24px; }
    .user-menu .dropdown {
      display: none;
      position: absolute;
      top: 35px;
      right: 0;
      background: #fff;
      border: 1px solid #ccc;
      min-width: 150px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      z-index: 100;
      border-radius: 0;
    }
    .user-menu .dropdown a {
      display: block;
      padding: 10px 15px;
      color: #333;
      text-decoration: none;
      font-size: 14px;
    }
    .user-menu .dropdown a:hover {
      background: #2980b9;
      color: #fff;
    }
    .content {
      display: grid;
      grid-template-columns: 2fr 1fr;
      padding: 10px;
      gap: 15px;
      flex: 1;
      overflow: hidden;
    }
    .table-container {
      flex: 1;
      overflow-y: auto;
      max-height: 100%;
      border: 1px solid #ddd;
    }
    table {width: 100%; border-collapse: collapse; background: #fff;}
    th, td {
      padding: 10px;
      border-bottom: 1px solid #ddd;
      text-align: center;
      font-size: 14px;
    }
    th {background: #ecf0f1; font-weight: bold; position: sticky; top: 0; z-index: 2;}
    .acciones {display: flex; justify-content: center; gap: 8px;}
    .btn-delete, .btn-edit {
      color: white; border: none; padding: 6px 10px; border-radius: 0; cursor: pointer;
    }
    .btn-delete {background: #e74c3c;}
    .btn-edit {background: #e67e22;}
    .right-panel {
      background: #f4f6f7;
      border-radius: 0;
      padding: 15px;
      display: flex;
      flex-direction: column;
      justify-content: flex-start;
      height: 100%;
      position: relative;
    }
    .search {margin-bottom: 20px; position: relative;}
    .search label {font-weight: bold;}
    .search input {width: 100%; padding: 10px; margin-top: 5px; border-radius: 0; border: 1px solid #ccc;}
    #resultados-busqueda {
      position: absolute;
      top: 60px;
      left: 0;
      right: 0;
      background: #fff;
      border: 1px solid #ccc;
      max-height: 200px;
      overflow-y: auto;
      z-index: 100;
      display: none;
      list-style: none;
      padding: 0;
      margin: 0;
    }
    #resultados-busqueda li {
      padding: 8px 10px;
      cursor: pointer;
    }
    #resultados-busqueda li:hover {
      background-color: #2980b9;
      color: #fff;
    }
    .summary {display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px;}
    .actions button {
      width: 100%; padding: 12px; margin-bottom: 10px; font-size: 16px; border: none;
      border-radius: 0; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-cobrar {background: #27ae60; color: white;}
    .btn-validar {background: #3498db; color: white;}
    .footer {
      display: flex; justify-content: space-between; align-items: center;
      padding: 15px; background: #ecf0f1; border-top: 1px solid #ddd;
    }
    .total {font-size: 20px; font-weight: bold; color: #2c3e50;}
    .tipo {display: flex; align-items: center; gap: 10px;}
  </style>
</head>
<body>
<div class="container">
  <div class="header">
    <div class="logo">
      <label for="logoInput"><i class="fa fa-image"></i> Subir Logo</label>
      <input type="file" id="logoInput" accept="image/*">
    </div>
    <div class="info">
      <span><b style="font-size: 20px;">{{ $empresa->nombre_empresa }}</b></span>
      <span>Caja: ____</span>
      <span>Cajero: ____</span>
      <span>Trx: ____</span>
      <span>Usuario: {{ Auth::user()->name }}</span>
    </div>
    <div class="client-info">
      <p><strong>Cliente:</strong> {{ request('nombre', 'No proporcionado') }}</p>
      <p><strong>NIT:</strong> {{ request('nit', 'No proporcionado') }}</p>
      <p><strong>Dirección:</strong> {{ request('direccion', 'No proporcionada') }}</p>
      <span id="fecha"></span>
      <span id="hora"></span>
    </div>
    <div class="user-menu">
      <i class="fa fa-user-circle" id="userIcon"></i>
      <div class="dropdown" id="dropdownMenu">
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar sesión</a>
        <a href="/login">Cambiar usuario</a>
      </div>
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
      </form>
    </div>
  </div>

  <div class="content">
    <div class="table-container">
      <table id="tabla-productos">
        <thead>
          <tr>
            <th>Sel</th>
            <th>Código</th>
            <th>Cantidad</th>
            <th>Producto</th>
            <th>Precio U.</th>
            <th>SubTotal</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="checkbox"></td>
            <td>001</td>
            <td>2</td>
            <td>Ejemplo</td>
            <td>Q10.00</td>
            <td>Q20.00</td>
            <td>
              <div class="acciones">
                <button class="btn-edit"><i class="fa fa-pen"></i></button>
                <button class="btn-delete"><i class="fa fa-trash"></i></button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="right-panel">
      <div class="search">
        <label for="buscar">Artículo:</label>
        <input type="text" id="buscar" placeholder="Buscar por nombre o código" autocomplete="off">
        <ul id="resultados-busqueda"></ul>
      </div>
      <div class="summary">
        <span>Art.: 0</span>
        <span>Ahorro: Q0.00</span>
        <span>Sub Total: Q0.00</span>
      </div>
      <div class="actions">
        <button id="btn-cobrar" class="btn-cobrar" disabled><i class="fa fa-cash-register"></i> Cobrar</button>
        <button id="btn-validar" class="btn-validar" disabled><i class="fa fa-check"></i> Validar</button>
      </div>
    </div>
  </div>

  <div class="footer">
    <div class="tipo">
      <label>Seleccione el tipo de gestión:</label>
      <label><input type="radio" name="gestion" value="venta"> Venta</label>
      <label><input type="radio" name="gestion" value="cotizacion"> Cotización</label>
    </div>
    <div class="total">Total: Q0.00</div>
  </div>
</div>

<script>
const tablaProductos = document.getElementById('tabla-productos').querySelector('tbody');
const subtotalSpan = document.querySelector('.summary span:nth-child(3)');
const totalSpan = document.querySelector('.total');

function actualizarFechaHora() {
  const fecha = new Date();
  document.getElementById("fecha").textContent = "Fecha: " + fecha.toLocaleDateString();
  document.getElementById("hora").textContent = "Hora: " + fecha.toLocaleTimeString();
}
setInterval(actualizarFechaHora, 1000);
actualizarFechaHora();

// ✅ Solución: habilitar/deshabilitar botones según gestión
document.querySelectorAll("input[name='gestion']").forEach(radio => {
  radio.addEventListener("change", function() {
    if(this.value === "venta"){
      document.getElementById("btn-cobrar").disabled = false;
      document.getElementById("btn-validar").disabled = true;
    } else if(this.value === "cotizacion"){
      document.getElementById("btn-cobrar").disabled = true;
      document.getElementById("btn-validar").disabled = false;
    }
  });
});

function actualizarTotales() {
  let subtotal = 0;
  let totalArt = 0;
  tablaProductos.querySelectorAll('tr').forEach(fila => {
    const cantidad = parseFloat(fila.children[2].textContent);
    const precioU = parseFloat(fila.children[4].textContent.replace('Q',''));
    subtotal += cantidad * precioU;
    totalArt += cantidad;
    fila.children[5].textContent = `Q${(cantidad * precioU).toFixed(2)}`;
  });
  subtotalSpan.textContent = `Sub Total: Q${subtotal.toFixed(2)}`;
  totalSpan.textContent = `Total: Q${subtotal.toFixed(2)}`;
  document.querySelector('.summary span:first-child').textContent = `Art.: ${totalArt}`;
}

document.addEventListener("click", function(e) {
  if (e.target.closest(".btn-delete")) {
    const fila = e.target.closest("tr");
    fila.remove();
    actualizarTotales();
    Swal.fire({ icon: "success", title: "Artículo eliminado", showConfirmButton: false, timer: 1500 });
  } else if (e.target.closest(".btn-edit")) {
    const fila = e.target.closest("tr");
    const cantidadActual = parseInt(fila.children[2].textContent);

    Swal.fire({
      title: `Modificar cantidad de ${fila.children[3].textContent}`,
      input: 'number',
      inputLabel: 'Cantidad',
      inputValue: cantidadActual,
      showCancelButton: true,
      confirmButtonText: 'Aceptar',
      cancelButtonText: 'Cancelar',
      inputAttributes: { min: 1 }
    }).then(result => {
      if(result.isConfirmed){
        const nuevaCantidad = parseInt(result.value);
        if(isNaN(nuevaCantidad) || nuevaCantidad < 1){
          Swal.fire('Error','Cantidad inválida','error');
          return;
        }
        fila.children[2].textContent = nuevaCantidad;
        actualizarTotales();
      }
    });
  }
});

const userIcon = document.getElementById("userIcon");
const dropdownMenu = document.getElementById("dropdownMenu");
userIcon.addEventListener("click", () => {
  dropdownMenu.style.display = dropdownMenu.style.display === "block" ? "none" : "block";
});
document.addEventListener("click", e => {
  if (!userIcon.contains(e.target) && !dropdownMenu.contains(e.target)){
    dropdownMenu.style.display = "none";
  }
});

// Búsqueda y agregar producto con SweetAlert
const buscarInput = document.getElementById('buscar');
const resultadosBusqueda = document.getElementById('resultados-busqueda');

buscarInput.addEventListener('input', function() {
  const query = this.value;
  if(query.length < 1){
    resultadosBusqueda.style.display = 'none';
    resultadosBusqueda.innerHTML = '';
    return;
  }
  fetch(`/productos/buscar?query=${query}`)
    .then(response => response.json())
    .then(data => {
      resultadosBusqueda.innerHTML = '';
      if(data.length > 0){
        data.forEach(producto => {
          const li = document.createElement('li');
          li.textContent = `${producto.nombre} - Q${producto.precio_venta}`;
          li.addEventListener('click', () => {
            resultadosBusqueda.style.display = 'none';
            buscarInput.value = '';

            Swal.fire({
              title: `Cantidad de ${producto.nombre}`,
              input: 'number',
              inputLabel: 'Ingrese la cantidad',
              inputValue: 1,
              showCancelButton: true,
              confirmButtonText: 'Agregar',
              cancelButtonText: 'Cancelar',
              inputAttributes: { min: 1 }
            }).then(result => {
              if(result.isConfirmed){
                const cantidad = parseInt(result.value);
                if(isNaN(cantidad) || cantidad < 1){
                  Swal.fire('Error','Cantidad inválida','error');
                  return;
                }

                const fila = document.createElement('tr');
                fila.innerHTML = `
                  <td><input type="checkbox"></td>
                  <td>${producto.id_producto ?? producto.id}</td>
                  <td>${cantidad}</td>
                  <td>${producto.nombre}</td>
                  <td>Q${parseFloat(producto.precio_venta).toFixed(2)}</td>
                  <td>Q${(cantidad * parseFloat(producto.precio_venta)).toFixed(2)}</td>
                  <td>
                    <div class="acciones">
                      <button class="btn-edit"><i class="fa fa-pen"></i></button>
                      <button class="btn-delete"><i class="fa fa-trash"></i></button>
                    </div>
                  </td>
                `;
                tablaProductos.appendChild(fila);
                actualizarTotales();
              }
            });

          });
          resultadosBusqueda.appendChild(li);
        });
        resultadosBusqueda.style.display = 'block';
      } else {
        resultadosBusqueda.style.display = 'none';
      }
    });
});

document.addEventListener('click', function(e){
  if(!buscarInput.contains(e.target) && !resultadosBusqueda.contains(e.target)){
    resultadosBusqueda.style.display = 'none';
  }
});
</script>
</body>
</html>
