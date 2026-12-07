<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles de Solicitudes</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        .logo-container {
            margin-bottom: 5px;
        }

        .logo-container img {
            height: 35px;
            margin-top: -20px;
            display: block;
        }

        .title {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>
<body>

    {{-- Logo --}}
    <div class="logo-container">
        <img src="{{ $logoBase64 }}" alt="Logo">
    </div>

    {{-- Título --}}
    <div class="title">Listado de Detalles de Solicitudes</div>

    {{-- Tabla --}}
    <table>
        <thead>
            <tr>
                <th>ID Solicitud</th>
                <th>Producto</th>
                <th>Código</th>
                <th>Cantidad</th>
                <th>Unidad</th>
                <th>Precio Unitario</th>
                <th>Precio Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detalles as $detalle)
                <tr>
                    <td>{{ $detalle->solicitud_id }}</td>
                    <td>{{ $detalle->codigo_con_referencia }}</td>
                    <td>{{ $detalle->producto_nombre }}</td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>{{ $detalle->unidad }}</td>
                    <td>{{ number_format($detalle->precio_unitario, 2) }} €</td>
                    <td>{{ number_format($detalle->precio_total, 2) }} €</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
