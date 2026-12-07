<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'Segoe UI', Roboto, sans-serif;
            font-size: 14px;
            color: #333;
            background-color: #f9f9f9;
            padding: 30px 16px;
            line-height: 1.5;
        }

        h1 {
            font-size: 22px;
            margin-bottom: 20px;
            color: #659fa6;
            text-align: center;
            border-bottom: 3px solid #659fa6;
            padding-bottom: 10px;
        }

        .box {
            background-color: #fff;
            padding: 25px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #659fa6;
            margin-top: 30px;
            padding-bottom: 5px;
            border-bottom: 2px solid #cbd5e0;
        }

        .label {
            font-weight: bold;
            color: #1b3c43;
        }

        p {
            margin: 6px 0;
        }

        .credentials {
            margin-top: 16px;
            padding: 12px;
            background-color: #f1f5f9;
            border-radius: 4px;
            border: 1px solid #cbd5e0;
        }

        .footer-note {
            margin-top: 30px;
            font-size: 13px;
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>Credenciales de Acceso</h1>

        <p>Hola {{ $usuario->name }},</p>

        <p>Se te ha asignado acceso al sistema de gestión de solicitudes. A continuación, encontrarás tus credenciales:</p>

        <div class="credentials">
            <p><span class="label">Usuario:</span> {{ $usuario->username }}</p>
            <p><span class="label">Correo:</span> {{ $usuario->email }}</p>
            <p><span class="label">Contraseña:</span> {{ $password }}</p>
        </div>

        <p style="margin-top: 15px;">
            Puedes iniciar sesión en el sistema desde: 
            <a href="{{ config('app.url') }}" style="color: #659fa6; text-decoration: underline;">{{ config('app.url') }}</a>
        </p>

        <p class="footer-note">Este mensaje fue generado automáticamente.</p>
    </div>
</body>
</html>
