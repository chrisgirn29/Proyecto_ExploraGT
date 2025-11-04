<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Productos con Stock Bajo</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f0f0f0; }
        .low-stock { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Productos con Stock Bajo</h2>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $p)
                <tr>
                    <td>{{ $p->id_producto }}</td>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->categoria_nombre }}</td>
                    <td class="low-stock">{{ $p->stock }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
