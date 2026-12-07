<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Solicitudes</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        .logo-container img {
            height: 35px;
            margin-top: -20px;
            display: block;
        }

        .title {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 12px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 60px; 
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    @foreach($solicitudes as $solicitud)
        <div class="logo-container">
            <img src="{{ $logoBase64 ?? '' }}" alt="Logo">
        </div>

        <div class="title">Solicitud #{{ $solicitud->id }}</div>

        <div class="grid">
            <div class="row">
                <div class="col">
                    <div class="label">Peticionario:</div>
                    <div class="value">{{ $solicitud->peticionario->name ?? '—' }}</div>
                </div>
                <div class="col">
                    <div class="label">Tipo de Solicitud:</div>
                    <div class="value">
                        {{ \App\Domain\Solicitud\Enum\TipoSolicitud::from($solicitud->tipo_solicitud)->label() }}</div>
                </div>
                <div class="col">
                    <div class="label">Importe Total:</div>
                    <div class="value">{{ number_format($solicitud->importe, 2) }}€</div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="label">Obra:</div>
                    <div class="value">{{ $solicitud->obra?->display_name }}</div>
                </div>
                <div class="col">
                    <div class="label">Lugar de Entrega:</div>
                    <div class="value">{{ $solicitud->lugarEntrega?->nombre ?? '—' }}</div>
                </div>
                <div class="col">
                    <div class="label">Fecha de Necesidad:</div>
                    <div class="value">
                        {{ \Illuminate\Support\Carbon::parse($solicitud->fecha_de_necesidad)->format('d/m/Y') }}</div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="label">Fecha de Creación:</div>
                    <div class="value">{{ $solicitud->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div class="col">
                    <div class="label">Estado:</div>
                    <div class="value">
                        {{ \App\Domain\Solicitud\Enum\EstadoSolicitud::from($solicitud->estado_id)->getLabel() }}</div>
                </div>
                <div class="col">
                    <div class="label">Nº de obra:</div>
                    <div class="value">{{ data_get($solicitud, 'numero_obra', '—') }}</div>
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
                @foreach($solicitud->detalles as $detalle)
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

        @if (!$loop->last)
            <div class="page-break"></div>
        @endif

    @endforeach

</body>

</html>
