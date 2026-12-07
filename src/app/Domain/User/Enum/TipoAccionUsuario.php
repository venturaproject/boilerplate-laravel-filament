<?php

declare(strict_types=1);

namespace App\Domain\User\Enum;

enum TipoAccionUsuario: string
{
    // Solicitudes
    case CrearSolicitud = 'crear_solicitud';
    case EditarSolicitud = 'editar_solicitud';
    case EnviarSolicitud = 'enviar_solicitud';
    case EliminarSolicitud = 'eliminar_solicitud';
    case AprobarSolicitud = 'aprobar_solicitud';
    case ReenviarSolicitud = 'reenviar_solicitud';
    case DevolverSolicitud = 'devolver_solicitud';
    case DuplicarSolicitud = 'duplicar_solicitud';
    case RecepcionarPrepedido = 'recepcionar_prepedido';
    case RecepcionarPrepedidoDetalle = 'recepcionar_prepedido_detalle';

    // Exportaciones
    case ExportarSolicitudPdf = 'exportar_pdf';
    case ExportarSolicitudExcel = 'exportar_excel';

    // Detalles
    case CrearPrepedidoAlmacen = 'crear_prepedido_almacen';
    case CrearPrepedidoCompras = 'crear_prepedido_compras';
    case TransferirAlmacenACompras = 'transferir_almacen_a_compras';

    // Autenticación
    case Login = 'login';
    case Logout = 'logout';

    public function label(): string
    {
        return match ($this) {
            self::CrearSolicitud => 'Crear solicitud',
            self::EditarSolicitud => 'Editar solicitud',
            self::EnviarSolicitud => 'Enviar solicitud',
            self::EliminarSolicitud => 'Eliminar solicitud',
            self::AprobarSolicitud => 'Aprobar solicitud',
            self::ReenviarSolicitud => 'Reenviar solicitud',
            self::DevolverSolicitud => 'Devolver solicitud',
            self::DuplicarSolicitud => 'Duplicar solicitud',
            self::ExportarSolicitudPdf => 'Exportar solicitud a PDF',
            self::ExportarSolicitudExcel => 'Exportar solicitud a Excel',
            self::CrearPrepedidoAlmacen => 'Crear prepedido desde almacén',
            self::CrearPrepedidoCompras => 'Crear prepedido desde compras',
            self::TransferirAlmacenACompras => 'Transferir de almacén a compras',
            self::RecepcionarPrepedido => 'Recepcionar prepedido',
            self::RecepcionarPrepedidoDetalle => 'Recepcionar detalle de prepedido',
            self::Login => 'Inicio de sesión',
            self::Logout => 'Cierre de sesión',
        };
    }
}
