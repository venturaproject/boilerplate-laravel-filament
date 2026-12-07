<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prepedido #{{ $prepedido->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        .logo-container {
            margin: 0 0 5px 0;
            padding: 0;
        }

        .logo-container img {
            height: 35px;
            margin-top: -40px;
            padding: 0;
            display: block;
        }

        .title {
            font-size: 14px;
            font-weight: bold;
            margin: 2px 0 10px 0;
        }

        .grid {
            width: 100%;
            margin-bottom: 20px;
        }

        .row {
            clear: both;
            width: 100%;
            margin-bottom: 10px;
        }

        .col {
            float: left;
            width: 32%;
            margin-right: 2%;
            box-sizing: border-box;
        }

        .col:nth-child(3n) {
            margin-right: 0;
        }

        .label {
            font-weight: bold;
            font-size: 11px;
            color: #666;
            margin-bottom: 2px;
            display: block;
        }

        .value {
            font-size: 12px;
            color: #111;
            margin-bottom: 4px;
        }

        ul {
            padding-left: 15px;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 50px;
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

<div class="logo-container">
    <img src="{{ $logoBase64 }}" alt="Logo">
</div>

<div class="title">Prepedido #{{ $prepedido->id }}</div>

<div class="grid">
    <div class="row">
        <div class="col">
            <div class="label">Peticionarios:</div>
            <div class="value">
                <ul>
                    @foreach(
                        $prepedido->detalles
                            ->map(fn($d) => $d->solicitudDetalle?->solicitud?->peticionario?->name)
                            ->filter()
                            ->unique()
                        as $peticionario
                    )
                        <li>{{ $peticionario }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="col">
            <div class="label">Tipo de Prepedido:</div>
            <div class="value">{{ $prepedido->tipoLabel() }}</div>
        </div>
        <div class="col">
            <div class="label">Importe Total:</div>
            <div class="value">{{ number_format($prepedido->importe_total, 2) }}€</div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="label">Delegaciones:</div>
            <div class="value">
                {{ $prepedido->detalles->map(fn($d) => $d->solicitudDetalle?->solicitud?->obra?->delegacion)->filter()->unique()->join(', ') }}
            </div>
        </div>
        <div class="col">
            <div class="label">Obras Relacionadas:</div>
            <div class="value">{{ $prepedido->obras_relacionadas }}</div>
        </div>
        <div class="col">
            <div class="label">Lugares de Entrega:</div>
            <div class="value">{{ $prepedido->lugares_entrega }}</div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="label">Fecha de creación:</div>
            <div class="value">{{ $prepedido->created_at->format('d/m/Y H:i') }}</div>
        </div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Código</th>
            <th>Cantidad</th>
            <th>Unidad</th>
            <th>Precio Unitario</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($prepedido->detalles as $detalle)
            <tr>
                <td>{{ $detalle->producto_nombre }}</td>
                <td>{{ $detalle->codigo_con_referencia }}</td>
                <td>{{ $detalle->cantidad }}</td>
                <td>{{ $detalle->unidad }}</td>
                <td>{{ number_format($detalle->precio_unitario, 2) }}€</td>
                <td>{{ number_format($detalle->precio_total, 2) }}€</td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
