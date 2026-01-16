<?php
// 1. INCLUSIONES Y CONFIGURACIÓN
include "../conexion.php";
include "enviarCorreo.php";

date_default_timezone_set('America/Ojinaga');
$hoy = date("Y-m-d");

// Instanciamos tu clase de Base de Datos
$obj = new OperacionesBd();

// ---------------------------------------------------------
// 2. BUSCAR RECORDATORIOS PENDIENTES
// ---------------------------------------------------------
$sql_pendientes = "SELECT r.*, c.email, c.nombre, s.descripcion_trabajo, 
                          v.marca, v.modelo, v.placas
                   FROM recordatorio r
                   INNER JOIN servicio s ON r.id_servicio = s.id_servicio
                   INNER JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
                   INNER JOIN cliente c ON v.id_cliente = c.id_cliente
                   WHERE r.fecha_recordatorio = '$hoy' 
                   AND r.estatus = 'pendiente'";

$result_pendientes = $obj->consultardatos($sql_pendientes);

// ---------------------------------------------------------
// 3. VALIDACIÓN: ¿HAY DATOS PARA PROCESAR?
// ---------------------------------------------------------
// Si NO hay filas pendientes, verificamos si ya se enviaron o si no existen.
if (mysqli_num_rows($result_pendientes) == 0) {
    
    // Consultamos si ya hay estatus 'enviado' para hoy
    $sql_check = "SELECT id_recordatorio FROM recordatorio 
                  WHERE fecha_recordatorio = '$hoy' AND estatus = 'enviado'";
    $res_check = $obj->consultardatos($sql_check);

    ob_clean(); // Limpiamos buffer para respuesta limpia

    if (mysqli_num_rows($res_check) > 0) {
        echo "ERROR: Ya se enviaron los recordatorios del día de hoy.";
    } else {
        echo "ERROR: No hay recordatorios programados para hoy ($hoy).";
    }
    
    // Terminamos el script aquí porque no hay nada más que hacer
    exit; 
}

// ---------------------------------------------------------
// 4. PROCESO DE ENVÍO DE CORREOS
// ---------------------------------------------------------
$contador_enviados = 0;

while ($row = mysqli_fetch_assoc($result_pendientes)) {

   // ---------------------------------------------------------
    // 1. EXTRACCIÓN DE DATOS (Igual que antes, limpio y ordenado)
    // ---------------------------------------------------------
    $nombre   = $row['nombre'];
    $marca    = $row['marca'];
    $modelo   = $row['modelo'];
    $placas   = $row['placas'];
    $trabajo  = $row['descripcion_trabajo'];
    $fecha    = $row['fecha_recordatorio'];
    $email    = $row['email'];
    $id_rec   = $row['id_recordatorio'];

    // ---------------------------------------------------------
    // 2. CONSTRUCCIÓN DEL MENSAJE "PRO"
    // ---------------------------------------------------------
    // Usamos un div contenedor con borde y fuente Arial para que se vea bien en todos lados.
    
  $mensajeHTML = "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden;'>
        
        <div style='background-color: #5E3D36; color: #ffffff; padding: 20px; text-align: center;'>
            <h2 style='margin: 0; font-size: 24px;'>Recordatorio de Servicio</h2>
            <p style='margin: 5px 0 0 0; font-size: 14px;'>Taller Mecánico Pineda</p>
        </div>

        <div style='padding: 20px; color: #333333;'>
            <p style='font-size: 16px;'>Hola <b>$nombre</b>,</p>
            
            <p style='line-height: 1.5;'>
                Esperamos que se encuentre bien. Le escribimos para recordarle que tiene un servicio programado próximamente.
            </p>

            <div style='background-color: #f9f9f9; padding: 15px; border-left: 5px solid #DC7317; margin: 20px 0; border-radius: 4px;'>
                <ul style='list-style: none; padding: 0; margin: 0;'>
                    <li style='margin-bottom: 10px;'>🚗 <b>Vehículo:</b> $marca $modelo</li>
                    <li style='margin-bottom: 10px;'>🔢 <b>Placas:</b> $placas</li>
                    <li style='margin-bottom: 10px;'>🔧 <b>Trabajo a realizar:</b> $trabajo</li>
                    <li style='margin-bottom: 0;'>📅 <b>Fecha programada:</b> <span style='color: #DC7317; font-weight: bold;'>$fecha</span></li>
                </ul>
            </div>

            <p style='line-height: 1.5;'>
                Si necesita reprogramar su cita o tiene alguna duda, por favor contáctenos lo antes posible.
            </p>
            
            
        </div>

        <div style='background-color: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #777777;'>
            <p style='margin: 0;'>Taller Mecánico Pineda - Servicio Profesional</p>
            <p style='margin: 5px 0;'>Gracias por su preferencia.</p>
        </div>
    </div>
    ";
    // Intentamos enviar el correo
    $enviado = enviarCorreo($email, "Recordatorio de Servicio", $mensajeHTML);

    // Si el correo se envió correctamente, actualizamos la BD
    if ($enviado) {
        $sql_update = "UPDATE recordatorio SET estatus='enviado' WHERE id_recordatorio = '$id_rec'";
        $obj->actualizadatos($sql_update);
        
        $contador_enviados++;
    }
}

// ---------------------------------------------------------
// 5. RESULTADO FINAL
// ---------------------------------------------------------
ob_clean(); // Limpiamos cualquier "warning" previo para mostrar solo el mensaje final

if ($contador_enviados > 0) {
    echo "Proceso finalizado. Se enviaron $contador_enviados recordatorios.";
} else {
    // Entró al ciclo pero falló el envío de correos (PHPMailer error)
    echo "ERROR: Hubo un problema al intentar enviar los correos.";
}
?>