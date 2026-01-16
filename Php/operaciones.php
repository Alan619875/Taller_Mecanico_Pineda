<?php

include('vistas.php');
$idopc = $_GET['idopc'];

switch ($idopc) {

    case 4:
        crudClientes();
        break;

    case 'editar':
        crudClientes();
        break;

    case 'Vehiculos':

        crudVehiculos();


        break;

    case 'Tservicio':

        CrudTiposervicio();

        break;


    case 8:

        DatosClientes();

        break;


    case 10:

        DatosVehiculos();

        break;

    case 'RllTServicio':

        DatosTipoServicios();

        break;

    case 'Servicios':

        CrudServicios();

        break;

    case 'RllTServiciosCV':

        DatosServiciosCompletos();

        break;


    case 'Pagos':

        CrudPagos();

        break;

    case 'datospagos':
        DatosPagos();
        break;


    case 'GraficaS':
        DatosGraficaServicios();

        break;

    case 'Fotografia':
        CrudFotografia();

        break;


    case 'Record':
        CrudRecordatorio();
        break;


    case 'ActualizarPassObligatorio':
        ActualizarPassObligatorio();
        break;


    case 'datosRecordatorios':
        
        DatosRecordatorios();

        break;

        case 'datosHistorialRecordatorios':
        
         DatosHistorialRecordatorios();

        break;
        case 'ContarNotificaciones': // <--- NUEVO
         ContarNotificacionesUsuario();
         break;


       
}


///////////////////////////////Cruds para  Insertar, Actualizar y Eliminar///////////////// 

function crudClientes()
{
    $con = $_GET['con'];
    $idr = $_GET['idr'];


    if ($con == "Insert") {

        global $obj;
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];
        $nombreU = $_POST['nombreU'];
        $contraseña = "1234";
        $direccion = $_POST['direccion'];


        // 1. Verificar Nombre de Usuario
        $sql_user = "SELECT id_cliente FROM cliente WHERE nombre_usuario = '$nombreU'";
        $resultado_user = $obj->consultardatos($sql_user);
        if (mysqli_num_rows($resultado_user) > 0) {
            // Devolver el mensaje de error completo
            echo "ERROR: El **Nombre de Usuario** ya está en uso. Por favor, elige otro.";
            exit;
        }

        // 2. Verificar Correo Electrónico
        $sql_email = "SELECT id_cliente FROM cliente WHERE email = '$correo'";
        $resultado_email = $obj->consultardatos($sql_email);
        if (mysqli_num_rows($resultado_email) > 0) {
            // Devolver el mensaje de error completo
            echo "ERROR: El **Correo Electrónico** ya está asociado a otra cuenta.";
            exit;
        }

        // 3. Si todo es único, se ejecuta la inserción
        $sql = "INSERT INTO cliente(nombre, apellidos, telefono, email, nombre_usuario, contraseña, direccion)
            VALUES ('$nombre', '$apellidos', '$telefono', '$correo', '$nombreU', '$contraseña', '$direccion')";

        $obj->guardarDatos($sql);
        // Mensaje de Éxito
        echo "Registro de cliente exitoso.";
    }


    if ($con == "UpdateClient") {

        global $obj;
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];
        $nombreU = $_POST['nombreU'];
        $contraseña = $_POST['contra'];
        $direccion = $_POST['direccion'];

        $sql = "UPDATE cliente SET 
  nombre = '$nombre',
  apellidos = '$apellidos',
  telefono = '$telefono',
  email = '$correo',
  nombre_usuario = '$nombreU',
  contraseña = '$contraseña',
  direccion = '$direccion'
  WHERE id_cliente = $idr";

        $obj->actualizadatos($sql);
        mostrarclientes();
    }

    if ($con == "Delete") {

        global $obj;

        $idr = $_GET['idr'];

        $sql = "DELETE FROM cliente WHERE id_cliente = $idr";
        $obj->eliminardatos($sql);
        mostrarclientes();
    }
}


function crudVehiculos()
{

    $con = $_GET['con'];
    $idr = $_GET['idr'];
    if ($con == "Insert") {

        global $obj;
        $id_cliente = $_POST['id_cliente'];
        $marca      = $_POST['marca'];
        $modelo     = $_POST['modelo'];
        $anio       = $_POST['año'];
        $placas     = $_POST['placas'];
        $num_serie  = $_POST['num_serie'];

        // 1. Verificar Número de Serie
        $sql_serie = "SELECT id_vehiculo FROM vehiculo WHERE numero_serie = '$num_serie'";
        $resultado_serie = $obj->consultardatos($sql_serie);
        if (mysqli_num_rows($resultado_serie) > 0) {
            // Devolver el mensaje de error completo
            echo "ERROR: El **Número de Serie** ya ha sido registrado para otro vehículo.";
            exit;
        }

        // 2. Verificar Placas
        $sql_placas = "SELECT id_vehiculo FROM vehiculo WHERE placas = '$placas'";
        $resultado_placas = $obj->consultardatos($sql_placas);
        if (mysqli_num_rows($resultado_placas) > 0) {
            // Devolver el mensaje de error completo
            echo "ERROR: Esas **Placas** ya han sido registradas para otro vehículo.";
            exit;
        }

        // 3. Si todo es único, se ejecuta la inserción
        $sql = "INSERT INTO vehiculo (id_cliente, marca, modelo, año, placas, numero_serie)
            VALUES ($id_cliente, '$marca', '$modelo', '$anio', '$placas', '$num_serie')";

        $obj->guardardatos($sql);
        // Mensaje de Éxito
        echo "Registro de vehículo exitoso.";
    }
    if ($con == "Actualizar") {

        global $obj;

        $EstadoV = $_POST['EstadoV'];
        /*$apellidos = $_POST['apellidos'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];
        $nombreU = $_POST['nombreU'];
        $contraseña = $_POST['contra'];
        $direccion = $_POST['direccion'];*/

        $sql = "UPDATE vehiculo SET estado = '$EstadoV' WHERE id_vehiculo = $idr";

        $obj->actualizadatos($sql);
    }


    //print_r($sql);

}


function CrudTiposervicio()
{

    $con = $_GET['con'];
    $idr = $_GET['idr'];

    if ($con == "Insert") {

        global $obj;
        $DescripcionS = $_POST['DescripcionS'];

        $sql = "INSERT INTO tipo_servicio (descripcion) VALUES  ('$DescripcionS')";

        $obj->guardardatos($sql);
    }

    if ($con == "Actualizar") {

        global $obj;
        $DescripcionS = $_POST['DescripcionS'];

        $sql = "INSERT INTO tipo_servicio (descripcion) VALUES  ('$DescripcionS')";

        $obj->guardardatos($sql);
    }


    if ($con == "Delete") {

        global $obj;

        $idr = $_GET['idr'];

        $sql = "DELETE FROM tipo_servicio WHERE id_tipo_servicio = $idr";
        $obj->eliminardatos($sql);
        mostrartiposervicio();
    }


    //print_r($sql);

}




function CrudServicios()
{

    $con = $_GET['con'];
    $idr = $_GET['idr'];

    if ($con == "Insert") {

        global $obj;
        $id_vehiculo = $_POST['id_vehiculo']; // Necesitamos este ID para actualizar la tabla 'vehiculo'
        $FechaS = $_POST['FechaS'];
        $TipodeServicio = $_POST['TipodeServicio'];
        $descripcion = $_POST['descripcion'];
        $Proxima_Fecha_Servivico = $_POST['FechaPxS'];
        $Kilometraje = $_POST['kilometraje'];
        $Proxima_Fecha_Kilometraje = $_POST['KilometrajePxF'];
        $Precio = $_POST['Precio'];


        // 1. REGISTRAR EL NUEVO SERVICIO
        $sql_insert_servicio = "INSERT INTO servicio (id_vehiculo,id_tipo_servicio,fecha_servicio,kilometraje,descripcion_trabajo,proximo_servicio_fecha,proximo_servicio_km,costo_servicio) 
                            VALUES 
                            ($id_vehiculo, $TipodeServicio, '$FechaS','$Kilometraje' ,'$descripcion','$Proxima_Fecha_Servivico',$Proxima_Fecha_Kilometraje,$Precio)";

        $obj->guardardatos($sql_insert_servicio);

        // 2. ACTUALIZAR EL ESTADO DEL VEHÍCULO A "En Servicio"

        $sql_update_estado = "UPDATE vehiculo SET estado = 'En Servicio' WHERE id_vehiculo = $id_vehiculo";

        $obj->guardardatos($sql_update_estado);

        echo "Servicio registrado y estado del vehículo actualizado a 'En Servicio'.";
    }

    if ($con == "Update") {

        global $obj;

        $id_vehiculo = $_POST['id_vehiculo'];
        $id_servicio = $idr;
        $EstadoServicio = $_POST['EstadoServicio'];


        if (!isset($_POST['id_vehiculo'])) {
            $sql_get_vehiculo = "SELECT id_vehiculo FROM servicio WHERE id_servicio = $id_servicio";
            $res_v = $obj->mostrardatos($sql_get_vehiculo);
            $id_vehiculo = $res_v['id_vehiculo'];
        } else {
            $id_vehiculo = $_POST['id_vehiculo'];
        }

        $sql_update_servicio = "UPDATE servicio SET estado_servicio = '$EstadoServicio' WHERE id_servicio = $id_servicio";
        $obj->actualizadatos($sql_update_servicio);


        if ($EstadoServicio == 'Finalizado') {

            $sql_contar_pendientes = "SELECT COUNT(*) AS total_pendientes 
                             FROM servicio 
                             WHERE id_vehiculo = $id_vehiculo 
                             AND estado_servicio != 'Finalizado'";

            $res_pendientes = $obj->mostrardatos($sql_contar_pendientes);
            $total_pendientes = $res_pendientes[0]['total_pendientes'];

            // b. SI EL CONTEO ES CERO (es decir, este fue el último servicio pendiente)
            if ($total_pendientes == 0) {

                // ACTUALIZAR EL ESTADO DEL VEHÍCULO A "Disponible"
                $sql_update_estado_vehiculo = "UPDATE vehiculo SET estado = 'Disponible' WHERE id_vehiculo = $id_vehiculo";
                $obj->actualizadatos($sql_update_estado_vehiculo);

                echo "Servicio finalizado. Vehículo marcado como Disponible. ✅";
            } else {
                echo "Servicio finalizado. Vehículo aún tiene $total_pendientes servicio(s) pendiente(s).";
            }
        } else {
            echo "Estado del servicio actualizado.";
        }
    }


    if ($con == "Delete") {

        global $obj;

        $idr = $_GET['idr'];

        $sql = "DELETE FROM tipo_servicio WHERE id_tipo_servicio = $idr";
        $obj->eliminardatos($sql);
        mostrartiposervicio();
    }

    //print_r($sql);

}


function CrudPagos()
{
    $con = $_GET['con'];
    $idr = $_GET['idr'];

    if ($con == "Insert") {

        global $obj;
        $id_servicio = $_POST['id_servicio'];
        $monto = $_POST['monto'];
        $monto_faltante = $_POST['monto_faltante'];
        $fecha_pago = $_POST['fecha_pago'];
        $estado_pago = $_POST['estado_pago'];

        // Si monto_faltante viene vacío, se manda como 0
        if ($monto_faltante == '') {
            $monto_faltante = '0';
        }

        if ($monto == '') {
            $monto = '0';
        }

        $sql = "INSERT INTO pago (id_servicio, monto, monto_faltante, fecha_pago, estado_pago) 
       VALUES ($id_servicio, $monto, $monto_faltante, '$fecha_pago', '$estado_pago')";

        $obj->guardardatos($sql);

        /* 2. Si el pago es COMPLETO, actualiza el estado del vehículo
        if ($estado_pago == 'Completo') {
            

            $sql_v = "SELECT id_vehiculo FROM servicio WHERE id_servicio = $id_servicio";
            $res_v = $obj->mostrardatos($sql_v);
            
            if (isset($res_v['id_vehiculo'])) {
                $id_vehiculo = $res_v['id_vehiculo'];
                $sql_update_vehiculo = "UPDATE vehiculo SET estado = 'Finalizado' WHERE id_vehiculo = $id_vehiculo";
                $obj->actualizadatos($sql_update_vehiculo);
            }
        }*/
    }

    if ($con == "Update") {

        global $obj;
        //$id_servicio = $_POST['id_servicio'];
        $monto = $_POST['monto'];
        $monto_faltante = $_POST['monto_faltante'];
        $fecha_pago = $_POST['fecha_pago'];
        $estado_pago = $_POST['estado_pago'];

        // Si monto_faltante viene vacío, se manda como 0
        if ($monto_faltante == '') {
            $monto_faltante = '0';
        }

        if ($monto == '') {
            $monto = '0';
        }

        $sql = "UPDATE pago SET monto = $monto , monto_faltante = $monto_faltante , fecha_pago = '$fecha_pago' , estado_pago = '$estado_pago' WHERE id_pago = $idr";

        $obj->actualizadatos($sql);
    }
}


///////////////fotografia///////////////////
/*function CrudFotografia()
{
    $con = $_GET['con'];

    if ($con == "Insert") {

        global $obj;

        // Recibir datos del formulario (igual que siempre)
        $id_servicio      = $_POST['id_servicio'];
        $descripcion_foto = $_POST['descripcion_foto'];

        // CONTAR cuántas fotos vienen
        $total_fotos = count($_FILES['imagen_archivo']['name']);

        // CICLO: Repetir esto por cada foto que contemos
        for ($i = 0; $i < $total_fotos; $i++) {

            // Datos del archivo actual (usamos [$i] para saber cual toca)
            $nombre_archivo = $_FILES['imagen_archivo']['name'][$i];
            $tmp_archivo    = $_FILES['imagen_archivo']['tmp_name'][$i];

            // Validamos que traiga nombre para no guardar vacíos
            if ($nombre_archivo != "") {

                // Definimos ruta
                $destino = "../imagenes_servicios/" . $nombre_archivo;
                
                // TU VALIDACIÓN: Verificar si esta foto ya existe
                $sql_fto = "SELECT id_foto FROM fotografia WHERE ruta_imagen = '$nombre_archivo'";
                $resultado_check = $obj->consultardatos($sql_fto);

                // Si NO existe (0 filas), entonces guardamos. Si existe, la ignora y sigue con la otra.
                if (mysqli_num_rows($resultado_check) == 0) {
                    
                    // 1. Copiar archivo
                    copy($tmp_archivo, $destino);

                    // 2. Insertar en BD
                    $sql = "INSERT INTO fotografia (id_servicio, ruta_imagen, descripcion_foto) 
                            VALUES ($id_servicio, '$nombre_archivo', '$descripcion_foto')";

                    $obj->guardardatos($sql);
                }
            }
        }
        
        echo "Proceso terminado.";
    }
}*/

function CrudFotografia()
{
    $con = $_GET['con'];

    if ($con == "Insert") {

        global $obj;

        $id_servicio = $_POST['id_servicio'];
        $desc_break  = $_POST['descripcion_foto_break'];
        $desc_new    = $_POST['descripcion_foto_new'];

        // Contamos fotos
        $total_break = @count($_FILES['imagen_archivo_break']['name']);
        $total_new   = @count($_FILES['imagen_archivo_new']['name']);

        // Calcular límite mayor
        $limite = $total_break;
        if ($total_new > $total_break) {
            $limite = $total_new;
        }

        // CICLO
        for ($i = 0; $i < $limite; $i++) {

            // 1. Iniciamos variables vacías (Esto es el secreto para no usar IFs raros)
            $ruta_d = "";
            $desc_d = "";
            $ruta_n = "";
            $desc_n = "";

            // --- PROCESAR DAÑADA ---
            // Usamos @ para evitar errores si no existe el archivo en esta vuelta
            $nombre_d = @$_FILES['imagen_archivo_break']['name'][$i];
            $tmp_d    = @$_FILES['imagen_archivo_break']['tmp_name'][$i];

            // Si trae nombre, llenamos la variable. Si no, se queda vacía como la definimos arriba.
            if ($nombre_d != "") {
                $ruta_d = "imagenes_piezas_dañandas/" . $nombre_d;
                $desc_d = $desc_break;
                @copy($tmp_d, "../imagenes_piezas_dañandas/" . $nombre_d);
            }

            // --- PROCESAR NUEVA ---
            $nombre_n = @$_FILES['imagen_archivo_new']['name'][$i];
            $tmp_n    = @$_FILES['imagen_archivo_new']['tmp_name'][$i];

            // Lo mismo: Si trae nombre, llenamos. Si no, se queda vacía.
            if ($nombre_n != "") {
                $ruta_n = "imagenes_piezas_nuevas/" . $nombre_n;
                $desc_n = $desc_new;
                @copy($tmp_n, "../imagenes_piezas_nuevas/" . $nombre_n);
            }

            // --- INSERTAR ---
            // El SQL inserta las variables. Si arriba no se llenaron, inserta comillas vacías.
            $sql = "INSERT INTO fotografia (
                        id_servicio, 
                        ruta_imagen_dañana, descripcion_foto_dañada, 
                        ruta_imagen_nueva, descripcion_foto_nueva
                    ) VALUES (
                        $id_servicio, 
                        '$ruta_d', '$desc_d', 
                        '$ruta_n', '$desc_n'
                    )";

            $obj->guardardatos($sql);
        }

        echo "Proceso terminado.";
    }
}

function CrudRecordatorio()
{

    $con = $_GET['con'];
    $idr = $_GET['idr'];


    if ($con == "Insert") {

        global $obj;
        $id_s = $_POST['id_servicio'];
        $FechaR = $_POST['FechaRecord'];
        $FechaV = $_POST['FechaVencimi'];
        $Tipo = $_POST['Tipo'];
        $Prioridad = $_POST['Prioridad'];


        // 1. Verificar Nombre de Usuario
        $sql_user = "SELECT id_recordatorio FROM recordatorio WHERE id_servicio  = $idr";
        $resultado_user = $obj->consultardatos($sql_user);
        if (mysqli_num_rows($resultado_user) > 0) {
            // Devolver el mensaje de error completo
            echo "ERROR: El **Recordatorio** ya a sido enviado para este servicio favor de verificar.";
            exit;
        }



        // 3. Si todo es único, se ejecuta la inserción
        $sql = "INSERT INTO recordatorio(id_servicio,fecha_recordatorio, tipo, prioridad, fecha_vencimiento)
            VALUES ($id_s,'$FechaR', '$Tipo', '$FechaV', '$Prioridad')";

        $obj->guardarDatos($sql);
        // Mensaje de Éxito
        echo "Registro de cliente exitoso.";
    }
}

//////////////////////////////////////Grafica/////////////////////////////
function DatosGraficaServicios()
{
    global $obj;
    $conexion = $obj->conexion();

    // La consulta usa DATE_FORMAT para extraer el mes y el año de la columna VARCHAR.
    // Se asume que el formato de fecha dentro de la columna VARCHAR es 'YYYY-MM-DD', 'YYYY-MM-DD HH:MM:SS', o similar.
    $sql = "
        SELECT 
            DATE_FORMAT(fecha_servicio, '%Y-%m') AS mes_servicio, 
            COUNT(*) AS total_servicios 
        FROM 
            servicio 
        GROUP BY 
            mes_servicio 
        ORDER BY 
            mes_servicio DESC
    ";

    $result = $conexion->query($sql);

    $meses = [];
    $totales = [];

    while ($row = $result->fetch_assoc()) {
        $meses[] = $row['mes_servicio'];
        $totales[] = $row['total_servicios'];
    }

    // El resultado JSON ahora devuelve el mes/año y el total de servicios
    echo json_encode(['mes_servicio' => $meses, 'total_servicios' => $totales]);
}
////////////////////////////Consultas para Rellenar las tablas con los datos/////////////////

function DatosClientes()
{
    global $obj;

    $sql = "SELECT * FROM cliente";
    $datos = $obj->mostrardatos($sql);

    $ListaProductos = [];

    foreach ($datos as $columna) {
        $ListaProductos[] = [
            'id_cliente' => $columna['id_cliente'],
            'nombre' => $columna['nombre'],
            'apellidos' => $columna['apellidos'],
            'telefono' => $columna['telefono'],
            'email' => $columna['email'],
            'nombre_usuario' => $columna['nombre_usuario'],
            'contraseña' => $columna['contraseña'],
            'direccion' => $columna['direccion'],
        ];
    }

    // Devolver los datos en formato JSON
    echo json_encode([
        "data" => $ListaProductos
    ]);
}


function DatosVehiculos()
{
    global $obj;

    $sql = "SELECT 
                v.id_vehiculo, 
                c.nombre AS nombre_cliente, 
                c.apellidos AS apellido_cliente,  
                v.marca, 
                v.modelo, 
                v.año, 
                v.placas, 
                v.numero_serie, 
                v.estado 
            FROM 
                vehiculo v
            JOIN 
                cliente c ON v.id_cliente = c.id_cliente";

    $datos = $obj->mostrardatos($sql);

    $ListaVehiculos = [];

    foreach ($datos as $columna) {
        $ListaVehiculos[] = [
            'id_vehiculo' => $columna['id_vehiculo'],
            // Claves separadas para nombre y apellido
            'nombre_cliente' => $columna['nombre_cliente'],
            'apellido_cliente' => $columna['apellido_cliente'],
            'marca' => $columna['marca'],
            'modelo' => $columna['modelo'],
            'año' => $columna['año'],
            'placas' => $columna['placas'],
            'numero_serie' => $columna['numero_serie'],
            'estado' => $columna['estado'],
        ];
    }

    echo json_encode([
        "data" => $ListaVehiculos
    ]);
}

function DatosTipoServicios()
{
    global $obj;

    $sql = "SELECT * FROM tipo_servicio";
    $datos = $obj->mostrardatos($sql);

    $ListaVehiculos = [];

    foreach ($datos as $columna) {
        $ListaVehiculos[] = [
            'id_tipo_servicio' => $columna['id_tipo_servicio'],
            'descripcion' => $columna['descripcion'],

        ];
    }

    // Devolver los datos en formato JSON
    //header('Content-Type: application/json');
    echo json_encode([
        "data" => $ListaVehiculos
    ]);
}

function DatosRecordatorios()
{
    global $obj;
    // Limpiamos buffer por si acaso
    ob_clean(); 
    header('Content-Type: application/json');

    // MODIFICACIÓN:
    // Usamos BETWEEN CURDATE() AND DATE_ADD(..., INTERVAL 2 DAY)
    // Esto filtra: HOY (5), MAÑANA (6) y PASADO MAÑANA (7). 
    // Lo que sea del 8 en adelante, lo ignora.
    
    $sql = "SELECT 
                r.id_recordatorio, 
                r.fecha_recordatorio, 
                r.tipo,
                r.prioridad,
                r.fecha_vencimiento,
                r.estatus, 
                c.email, 
                c.nombre AS nombre_cliente, 
                s.descripcion_trabajo, 
                v.marca, 
                v.modelo, 
                v.placas
            FROM recordatorio r
            INNER JOIN servicio s ON r.id_servicio = s.id_servicio
            INNER JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
            INNER JOIN cliente c ON v.id_cliente = c.id_cliente
            WHERE (r.estatus = 'pendiente' OR r.estatus = 'enviado') 
            AND r.fecha_recordatorio BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 2 DAY)
            ORDER BY r.fecha_recordatorio ASC"; 

    $datos = $obj->mostrardatos($sql);
    $ListaRecordatorios = [];

    foreach ($datos as $columna) {
        $ListaRecordatorios[] = [
            'id_recordatorio' => $columna['id_recordatorio'],
            'fecha_recordatorio' => $columna['fecha_recordatorio'],
            'tipo' => $columna['tipo'],
            'prioridad' => $columna['prioridad'],
            'fecha_vencimiento' => $columna['fecha_vencimiento'],
            // 'descripcion_recordatorio' => isset($columna['descripcion_recordatorio']) ? $columna['descripcion_recordatorio'] : 'Sin nota',
            'estatus' => $columna['estatus'],
            'email' => $columna['email'],
            'nombre_cliente' => $columna['nombre_cliente'],
            'descripcion_trabajo' => $columna['descripcion_trabajo'],
            'marca' => $columna['marca'],
            'modelo' => $columna['modelo'],
            'placas' => $columna['placas']
        ];
    }

    echo json_encode([ "data" => $ListaRecordatorios ]);
    exit;
}



function DatosHistorialRecordatorios()
{
    global $obj;
    // Limpiamos buffer por si acaso
    ob_clean(); 
    header('Content-Type: application/json');

    // MODIFICACIÓN HISTORIAL:
    // 1. Quitamos el WHERE de fechas (BETWEEN/CURDATE).
    // 2. Quitamos el filtro de estatus para ver TODO.
    // 3. Ordenamos DESC (Descendente) para ver lo más reciente primero.
    
    $sql = "SELECT 
                r.id_recordatorio, 
                r.fecha_recordatorio, 
                r.tipo,
                r.prioridad,
                r.fecha_vencimiento,
                r.estatus, 
                c.email, 
                c.nombre AS nombre_cliente, 
                s.descripcion_trabajo, 
                v.marca, 
                v.modelo, 
                v.placas
            FROM recordatorio r
            INNER JOIN servicio s ON r.id_servicio = s.id_servicio
            INNER JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
            INNER JOIN cliente c ON v.id_cliente = c.id_cliente
            -- Aquí NO ponemos WHERE para que traiga todo el historial
            ORDER BY r.fecha_recordatorio DESC"; 

    $datos = $obj->mostrardatos($sql);
    $ListaRecordatorios = [];

    foreach ($datos as $columna) {
        $ListaRecordatorios[] = [
            'id_recordatorio' => $columna['id_recordatorio'],
            'fecha_recordatorio' => $columna['fecha_recordatorio'],
            'tipo' => $columna['tipo'],
            'prioridad' => $columna['prioridad'],
            'fecha_vencimiento' => $columna['fecha_vencimiento'],
            'estatus' => $columna['estatus'],
            'email' => $columna['email'],
            'nombre_cliente' => $columna['nombre_cliente'],
            'descripcion_trabajo' => $columna['descripcion_trabajo'],
            'marca' => $columna['marca'],
            'modelo' => $columna['modelo'],
            'placas' => $columna['placas']
        ];
    }

    echo json_encode([ "data" => $ListaRecordatorios ]);
    exit;
}

function DatosServiciosCompletos()
{
    global $obj;

    $sql = "SELECT 
        s.id_servicio, 
        s.fecha_servicio, 
        s.kilometraje, 
        s.descripcion_trabajo,
        s.proximo_servicio_fecha,
        s.proximo_servicio_km,
        s.costo_servicio,
        s.estado_servicio,
        ts.descripcion AS descripcion_tipo_servicio,
        
        -- Datos del Vehículo
        v.id_vehiculo,
        v.marca AS marca_vehiculo, 
        v.modelo AS modelo_vehiculo, 
        v.placas AS placas,
        v.estado AS estado_vehiculo, 
        
        -- Datos del Pago (LEFT JOIN)
        p.id_pago,
        p.estado_pago AS estado_pago,

        -- Datos del Cliente
        c.nombre AS nombre_cliente, 
        c.apellidos AS apellido_cliente 
    FROM 
        servicio s
    JOIN 
        tipo_servicio ts ON s.id_tipo_servicio = ts.id_tipo_servicio
    JOIN 
        vehiculo v ON s.id_vehiculo = v.id_vehiculo
    JOIN 
        cliente c ON v.id_cliente = c.id_cliente
    LEFT JOIN
        pago p ON s.id_servicio = p.id_servicio
        
    ORDER BY s.id_servicio DESC"; /* <--- ESTO ORDENA LOS DATOS (DESC = Del más nuevo al más viejo) */

    $datos = $obj->mostrardatos($sql);

    $ListaServicios = [];

    foreach ($datos as $columna) {
        $ListaServicios[] = [
            'id_servicio' => $columna['id_servicio'],
            'tipo_servicio' => $columna['descripcion_tipo_servicio'],
            'fecha_servicio' => $columna['fecha_servicio'],
            'costo_servicio' => $columna['costo_servicio'],
            'estado_servicio' => $columna['estado_servicio'],

            // VEHÍCULO
            'id_vehiculo' => $columna['id_vehiculo'],
            'marca_modelo' => $columna['marca_vehiculo'] . ' ' . $columna['modelo_vehiculo'],
            'placas' => $columna['placas'],
            'estado_vehiculo' => $columna['estado_vehiculo'],

            // PAGO
            'id_pago' => $columna['id_pago'], 
            'estado_pago' => $columna['estado_pago'] ?: 'Pendiente',

            // CLIENTE
            'nombre_cliente' => $columna['nombre_cliente'],
            'apellido_cliente' => $columna['apellido_cliente'],
        ];
    }

    echo json_encode([
        "data" => $ListaServicios
    ]);
}


function DatosPagos()
{
    global $obj;

    // Consulta SQL con Cuádruple JOIN (pago -> servicio -> vehiculo -> cliente)
    $sql = "SELECT 
                -- Datos del Cliente
                c.nombre AS nombre_cliente, 
                c.apellidos AS apellido_cliente,
                
                -- Datos del Vehículo
                v.marca, 
                v.modelo, 
                v.año,
                v.placas, 
                v.estado,
                
                -- Datos del Servicio
                s.fecha_servicio, 
                s.kilometraje, 
                s.descripcion_trabajo,
                s.proximo_servicio_fecha,
                s.proximo_servicio_km,
                s.costo_servicio,
                
                -- Datos del Pago
                p.id_pago,
                p.monto,
                p.monto_faltante,
                p.fecha_pago,
                p.estado_pago
            FROM 
                pago p
            JOIN 
                servicio s ON p.id_servicio = s.id_servicio  -- Enlaza Pago con Servicio
            JOIN 
                vehiculo v ON s.id_vehiculo = v.id_vehiculo   -- Enlaza Servicio con Vehículo
            JOIN 
                cliente c ON v.id_cliente = c.id_cliente;     -- Enlaza Vehículo con Cliente";

    $datos = $obj->mostrardatos($sql);

    $ListaServicios = [];

    foreach ($datos as $columna) {
        $ListaServicios[] = [

            // CLIENTE
            'nombre_cliente' => $columna['nombre_cliente'],
            'apellido_cliente' => $columna['apellido_cliente'],

            // SERVICIO
            'fecha_servicio' => $columna['fecha_servicio'],
            'kilometraje' => $columna['kilometraje'],
            'descripcion_trabajo' => $columna['descripcion_trabajo'],
            'proximo_servicio_fecha' => $columna['proximo_servicio_fecha'],
            'proximo_servicio_km' => $columna['proximo_servicio_km'],
            'costo_servicio' => $columna['costo_servicio'],

            // VEHÍCULO
            'marca' => $columna['marca'],
            'modelo' => $columna['modelo'],
            'año' => $columna['año'],
            'placas' => $columna['placas'],
            'estado_vehiculo' => $columna['estado'],

            // PAGO
            'id_pago' => $columna['id_pago'],
            'monto_pago' => $columna['monto'],
            'monto_faltante' => $columna['monto_faltante'],
            'fecha_pago' => $columna['fecha_pago'],
            'estado_pago' => $columna['estado_pago'],
        ];
    }

    echo json_encode([
        "data" => $ListaServicios
    ]);
}

function ActualizarPassObligatorio()
{
    // Importante: Acceder a la sesión para saber QUIÉN es el cliente
    session_start();
    global $obj;

    // Verificar que tengamos el ID del cliente en sesión
    if (!isset($_SESSION['id_cliente'])) {
        echo "Error: Sesión no iniciada";
        return;
    }

    $id_cliente = $_SESSION['id_cliente'];

    // Recibimos la contraseña del AJAX
    if (isset($_POST['nueva_pass'])) {
        $nueva_pass = $_POST['nueva_pass'];

        // Ejecutamos el UPDATE
        // NOTA: Si usas 'contraseña' con 'ñ' asegúrate que tu BD soporte UTF8, 
        // si no, verifica si la columna se llama 'contrasenia' o 'password'.
        $sql = "UPDATE cliente SET contraseña = '$nueva_pass' WHERE id_cliente = $id_cliente";

        // Ejecutar query directamente para probar (o usa tu método $obj->actualizadatos)
        // Usaré tu método actualizadatos asumiendo que devuelve true/false o ejecuta bien
        $obj->actualizadatos($sql);

        // Como tu método actualizadatos() en conexion.php no retorna true/false explícito
        // (solo hace mysqli_query), asumiremos que si llega aquí funcionó, 
        // o puedes hacer una verificación extra:
        echo "Exito";
    } else {
        echo "Error: Datos no recibidos";
    }
}
function ContarNotificacionesUsuario() {
    session_start();
    global $obj;

    if (!isset($_SESSION['id_cliente'])) { echo "0"; return; }
    $idCliente = $_SESSION['id_cliente'];

    // Contamos recordatorios de HOY en adelante (o pendientes/enviados)
    $sql = "SELECT COUNT(*) as total
            FROM recordatorio r
            INNER JOIN servicio s ON r.id_servicio = s.id_servicio
            INNER JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
            WHERE v.id_cliente = $idCliente
            AND (r.estatus = 'pendiente' OR r.estatus = 'enviado')
            AND r.fecha_recordatorio <= DATE_ADD(CURDATE(), INTERVAL 5 DAY)"; 
            // Mostramos alertas de hasta 5 días en el futuro o pasadas

    $res = $obj->mostrardatos($sql);
    
    // Devolvemos solo el número
    echo $res[0]['total']; 
}
