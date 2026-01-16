<?php
include("conexion.php");
$obj = new OperacionesBd;

$idopc = $_GET['idopc'];

switch ($idopc) {
    case 1:
    case 2:
    case 3:
    case 7:
    case 9:
    case 11:
    case 12:
    case 13:
    case 14:
    case 'editar':
    case 'Asignacion':
    case 'Asignar':
    case 'fmrTipoDServicio':
    case 'mTipoServicios':
    case 'editTipoS':
    case 'AsignarServicio':
    case 'MServicios':
    case 'PruebaFetch':
    case 'RealizarPago':
    case 'MPagos':
    case 'VerPago':
    case 'FinalizarServicio':
    case 'VerDetalleHistorial':
    case 'GtaficaServicios':     // <--- NUEVO CASO EXCLUSIVO PARA EL MODAL DE USUARIO
    case 'AgregarFotografia':
    case 'AgregarRecordatorio':
    case 'MRecordarios':
    case 'MRecordariosHistorial':
    case 'NotificacionesUser':
        case 'HistorialAdmin':
        $obj->vistas();
        break;


    case 4:
    case 5:
    case 6:
    case 'Vehiculos':
    case 'Tservicio':
    case 'RllTServicio':
    case 'Servicios':
    case 10:
    case 8:
    case 'RllTServiciosCV':
    case 'Pagos':
    case 'datospagos':
    case 'GraficaS':
    case 'editar':
    case 'Fotografia':
    case 'ActualizarPassObligatorio':
    case 'Record':
    case 'datosRecordatorios':
    case 'datosHistorialRecordatorios':
    case 'ContarNotificaciones':
        $obj->operaciones_bd();

        break;
}
