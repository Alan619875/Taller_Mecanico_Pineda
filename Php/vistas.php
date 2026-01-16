<?php

$idopc = $_GET['idopc'];

switch ($idopc) {

  case 1:
    Formularioclientes();
    break;

  case 'editar':
    Formularioclientes();
    break;

  case 3:
    FormularioTipoServicio();
    break;

  case 7:

    mostrarclientes();

    break;

  case 11:
    mostrarveiculosuser();
    break;
  case 12:
    misveiculos();
    break;
  case 13:
    mostraruser();
    break;
  case 14:
    historialuser();
    break;

  case 'Asignacion':

    mostrarclientesAsignacion();

    break;

  case 'Asignar':

    FormularioVehiculos();

    break;

  case 'fmrTipoDServicio':

    FormularioTipoServicio();

    break;

  case 'mTipoServicios':

    mostrartiposervicio();

    break;


  case 'editTipoS':

    FormularioTipoServicio();

    break;

  case 9:

    mostrarVehiculoos();

    break;


  case 'AsignarServicio':

    FormularioServicios();

    break;


  case 'MServicios':
    mostrarServicios();

    break;

  case 'RealizarPago': // <-- AGREGAR ESTE NUEVO CASE
    FormularioPagos();
    break;

  case 'MPagos':
    mostrarPagos();
    break;

  case 'VerPago':
    FormularioPagos();
    break;


  case 'FinalizarServicio':

    FormularioFinalizarServicio();

    break;

  case 'VerDetalleHistorial':
    VerDetalleHistorial($_GET['idr']); // Llama a la función estética
    break;

  case 'GtaficaServicios':
    Grafica();
    break;

  case 'AgregarFotografia':

    FormularioFotografia();

    break;

  case 'AgregarRecordatorio':

    FormularioRecordatorio();

    break;

  case 'MRecordarios':

    mostrarTablaRecordatorios();

    break;

     case 'MRecordariosHistorial':

    mostrarTablaHistorialRecordatorios();

    break;
    case 'NotificacionesUser': // <--- NUEVO
        mostrarNotificacionesUsuario();
        break;
      case 'HistorialAdmin':
    mostrarHistorialCompletoCliente($_GET['idr']);
    break;
    
}


/////////////////////////Formulario Clientes/////////////////////////////

function Formularioclientes()
{
  global $obj;
  $idopc = $_GET['idopc'];
  $idr = $_GET["idr"];

  $campo = array('', '', '', '', '', '', '');


  if ($idopc == 1) {
    $idr = 0;
  }

  if ($idopc == 'editar') {
    $sql = "SELECT * FROM cliente WHERE id_cliente=" . $idr;
    $resultado = $obj->mostrardatos($sql);

    foreach ($resultado as $columna) {
      $campo[0] = $columna['nombre'];
      $campo[1] = $columna['apellidos'];
      $campo[2] = $columna['telefono'];
      $campo[3] = $columna['email'];
      $campo[4] = $columna['nombre_usuario'];
      $campo[5] = $columna['contraseña']; // Aquí traemos la contraseña real
      $campo[6] = $columna['direccion'];
    }
  }

?>

  <div class="login-box-modal">
    <h3 class="text-center">Registro de Usuarios</h3>
    <form class="row g-3" id="Formclientes" name="Formclientes">
      <div class="col-12 text-center ">
        <label for="inputEmail4" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $campo[0]; ?>">
      </div>
      <div class="col-6">
        <label for="inputPassword4" class="form-label">Apellidos</label>
        <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo $campo[1]; ?>">
      </div>
      <div class="col-6">
        <label for="inputAddress" class="form-label">Telefono</label>
        <input type="number" class="form-control" placeholder="1234 Main St" id="telefono" name="telefono" value="<?php echo $campo[2]; ?>">
      </div>

      <div class="col-6">
        <label for="inputAddress2" class="form-label">Email</label>
        <input type="text" class="form-control" placeholder="Apartment, studio, or floor" id="correo" name="correo" value="<?php echo $campo[3]; ?>">
      </div>

      <div class="col-12">
        <label for="inputAddress2" class="form-label">Nombre de Usuario</label>
        <input type="text" class="form-control" placeholder="Apartment, studio, or floor" id="nombreU" name="nombreU" value="<?php echo $campo[4]; ?>">
      </div>

      <div class="col-12">
        <label for="contra" class="form-label">Contraseña</label>
        <?php if ($idr == 0) { // SI ES REGISTRO NUEVO 
        ?>

          <input type="text" class="form-control" id="contra" name="contra" value="1234" readonly style="background-color: #e9ecef; color: #6c757d; font-weight: bold;">
          <div class="form-text text-success" style="font-size: 0.85rem;"><i class="bi bi-info-circle"></i> Contraseña por defecto asignada.</div>

        <?php } else { // SI ES EDICIÓN (Muestra la real en texto) 
        ?>

          <input type="text" class="form-control" id="contra" name="contra" value="<?php echo $campo[5]; ?>">

        <?php } ?>
      </div>

      <div class="col-12">
        <label for="confirmarcontra" class="form-label">Confirmar Contraseña</label>
        <?php if ($idr == 0) { // SI ES REGISTRO NUEVO 
        ?>

          <input type="text" class="form-control" id="confirmarcontra" name="confirmarcontra" value="1234" readonly style="background-color: #e9ecef; color: #6c757d; font-weight: bold;">

        <?php } else { // SI ES EDICIÓN (Muestra la real para que coincida validación) 
        ?>

          <input type="text" class="form-control" id="confirmarcontra" name="confirmarcontra" value="<?php echo $campo[5]; ?>">

        <?php } ?>
      </div>

      <div class="col-12">
        <label for="inputCity" class="form-label">Direccion</label>
        <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo $campo[6]; ?>">
      </div>

      <div class="col-12 text-center ">

        <?php if ($idr > 0) { ?>
          <button type="submit" onclick="ValidarClientes(4, 1, 'Formclientes', 'UpdateClient', <?php echo $idr; ?> , 2);" class="btn btn-pineda w-100">Actualizar</button>

        <?php } else { ?>
          <button type="submit" onclick="ValidarClientes(4, 1, 'Formclientes', 'Insert',0, 1);" class="btn btn-pineda w-100">Registrar</button>
        <?php } ?>

      </div>
    </form>

  </div>

<?php
}


/////////////////////////Formulario Vehiculos/////////////////////////////

function FormularioVehiculos()
{
  global $obj;
  $idopc = $_GET['idopc'];
  $idr = $_GET["idr"];

  $campo = array('', '', '', '', '', '', '');

  if ($idopc == 1) {
    $idr = 0;
  }



  if ($idopc == 'Asignar') {

    $sql = "SELECT * FROM cliente WHERE id_cliente=" . $idr;
    $resultado = $obj->mostrardatos($sql);

    foreach ($resultado as $columna) {
      $campo[0] = $columna['id_cliente'];
      $campo[1] = $columna['nombre'];
    }
  }

?>

  <div class="login-box-modal" style="background: transparent; box-shadow: none; padding: 0; margin: 0 auto; max-width: 450px;">
    <h3 class="text-center">Registro de Vehiculos</h3>
    <form class="row g-3" id="FormVehiculos" name="FormVehiculos">

      <div class="col-12">

        <input type="hidden" class="form-control" id="id_cliente" name="id_cliente" value="<?php echo $campo[0]; ?>">
      </div>

      <div class="col-6">
        <label for="inputEmail4" class="form-label">Cliente</label>
        <input type="text" class="form-control" id="nombre_C" name="nombre_C" value="<?php echo $campo[1]; ?>">
      </div>

      <div class="col-6">
        <label for="inputEmail4" class="form-label">Marca</label>
        <input type="text" class="form-control" id="marca" name="marca" value="<?php echo $campo[2]; ?>">
      </div>
      <div class="col-6">
        <label for="inputPassword4" class="form-label">Modelo</label>
        <input type="text" class="form-control" id="modelo" name="modelo" value="<?php echo $campo[3]; ?>">
      </div>
      <div class="col-6">
        <label for="inputAddress" class="form-label">Año</label>
        <input type="number" class="form-control" placeholder="1234 Main St" id="año" name="año" value="<?php echo $campo[4]; ?>">
      </div>

      <div class="col-12">
        <label for="inputAddress2" class="form-label">Placas</label>
        <input type="text" class="form-control" placeholder="Apartment, studio, or floor" id="placas" name="placas" value="<?php echo $campo[5]; ?>">
      </div>

      <div class="col-12">
        <label for="inputAddress2" class="form-label">Numero de Serie</label>
        <input type="text" class="form-control" placeholder="Apartment, studio, or floor" id="num_serie" name="num_serie" value="<?php echo $campo[6]; ?>">
      </div>


      <div class="col-12 text-center ">

        <button type="submit" onclick="ValidarAsignacionV('Vehiculos', 1, 'FormVehiculos', 'Insert',0, 4);" class="btn btn-pineda w-100">Registrar Vehiculo</button>


      </div>
    </form>

  </div>

<?php


}




/////////////////////////Formulario Tipo de Servicio/////////////////////////////

function FormularioTipoServicio()
{
  global $obj;
  $idopc = $_GET['idopc'];
  $idr = $_GET["idr"];

  $campo = array('');


  if ($idopc == 'Vacio') {
    $idr = 0;
  }

  if ($idopc  == 'editTipoS') {


    $sql = "SELECT * FROM tipo_servicio WHERE id_tipo_servicio =  $idr";
    $resultado = $obj->mostrardatos($sql);

    foreach ($resultado as $columna) {
      $campo[0] = $columna['descripcion'];
    }
  }

?>

  <div class="login-box-modal" style="background: transparent; box-shadow: none; padding: 0; margin: 0 auto; max-width: 450px;">

    <h3 class="text-center">Registro tipo de servicio</h3>
    <form class="row g-3" id="FormTipoServicios" name="FormTipoServicios">

      <div class="col-12">
        <label for="inputEmail4" class="form-label">Descipcion de Servicio</label>
        <input type="text" class="form-control" id="DescripcionS" name="DescripcionS" value="<?php echo $campo[0]; ?>">
      </div>


      <div class="col-12 text-center ">

        <?php if ($idr > 0) { ?>
          <button type="submit" onclick="ValidarVehiculos('Tservicio', 1, 'FormTipoServicios', 'Actualizar', <?php echo $idr; ?>, 6);" class="btn btn-pineda w-100">Actualizar</button>


        <?php } else { ?>
          <button type="submit" onclick="ValidarVehiculos('Tservicio', 1, 'FormTipoServicios', 'Insert',0, 5);" class="btn btn-pineda  w-100">Registrar</button>

        <?php } ?>



      </div>
    </form>

  </div>

<?php


}


/////////////////////////Formulario Servicio/////////////////////////////
function FormularioServicios()
{
  global $obj;
  $idopc = $_GET['idopc'];
  $idr = $_GET["idr"];

  $campo = array('', '', '', '', '', '', '', '', '', '', '', '', '');

  if ($idopc == 1) {
    $idr = 0;
  }



  if ($idopc == 'AsignarServicio') {
    $sql = "SELECT 
            v.id_vehiculo,
            v.id_cliente,
            c.nombre,
            c.apellidos,
            v.marca,
            v.modelo,
            v.año,
            v.placas,
            v.numero_serie,
            v.estado
          FROM vehiculo v
          INNER JOIN cliente c ON v.id_cliente = c.id_cliente
          WHERE v.id_vehiculo = " . $idr;

    $resultado = $obj->mostrardatos($sql);

    foreach ($resultado as $columna) {
      $campo[0] = $columna['id_vehiculo'];
      $campo[1] = $columna['id_cliente'];
      $campo[2] = $columna['nombre'] . ' ' . $columna['apellidos'];
      $campo[3] = $columna['marca'];
      $campo[4] = $columna['modelo'];
      $campo[5] = $columna['año'];
      $campo[6] = $columna['placas'];
      $campo[7] = $columna['estado'];
    }
  }





?>

  <div class="login-box-modal" style="background: transparent; box-shadow: none; padding: 0; margin: 0 auto; max-width: 450px;">

    <form class="row g-3" id="FormServicios" name="FormServicios">
      <h3 class="text-center">Servicios</h3>

      <div class="col-12">
        <input type="hidden" class="form-control" id="id_vehiculo" name="id_vehiculo" value="<?php echo $campo[0]; ?>">
      </div>

      <div class="col-12">
        <input type="hidden" class="form-control" id="id_cliente" name="id_cliente" value="<?php echo $campo[1]; ?>">
      </div>

      <div class="col-12">
        <label for="inputEmail4" class="form-label">Cliente</label>
        <input type="text" class="form-control" id="nombre_C" name="nombre_C" value="<?php echo $campo[2]; ?>" readonly>
      </div>

      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        -----------------------------------------------------------------
      </div>

      <h4>Datos del Vehiculo</h4>

      <div class="col-6">
        <label for="inputEmail4" class="form-label">Marca - Modelo</label>
        <input type="text" class="form-control" id="marca" name="marca" value="<?php echo $campo[3] . '-' . $campo[4]; ?>" readonly>
      </div>

      <div class="col-6">
        <label for="inputAddress" class="form-label">Año - Placas</label>
        <input type="text" class="form-control" placeholder="1234 Main St" id="año" name="año" value="<?php echo $campo[5] . '-' . $campo[6]; ?>" readonly>
      </div>

      <div class="col-6">
        <label for="inputEmail4" class="form-label">Estado</label>
        <input type="text" class="form-control" id="numSerie" name="numSerie" value="<?php echo $campo[7]; ?>" readonly>
      </div>

      <div class="col-6">
        <label for="inputPassword4" class="form-label">Kilometraje</label>
        <input type="text" class="form-control" id="kilometraje" name="kilometraje" value="<?php echo $campo[8]; ?>">
      </div>

      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        -----------------------------------------------------------------
      </div>

      <h4>Asignacion de Servicio</h4>

      <div class="col-12">
        <label for="inputAddress2" class="form-label">Fecha de servicio</label>
        <input type="date" class="form-control" id="FechaS" name="FechaS" value="<?php echo $campo[10]; ?>">
      </div>

      <div class="col-12">
        <select id="TipodeServicio" name="TipodeServicio" class="form-select" aria-label="Default select example">
          <option value="0" selected>Selecciona un tipo de Servicio</option>

          <?php
          global $obj;
          $sql = "SELECT * FROM tipo_servicio";
          $resultado = $obj->consultardatos($sql);
          while ($fila = mysqli_fetch_array($resultado)) { ?>
            <option value="<?php echo $fila['id_tipo_servicio'] ?>"><?php echo $fila['descripcion'] ?></option>
          <?php } ?>
        </select>

      </div>


      <div class="col-12">
        <label for="inputAddress" class="form-label">Descripcion del Trabajo</label>
        <input type="text" class="form-control" placeholder="Cambio de Bujias..." id="descripcion" name="descripcion" value="<?php echo $campo[9]; ?>">
      </div>

      <div class="col-6">
        <label for="inputAddress2" class="form-label">Fecha proximo servicio</label>
        <input type="date" class="form-control" id="FechaPxS" name="FechaPxS" value="<?php echo $campo[10]; ?>">
      </div>

      <div class="col-6">
        <label for="inputAddress2" class="form-label">Proximo Servicio K</label>
        <input type="text" class="form-control" placeholder="Kilometraje" id="KilometrajePxF" name="KilometrajePxF" value="<?php echo $campo[11]; ?>">
      </div>

      <div class="col-12">
        <label for="inputAddress2" class="form-label">Precio</label>
        <input type="text" class="form-control" placeholder="$1500" id="Precio" name="Precio" value="<?php echo $campo[12]; ?>">
      </div>


      <div class="col-12 text-center ">

        <button type="submit" onclick="ValidarServicio('Servicios', 1, 'FormServicios', 'Insert', 0,8);" class="btn btn-pineda w-100">Registrar Servicio</button>


      </div>


    </form>

  </div>

<?php


}


function FormularioFinalizarServicio()
{
  global $obj;
  $idopc = $_GET['idopc'];
  $idr = $_GET["idr"];

  $campo = array('', '', '', '', '', '', '', '', '', '', '', '', '');

  // Si la acción es Finalizar Servicio (o edición simple)
  if ($idopc == 'FinalizarServicio') {


    $sql = "SELECT 
                    S.id_servicio, S.descripcion_trabajo, S.estado_servicio, S.costo_servicio, S.kilometraje,
                    V.id_vehiculo, V.id_cliente, V.marca, V.modelo, V.año, V.placas, V.estado,
                    C.nombre, C.apellidos         
                FROM servicio S
                INNER JOIN vehiculo V ON S.id_vehiculo = V.id_vehiculo
                INNER JOIN cliente C ON V.id_cliente = C.id_cliente /* <-- CRUCIAL LEFT JOIN */
                WHERE S.id_servicio = " . $idr;

    $resultado = $obj->mostrardatos($sql);

    if ($resultado) {
      foreach ($resultado as $columna) {

        $campo[0] = $columna['id_servicio'];   // ID del Servicio
        $campo[1] = $columna['id_vehiculo'];   // ID del Vehículo
        $campo[2] = $columna['id_cliente'];    // ID del Cliente

        // DATOS DEL CLIENTE Y VEHÍCULO
        $campo[3] = $columna['nombre'] . ' ' . $columna['apellidos']; // Nombre Completo Cliente
        $campo[4] = $columna['marca'];
        $campo[5] = $columna['modelo'];
        $campo[6] = $columna['año'];
        $campo[7] = $columna['placas'];
        $campo[8] = $columna['estado']; // Estado actual del Vehículo

        // DATOS DEL SERVICIO
        $campo[9] = $columna['kilometraje'];
        $campo[10] = $columna['descripcion_trabajo'];
        $campo[11] = $columna['costo_servicio'];
        $campo[12] = $columna['estado_servicio'];
      }
    }
  }

?>

  <div class="login-box-modal" style="background: transparent; box-shadow: none; padding: 0; margin: 0 auto; max-width: 450px;">

    <h3 class="text-center">Finalizar Servicio</h3>

    <form class="row g-3" id="FormFinalizarServicio" name="FormFinalizarServicio">

      <input type="hidden" id="id_servicio" name="id_servicio" value="<?php echo $campo[0]; ?>">
      <input type="hidden" id="id_vehiculo" name="id_vehiculo" value="<?php echo $campo[1]; ?>">
      <input type="hidden" id="id_cliente" name="id_cliente" value="<?php echo $campo[2]; ?>">

      <div class="col-12">
        <label for="nombre_C" class="form-label">Cliente</label>
        <input type="text" class="form-control" id="nombre_C" name="nombre_C" value="<?php echo $campo[3]; ?>" readonly>
      </div>

      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        -----------------------------------------------------------------
      </div>

      <h4 class="mt-3">Detalles del Servicio</h4>

      <div class="col-6">
        <label for="kilometraje" class="form-label">Kilometraje</label>
        <input type="text" class="form-control" id="kilometraje" name="kilometraje" value="<?php echo $campo[9]; ?>" readonly>
      </div>

      <div class="col-6">
        <label for="costo" class="form-label">Costo Total</label>
        <input type="text" class="form-control" id="costo" name="costo" value="<?php echo $campo[11]; ?>" readonly>
      </div>

      <div class="col-12">
        <label for="descripcion" class="form-label">Descripción del Trabajo</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="2" readonly><?php echo $campo[10]; ?></textarea>
      </div>

      <div class="col-12">
        <b><label for="estado_pago" class="form-label">Estado del Servicio</label></b>
        <select class="form-select" id="EstadoServicio" name="EstadoServicio">
          <option value="" selected>Selecciona el estado del Vehiculo</option>
          <option value="En Servicio" <?php if ($campo[12] == "En Servicio") echo 'selected'; ?>>En Servicio</option>
          <option value="Finalizado" <?php if ($campo[12] == "Finalizado") echo 'selected'; ?>>Finalizado</option>


        </select>
      </div>



      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        -----------------------------------------------------------------
      </div>


      <h4 class="mt-3">Datos del Vehículo</h4>

      <div class="col-6">
        <label for="marca_modelo" class="form-label">Marca - Modelo</label>
        <input type="text" class="form-control" id="marca_modelo" name="marca_modelo" value="<?php echo $campo[4] . ' - ' . $campo[5]; ?>" readonly>
      </div>

      <div class="col-6">
        <label for="placas" class="form-label">Año - Placas</label>
        <input type="text" class="form-control" id="placas" name="placas" value="<?php echo $campo[6] . ' - ' . $campo[7]; ?>" readonly>
      </div>

      <div class="col-12">
        <label for="placas" class="form-label">Estado del Vehiculo</label>
        <input type="text" class="form-control" id="EstadoVehiculo" name="EstadoVehiculo" value="<?php echo $campo[8]; ?>" readonly>
      </div>



      <div class="col-12 text-center mt-4">

        <button type="submit" onclick="ValidarFinalizacion('Servicios', 1, 'FormFinalizarServicio', 'Update', <?php echo $idr; ?>,11);" class="btn btn-pineda w-100">Finalizar Servicio</button>

      </div>
    </form>
  </div>
<?php
}




/////////////////////////////Asignar Recordatorio////////////////////////////

function FormularioRecordatorio()
{

  $campo = array('', '', '', '', '', '', '', '', '', '', '', '', '', '', '','');

  global $obj;
  $idopc = $_GET['idopc'];
  $idr = $_GET["idr"];

  $sql = "SELECT 
                    S.id_servicio, S.descripcion_trabajo, S.estado_servicio, S.costo_servicio, S.kilometraje,S.proximo_servicio_fecha,
                    V.id_vehiculo, V.id_cliente, V.marca, V.modelo, V.año, V.placas, V.estado,
                    C.nombre, C.apellidos         
                FROM servicio S
                INNER JOIN vehiculo V ON S.id_vehiculo = V.id_vehiculo
                INNER JOIN cliente C ON V.id_cliente = C.id_cliente /* <-- CRUCIAL LEFT JOIN */
                WHERE S.id_servicio = " . $idr;

  $resultado = $obj->mostrardatos($sql);

  if ($resultado) {
    foreach ($resultado as $columna) {

      $campo[0] = $columna['id_servicio'];   // ID del Servicio
      $campo[1] = $columna['id_vehiculo'];   // ID del Vehículo
      $campo[2] = $columna['id_cliente'];    // ID del Cliente

      // DATOS DEL CLIENTE Y VEHÍCULO
      $campo[3] = $columna['nombre'] . ' ' . $columna['apellidos']; // Nombre Completo Cliente
      $campo[4] = $columna['marca'];
      $campo[5] = $columna['modelo'];
      $campo[6] = $columna['año'];
      $campo[7] = $columna['placas'];
      $campo[8] = $columna['estado']; // Estado actual del Vehículo

      // DATOS DEL SERVICIO
      $campo[9] = $columna['kilometraje'];
      $campo[10] = $columna['descripcion_trabajo'];
      $campo[11] = $columna['costo_servicio'];
      $campo[12] = $columna['estado_servicio'];
      $campo[13] = $columna['proximo_servicio_fecha'];
      
      
    }
  }


?>

  <div class="login-box-modal" style="background: transparent; box-shadow: none; padding: 0; margin: 0 auto; max-width: 450px;">

    <h3 class="text-center">Recordatorio</h3>

    <form class="row g-3" id="FormRecordatorio" name="FormRecordatorio">

      <input type="hidden" id="id_servicio" name="id_servicio" value="<?php echo $campo[0]; ?>">
      <input type="hidden" id="id_vehiculo" name="id_vehiculo" value="<?php echo $campo[1]; ?>">
      <input type="hidden" id="id_cliente" name="id_cliente" value="<?php echo $campo[2]; ?>">

      <div class="col-12">
        <label for="nombre_C" class="form-label">Cliente</label>
        <input type="text" class="form-control" id="nombre_C" name="nombre_C" value="<?php echo $campo[3]; ?>" readonly>
      </div>

      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        -----------------------------------------------------------------
      </div>

      <h4 class="mt-3">Detalles del Servicio</h4>

      <div class="col-6">
        <label for="kilometraje" class="form-label">Kilometraje</label>
        <input type="text" class="form-control" id="kilometraje" name="kilometraje" value="<?php echo $campo[9]; ?>" readonly>
      </div>

      <div class="col-6">
        <label for="costo" class="form-label">Costo Total</label>
        <input type="text" class="form-control" id="costo" name="costo" value="<?php echo $campo[11]; ?>" readonly>
      </div>

      <div class="col-12">
        <label for="descripcion" class="form-label">Descripción del Trabajo</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="2" readonly><?php echo $campo[10]; ?></textarea>
      </div>


      <div class="col-12">
        <label for="costo" class="form-label">Estado del Servicio</label>
        <input type="text" class="form-control" id="EstadoServicio" name="EstadoServicio" value="<?php echo $campo[12]; ?>" readonly>
      </div>



      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        -----------------------------------------------------------------
      </div>


      <h4 class="mt-3">Datos del Vehículo</h4>

      <div class="col-6">
        <label for="marca_modelo" class="form-label">Marca - Modelo</label>
        <input type="text" class="form-control" id="marca_modelo" name="marca_modelo" value="<?php echo $campo[4] . ' - ' . $campo[5]; ?>" readonly>
      </div>

      <div class="col-6">
        <label for="placas" class="form-label">Año - Placas</label>
        <input type="text" class="form-control" id="placas" name="placas" value="<?php echo $campo[6] . ' - ' . $campo[7]; ?>" readonly>
      </div>

      <div class="col-12">
        <label for="placas" class="form-label">Estado del Vehiculo</label>
        <input type="text" class="form-control" id="EstadoVehiculo" name="EstadoVehiculo" value="<?php echo $campo[8]; ?>" readonly>
      </div>


      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        -----------------------------------------------------------------
      </div>


      <h4 class="mt-3">Asignar Recordatorio</h4>

      <div class="col-6">
        <label for="marca_modelo" class="form-label">Fecha Recordatorio</label>
        <input type="date" class="form-control" id="FechaRecord" name="FechaRecord" value="<?php echo $campo[13] ?>">
      </div>

      <div class="col-6">
        <label for="marca_modelo" class="form-label">Fecha Vencimiento</label>
        <input type="date" class="form-control" id="FechaVencimi" name="FechaVencimi" value="<?php echo $campo[15] ?>">
      </div>

      <div class="col-12">
        <label for="placas" class="form-label">Tipo</label>
        <textarea type="text" class="form-control" id="Tipo" name="Tipo"><?php echo $campo[14]; ?></textarea>
      </div>

      <div class="col-12">
        <b><label for="Prioridad" class="form-label">Prioridad</label></b>
        <select class="form-select" id="Prioridad" name="Prioridad">
          <option value="" selected>Selecciona la prioridad</option>
          <option value="Baja">Baja</option>
          <option value="Mediante">Mediante</option>
          <option value="Alta">Alta</option>
        </select>
      </div>

      <div class="col-12 text-center mt-4">

        <button type="submit" onclick="ValidaRecordatorio('Record', 1, 'FormRecordatorio', 'Insert', <?php echo $idr; ?>,13);" class="btn btn-pineda w-100">Asignar Recordatorio</button>

      </div>
    </form>
  </div>
<?php
}






////////////////////////////////Asiganr fotografia///////////////////////////



function FormularioFotografia()
{
  global $obj;
  $idopc = $_GET['idopc'];
  $idr = $_GET["idr"];

  $campo = array('', '', '', '', '', '', '', '', '', '', '', '', '');

  // Si la acción es Finalizar Servicio (o edición simple)
  if ($idopc == 'AgregarFotografia') {


    $sql = "SELECT 
                    S.id_servicio, S.descripcion_trabajo, S.estado_servicio, S.costo_servicio, S.kilometraje,
                    V.id_vehiculo, V.id_cliente, V.marca, V.modelo, V.año, V.placas, V.estado,
                    C.nombre, C.apellidos         
                FROM servicio S
                INNER JOIN vehiculo V ON S.id_vehiculo = V.id_vehiculo
                INNER JOIN cliente C ON V.id_cliente = C.id_cliente /* <-- CRUCIAL LEFT JOIN */
                WHERE S.id_servicio = " . $idr;

    $resultado = $obj->mostrardatos($sql);

    if ($resultado) {
      foreach ($resultado as $columna) {

        $campo[0] = $columna['id_servicio'];   // ID del Servicio
        $campo[1] = $columna['id_vehiculo'];   // ID del Vehículo
        $campo[2] = $columna['id_cliente'];    // ID del Cliente

        // DATOS DEL CLIENTE Y VEHÍCULO
        $campo[3] = $columna['nombre'] . ' ' . $columna['apellidos']; // Nombre Completo Cliente
        $campo[4] = $columna['marca'];
        $campo[5] = $columna['modelo'];
        $campo[6] = $columna['año'];
        $campo[7] = $columna['placas'];
        $campo[8] = $columna['estado']; // Estado actual del Vehículo

        // DATOS DEL SERVICIO
        $campo[9] = $columna['kilometraje'];
        $campo[10] = $columna['descripcion_trabajo'];
        $campo[11] = $columna['costo_servicio'];
        $campo[12] = $columna['estado_servicio'];
      }
    }
  }

?>

  <div class="login-box-modal" style="background: transparent; box-shadow: none; padding: 0; margin: 0 auto; max-width: 450px;">

    <h3 class="text-center">Fotografia</h3>

    <form class="row g-3" id="Formfotografia" name="Formfotografia">

      <input type="hidden" id="id_servicio" name="id_servicio" value="<?php echo $campo[0]; ?>">
      <input type="hidden" id="id_vehiculo" name="id_vehiculo" value="<?php echo $campo[1]; ?>">
      <input type="hidden" id="id_cliente" name="id_cliente" value="<?php echo $campo[2]; ?>">

      <div class="col-12">
        <label for="nombre_C" class="form-label">Cliente</label>
        <input type="text" class="form-control" id="nombre_C" name="nombre_C" value="<?php echo $campo[3]; ?>" readonly>
      </div>

      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        -----------------------------------------------------------------
      </div>

      <h4 class="mt-3">Detalles del Servicio</h4>

      <div class="col-6">
        <label for="kilometraje" class="form-label">Kilometraje</label>
        <input type="text" class="form-control" id="kilometraje" name="kilometraje" value="<?php echo $campo[9]; ?>" readonly>
      </div>

      <div class="col-6">
        <label for="costo" class="form-label">Costo Total</label>
        <input type="text" class="form-control" id="costo" name="costo" value="<?php echo $campo[11]; ?>" readonly>
      </div>

      <div class="col-12">
        <label for="descripcion" class="form-label">Descripción del Trabajo</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="2" readonly><?php echo $campo[10]; ?></textarea>
      </div>

      <div class="col-12">
        <b><label for="estado_pago" class="form-label">Estado del Servicio</label></b>
        <select class="form-select" id="EstadoServicio" name="EstadoServicio">
          <option value="" selected>Selecciona el estado del Vehiculo</option>
          <option value="En Servicio" <?php if ($campo[12] == "En Servicio") echo 'selected'; ?>>En Servicio</option>
          <option value="Finalizado" <?php if ($campo[12] == "Finalizado") echo 'selected'; ?>>Finalizado</option>


        </select>
      </div>



      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        -----------------------------------------------------------------
      </div>


      <h4 class="mt-3">Datos del Vehículo</h4>

      <div class="col-6">
        <label for="marca_modelo" class="form-label">Marca - Modelo</label>
        <input type="text" class="form-control" id="marca_modelo" name="marca_modelo" value="<?php echo $campo[4] . ' - ' . $campo[5]; ?>" readonly>
      </div>

      <div class="col-6">
        <label for="placas" class="form-label">Año - Placas</label>
        <input type="text" class="form-control" id="placas" name="placas" value="<?php echo $campo[6] . ' - ' . $campo[7]; ?>" readonly>
      </div>

      <div class="col-12">
        <label for="placas" class="form-label">Estado del Vehiculo</label>
        <input type="text" class="form-control" id="EstadoVehiculo" name="EstadoVehiculo" value="<?php echo $campo[8]; ?>" readonly>
      </div>


      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        -----------------------------------------------------------------
      </div>

      <h4 class="mt-3">Añadir Fotografía</h4>

      <div class="col-12">
        <label for="descripcion_foto" class="form-label">Descripción de Pieza dañada</label>
        <textarea class="form-control" id="descripcion_foto_break" name="descripcion_foto_break" rows="2" placeholder="Ej: Falla en el motor antes de la reparación"></textarea>
      </div>

      <div class="col-12 mt-3">
        <label for="imagen_archivo" class="form-label">Subir Imágenes (Piezas dañadas, Puedes seleccionar varias)</label>

        <input type="file" class="form-control" id="imagen_archivo_break" name="imagen_archivo_break[]" accept="image/*" multiple required>

        <div class="form-text">Mantén presionada la tecla Ctrl para seleccionar varias fotos.</div>
      </div>


      <div class="col-12">
        <label for="descripcion_foto" class="form-label">Descripción de Pieza nueva (Opcional)</label>
        <textarea class="form-control" id="descripcion_foto_new" name="descripcion_foto_new" rows="2" placeholder="Ej: Falla en el motor antes de la reparación"></textarea>
      </div>

      <div class="col-12 mt-3">
        <label for="imagen_archivo" class="form-label">Subir Imágenes (Piezas nuevas,Puedes seleccionar varias)</label>

        <input type="file" class="form-control" id="imagen_archivo_new" name="imagen_archivo_new[]" accept="image/*" multiple required>

        <div class="form-text">Mantén presionada la tecla Ctrl para seleccionar varias fotos.</div>
      </div>



      <div class="col-12 text-center mt-4">

        <button type="submit" onclick="ValidarFotografia('Fotografia', 1, 'Formfotografia', 'Insert', <?php echo $idr; ?>,12);" class="btn btn-pineda w-100">Finalizar Servicio</button>

      </div>
    </form>
  </div>
<?php
}






function FormularioPagos()
{
  global $obj;
  $idopc = $_GET['idopc'];
  $idr = $_GET["idr"];


  $campo = array('', '', '', '', '', '', '', '', '', '', '', '');

  if ($idopc == 1) {
    $idr = 0;
  }


  if ($idopc == 'RealizarPago') {

    $sql = "SELECT 
                S.id_servicio,
                S.descripcion_trabajo,
                S.costo_servicio,                      
                C.nombre AS nombre_cliente,
                C.apellidos AS apellidos_cliente,
                V.marca,
                V.modelo,
                V.año,
                V.placas,
                TS.descripcion AS tipo_servicio_descripcion
            FROM servicio S
            INNER JOIN vehiculo V ON S.id_vehiculo = V.id_vehiculo
            INNER JOIN cliente C ON V.id_cliente = C.id_cliente
            INNER JOIN tipo_servicio TS ON S.id_tipo_servicio = TS.id_tipo_servicio
            WHERE S.id_servicio = " . $idr;

    $resultado = $obj->mostrardatos($sql);


    foreach ($resultado as $columna) {


      $campo[0] = $columna['id_servicio'];
      $campo[1] = $columna['nombre_cliente'] . ' ' . $columna['apellidos_cliente'];
      $campo[2] = $columna['marca'];
      $campo[3] = $columna['modelo'];
      $campo[4] = $columna['año'];
      $campo[5] = $columna['placas'];
      $campo[6] = $columna['tipo_servicio_descripcion'];
      $campo[7] = $columna['descripcion_trabajo'];
      $campo[8] = $columna['costo_servicio'];
    }
  }

  if ($idopc == 'VerPago') { // Usamos 'VerPago' o similar para diferenciar

    // Consulta para obtener detalles de un pago específico ($idr es id_pago)
    $sql = "SELECT 
                P.id_pago,
                P.monto,
                P.monto_faltante,
                P.fecha_pago,
                P.estado_pago,
                S.costo_servicio,
                S.descripcion_trabajo,
                C.nombre AS nombre_cliente,
                C.apellidos AS apellidos_cliente,
                V.marca,
                V.modelo,
                V.placas
            FROM pago P
            INNER JOIN servicio S ON P.id_servicio = S.id_servicio
            INNER JOIN vehiculo V ON S.id_vehiculo = V.id_vehiculo
            INNER JOIN cliente C ON V.id_cliente = C.id_cliente
            WHERE P.id_pago = " . $idr;

    $resultado = $obj->mostrardatos($sql);


    foreach ($resultado as $columna) {
      $campo[0] = $columna['id_pago'];
      $campo[1] = $columna['nombre_cliente'] . ' ' . $columna['apellidos_cliente'];
      $campo[2] = $columna['descripcion_trabajo'];
      $campo[3] = $columna['monto'];
      $campo[4] = $columna['monto_faltante'];
      $campo[5] = $columna['fecha_pago'];
      $campo[6] = $columna['estado_pago'];
      $campo[7] = $columna['marca'] . ' ' . $columna['modelo'] . ' - Placas: ' . $columna['placas'];
      $campo[8] = $columna['costo_servicio'];
    }
  }



?>


  <div class="login-box-modal" style="background: transparent; box-shadow: none; padding: 0; margin: 0 auto; max-width: 450px;">
    <h3 class="text-center">
      Pagos
    </h3>
    <br>
    <form class="row g-3" id="FormPagos" name="FormPagos">

      <input type="hidden" class="form-control" id="id_servicio" name="id_servicio" value="<?php echo $campo[0]; ?>">

      <label for="NombreCliente" class="form-label">Nombre Cliente</label>

      <div class="col-12">
        <input type="text" class="form-control" value="<?php echo $campo[1]; ?>" readonly>
      </div>

      <div style="color:#DC7317; font-weight: bold;" class="col-12">
        --------------------------------------------------------------------
      </div>

      <?php if ($idopc == 'RealizarPago'): ?>

        <b>
          <h4>Información del vehiculo en servicio</h4>
        </b>

        <div class="col-6">
          <b><label for="marca" class="form-label">Marca / Modelo</label></b>
          <input type="text" class="form-control" value="<?php echo $campo[2] . ' / ' . $campo[3]; ?>" readonly>
        </div>

        <div class="col-6">
          <b><label for="marca" class="form-label">Año / Placas</label></b>
          <input type="text" class="form-control" value="<?php echo $campo[4] . ' / ' . $campo[5]; ?>" readonly>
        </div>

        <div class="col-12">
          <b><label for="costo_servicio" class="form-label">Costo Total</label></b>
          <input type="text" class="form-control" value="<?php echo $campo[8]; ?>" readonly>
        </div>
        <div class="col-12">
          <b><label for="descripcion" class="form-label">Descripción del Trabajo</label></b>
          <input type="text" class="form-control" value="<?php echo $campo[7]; ?>" readonly>
        </div>

        <div style="color:#DC7317; font-weight: bold;" class="col-12">
          -----------------------------------------------------------------
        </div>

        <b>
          <h4>Asignar Pago</h4>
        </b>

        <div class="col-12" id="contenedor_monto_a_pagar">
          <b><label for="monto_pago" class="form-label">Monto a Pagar</label></b>
          <input type="text" class="form-control" id="monto" name="monto" value="<?php echo $campo[9]; ?>">
        </div>

        <div class="col-12" id="contenedor_monto_faltante" style="display: none;">
          <b><label for="monto_faltante" class="form-label">Monto Faltante</label></b>
          <input type="text" class="form-control" id="monto_faltante" name="monto_faltante" value="<?php echo $campo[10]; ?>">
        </div>

        <div class="col-12">
          <b><label for="fecha_pago" class="form-label">Fecha de Pago</label></b>
          <input type="date" class="form-control" id="fecha_pago" name="fecha_pago" value="<?php echo $campo[11]; ?>">
        </div>

        <div class="col-12">
          <b><label for="estado_pago" class="form-label">Estado del Pago</label></b>
          <select class="form-select" id="estado_pago" name="estado_pago" onchange="mostrarMontoFaltante()">
            <option value="" selected>Selecciona el estado del Pago</option>
            <option value="Completo">Completo</option>
            <option value="Pendiente">Pendiente</option>
            <option value="Faltante">Faltante</option>
          </select>
        </div>

        <div class="col-12 text-center ">

          <button type="submit" onclick="ValidarPagos('Pagos', 1, 'FormPagos', 'Insert', <?php echo $idr; ?> , 9);" class="btn btn-pineda w-100">Registrar Pago</button>

        </div>



      <?php elseif ($idopc == 'VerPago'): ?>


        <b>
          <h4>Detalles del Pago Realizado</h4>
        </b>

        <div class="col-12" id="contenedor_monto_a_pagar">
          <b><label for="monto_pagado_ver" class="form-label">Monton a pagar</label></b>
          <input type="text" id="monto" name="monto" class="form-control" value="<?php echo $campo[8]; ?>" readonly>
        </div>

        <div class="col-6" id="contenedor_monto_a_pagar">
          <b><label for="monto_pagado_ver" class="form-label">Monto Pagado</label></b>
          <input type="text" id="monto" name="monto" class="form-control" value="<?php echo $campo[3]; ?>">
        </div>

        <div class="col-6">
          <b><label for="monto_faltante_ver" class="form-label">Monto Faltante</label></b>
          <input type="text" id="monto_faltante" name="monto_faltante" class="form-control" value="<?php echo $campo[4]; ?>">
        </div>

        <div class="col-12">
          <b><label for="fecha_pago_ver" class="form-label">Fecha de Pago</label></b>
          <input type="text" id="fecha_pago" name="fecha_pago" class="form-control" value="<?php echo $campo[5]; ?>" readonly>
        </div>


        <div class="col-12">
          <b><label for="estado_pago" class="form-label">Estado del Pago</label></b>
          <select class="form-select" id="estado_pago" name="estado_pago">
            <option value="" selected>Selecciona el estado del Vehiculo</option>
            <option value="Completo" <?php if ($campo[6] == "Completo") echo 'selected'; ?>>Completo</option>
            <option value="Pendiente" <?php if ($campo[6] == "Pendiente") echo 'selected'; ?>>Pendiente</option>
            <option value="Faltante" <?php if ($campo[6] == "Faltante") echo 'selected'; ?>>Faltante</option>

          </select>
        </div>


        <div class="col-12 text-center ">

          <button type="submit" onclick="ValidarPagos('Pagos', 1, 'FormPagos', 'Update', <?php echo $idr; ?> , 10);" class="btn btn-pineda w-100">Actualizar Pago</button>

        </div>

      <?php endif; ?>

    </form>
  </div>
<?php
}



//////////////////////////////Estructura Grafica///////////////////////////////////


function Grafica()
{
?>
  <canvas id="myChart"></canvas>

<?php

}





/////////////////////////Tablas para Mostrar los datos/////////////////////////////


function mostrarclientes()
{
?>
  <h1 class="text-center">Clientes</h1>
  <div class="table-responsive">
    <table id="TBClientes" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
      <thead>
        <tr>
          <th>Identificador cliente</th>
          <th>Nombre</th>
          <th>Apellidos</th>
          <th>Telefono</th>
          <th>Email</th>
          <th>Nombre de usuario</th>
          <th>Contraseña</th>
          <th>Direccion</th>
          <th style="width: 100px;">Acciones</th>
          <!-- <th>Editar</th> Editar 
          <th>Eliminar</th> Eliminar
          <th>Historial</th> -->


        </tr>
      </thead>
      <tbody></tbody>
    </table>
  <?php
}


function mostrarclientesAsignacion()
{
  ?>
    <h1 class="text-center">Clientes</h1>
    <div class="table-responsive">
      <table id="TBClientesAsignacion" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
        <thead>
          <tr>
            <th>Identificador cliente</th>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Telefono</th>
            <th>Email</th>
            <th>Nombre de usuario</th>
            <th>Contraseña</th>
            <th>Direccion</th>
            <th>Asigar Vehiculos</th> <!-- Editar -->
            <th>Eliminar</th> <!-- Eliminar -->

          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  <?php
}

function mostrarVehiculoos()
{
  ?>
    <h1 class="text-center">Informacion de vehiculos por propietario</h1>
    <div class="table-responsive">
      <table id="TBVehiculos" class="table table-striped">
        <thead>
          <tr>
            <th>Identificador de Vehiculo</th>
            <th>Nombre Cliente</th>
            <th>Apellido Cliente</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Año</th>
            <th>Placas</th>
            <th>Numero_serie</th>
            <th>Estado</th>
            <th>Asignar Servicio</th> <!-- Eliminar -->
            <th>Eliminar</th>

          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  <?php
}

function mostrarvehiculos()
{
  ?>
    <h1 class="text-center">Vehículos</h1>
    <div class="table-responsive">
      <table id="Asignacion de Vehiculos" class="table table-striped">
        <thead>
          <tr>
            <th>id_vehiculo</th>
            <th>id_cliente</th>
            <th>marca</th>
            <th>modelo</th>
            <th>año</th>
            <th>placas</th>
            <th>numero_serie</th>
            <th>estado</th>
            <th></th> <!-- Editar -->
            <th></th> <!-- Eliminar -->
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  <?php
}

function mostrartiposervicio()
{
  ?>
    <h1 class="text-center">Vehículos</h1>

    <div class="table-responsive">
      <table id="TSVehiculos" class="table table-striped">
        <thead>
          <tr>
            <th>id_tipo_servicio</th>
            <th>descripcion</th>
            <th>Editar</th> <!-- Editar -->
            <th>Eliminar</th> <!-- Eliminar -->
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  <?php
}


function mostrarServicios()
{
  ?>
    <h1 class="text-center">Historial de Servicios Detallado</h1>

    <div class="table-responsive">
      <table id="TablaServicios" class="table table-striped table-hover">
        <thead>
          <tr>
           <!-- <th>Identificador Servicio</th> --> 
           <!--  <th>Identificador Vehiculo</th> --> 
            <th>Tipo de Servicio</th>
            <th>Nombre Cliente</th>
            <th>Apellido Cliente</th>
            <th>Vehículo (Marca/Mod)</th>
            <th>Placas</th>
            <th>Estado Vehiculo</th>
            <th>Estado Pago</th>
            <th>Estado Servicio</th>
            <th>Fecha Servicio</th>
            <th>Costo</th>
            <th style="width: 100px;">Acciones</th>
            <!--<th>Recordatorio</th>
            <th>Fotografia</th>
            <th>Finalizar</th>
            <th>Eliminar</th>
            <th>Pagar Servicio</th>
            <th>Reporte de Servicio</th>--> 
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  <?php
}

function mostrarPagos()
{
  ?>
    <h1 class="text-center">Historial Completo de Pagos</h1>

    <div class="table-responsive">
      <table id="TablaPagos" class="table table-striped table-hover">
        <thead>
          <tr>
            <th>ID Pago</th>
            <th>Cliente</th>
            <th>Apellido</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Placas</th>
            <th>Fecha Servicio</th>
            <th>Costo Total</th>
            <th>Monto Pagado</th>
            <th>Monto Faltante</th>
            <th>Estado Pago</th>
            <th>Ver Pago</th>
            <th>Eliminar</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  <?php
}


function mostrarTablaRecordatorios()
{
  ?>
    <h1 class="text-center">Gestión de Recordatorios Próximos</h1>

    <div class="table-responsive">
      <table id="TablaRecordatorios" class="table table-striped table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>fecha_recordatorio</th>
            <th>Tipo</th>
            <th>Prioridad</th>
            <th>fecha_vencimiento</th>
            <th>estatus</th>
            <th>email</th>
            <th>nombre_cliente</th>
            <th>descripcion_trabajo</th>
            <th>marca</th>
            <th>modelo</th>
            <th>placas</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>

    <div class="col-12  mt-4">

        <button type="button" onclick="EnviarRecordatorios();" class="btn btn-pineda w-30">Enviar Recordatorios</button>

      </div>
  <?php
}



function mostrarTablaHistorialRecordatorios()
{
  ?>
    <h1 class="text-center">Historial de Recordatorios</h1>

    <div class="table-responsive">
      <table id="TablaHistorialRecordatorios" class="table table-striped table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>fecha_recordatorio</th>
            <th>Tipo</th>
            <th>Prioridad</th>
            <th>fecha_vencimiento</th>
            <th>estatus</th>
            <th>email</th>
            <th>nombre_cliente</th>
            <th>descripcion_trabajo</th>
            <th>marca</th>
            <th>modelo</th>
            <th>placas</th>
            <th>Editar Fecha</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>

  <?php
}
function mostrarHistorialCompletoCliente($idCliente)
{
    global $obj;

    // 1. DATOS DEL CLIENTE
    $sqlC = "SELECT * FROM cliente WHERE id_cliente = $idCliente";
    $resC = $obj->mostrardatos($sqlC);
    $c = $resC[0];

    // 2. ESTADÍSTICAS (Solo conteo de servicios)
    $sqlStats = "SELECT COUNT(*) as total_servicios FROM servicio s 
                 INNER JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo 
                 WHERE v.id_cliente = $idCliente";
    $stats = $obj->mostrardatos($sqlStats);
    $totalServicios = $stats[0]['total_servicios'] ?? 0;

    // 3. LISTA DE VEHÍCULOS
    $sqlV = "SELECT * FROM vehiculo WHERE id_cliente = $idCliente";
    $vehiculos = $obj->mostrardatos($sqlV);

    // 4. HISTORIAL DE SERVICIOS
    $sqlS = "SELECT 
                s.id_servicio,
                s.fecha_servicio,
                s.costo_servicio,
                s.kilometraje,
                s.descripcion_trabajo,
                s.estado_servicio,
                ts.descripcion as tipo_servicio,
                v.marca, v.modelo, v.placas
            FROM servicio s
            JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
            JOIN tipo_servicio ts ON s.id_tipo_servicio = ts.id_tipo_servicio
            WHERE v.id_cliente = $idCliente
            ORDER BY s.fecha_servicio DESC";
    $servicios = $obj->mostrardatos($sqlS);
    ?>

    <div class="mb-3">
        <button onclick="buscar(7,1)" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-2"></i>Regresar a Lista de Clientes
        </button>
    </div>

    <div class="row g-4">
        
        <div class="col-12 col-lg-3">
            
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center py-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle text-secondary mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-person-vcard fs-1" style="color: #5E3D36;"></i>
                    </div>
                    <h5 class="mb-1 fw-bold text-dark"><?php echo $c['nombre'] . ' ' . $c['apellidos']; ?></h5>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary border">Cliente #<?php echo $c['id_cliente']; ?></span>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-2">
                    <small class="fw-bold text-muted text-uppercase">Vehículos (<?php echo count($vehiculos); ?>)</small>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($vehiculos as $v): ?>
                        <div class="list-group-item px-3 py-2">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-car-front-fill fs-5 me-2" style="color: #DC7317;"></i>
                                <div style="line-height: 1.2;">
                                    <small class="d-block fw-bold text-dark"><?php echo $v['marca'] . ' ' . $v['modelo']; ?></small>
                                    <small class="text-muted" style="font-size: 0.75rem;"><?php echo $v['placas']; ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

        <div class="col-12 col-lg-9">
            
            <div class="mb-4">
                <div class="card border-0 shadow-sm p-3" style="background-color: #5E3D36; color: white;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-0 fw-bold"><?php echo $totalServicios; ?></h2>
                            <small class="text-white-50">Servicios Realizados</small>
                        </div>
                        <i class="bi bi-wrench-adjustable fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-dark">Historial de Servicios</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Fecha</th>
                                    <th>Vehículo</th>
                                    <th>Servicio</th>
                                    <th>Costo</th>
                                    <th>Estado</th>
                                    <th class="text-end pe-4">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($servicios)): ?>
                                    <?php foreach ($servicios as $s): ?>
                                        <tr>
                                            <td class="ps-4 text-muted small fw-bold">
                                                <?php echo date("d/m/Y", strtotime($s['fecha_servicio'])); ?>
                                            </td>
                                            <td>
                                                <span class="d-block fw-bold text-dark"><?php echo $s['marca'] . ' ' . $s['modelo']; ?></span>
                                                <small class="text-muted"><?php echo $s['placas']; ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border mb-1"><?php echo $s['tipo_servicio']; ?></span>
                                                <small class="d-block text-muted text-truncate" style="max-width: 250px;"> <?php echo $s['descripcion_trabajo']; ?>
                                                </small>
                                            </td>
                                            <td class="fw-bold text-dark">
                                                $<?php echo number_format($s['costo_servicio']); ?>
                                            </td>
                                            <td>
                                                <?php 
                                                $claseEstado = ($s['estado_servicio'] == 'Finalizado') ? 'text-success' : 'text-warning';
                                                ?>
                                                <span class="fw-bold small <?php echo $claseEstado; ?>">
                                                    <?php echo $s['estado_servicio']; ?>
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="php/generar_reporte.php?idr=<?php echo $s['id_servicio']; ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Ver Reporte">
                                                    <i class="bi bi-file-earmark-pdf"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            Sin historial de servicios registrado.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php
}

/////////////////////////USUARIOS/////////////////////////////

function mostrarveiculosuser()
{
  session_start();
  if (!isset($_SESSION['id_cliente'])) {
    echo '<p class="text-danger">Debes iniciar sesión para ver tus servicios.</p>';
    return;
  }

  $bd = new OperacionesBd();
  $idCliente = $_SESSION['id_cliente'];

  $sql = "SELECT 
            s.id_servicio,
            s.fecha_servicio,
            s.kilometraje,
            s.descripcion_trabajo,
            s.proximo_servicio_fecha,
            s.proximo_servicio_km,
            s.costo_servicio,
            ts.descripcion AS tipo_servicio,
            v.marca,
            v.modelo,
            v.año,
            v.placas
        FROM servicio s
        JOIN tipo_servicio ts ON s.id_tipo_servicio = ts.id_tipo_servicio
        JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
        WHERE v.id_cliente = $idCliente
        AND s.estado_servicio = 'En servicio'  /* <--- AQUÍ EL CAMBIO */
        ORDER BY s.fecha_servicio DESC";

  $servicios = $bd->mostrardatos($sql);

  echo '<div class="row g-3 g-lg-4">';

  foreach ($servicios as $s) {
    echo '
        <div class="col-12 col-lg-8 order-lg-1">
            <div class="card p-3 mb-4 card-shadow">
                <div class="accordion" id="serviceAccordion' . $s['id_servicio'] . '">
                    <div class="accordion-item border-0 bg-transparent">
                        <h2 class="accordion-header" id="heading' . $s['id_servicio'] . '">
                            <button class="accordion-button p-0 bg-transparent text-dark shadow-none d-flex align-items-center"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse' . $s['id_servicio'] . '"
                                aria-expanded="false"
                                aria-controls="collapse' . $s['id_servicio'] . '">
                                <div class="d-flex align-items-center flex-grow-1 me-3">
                                    <div>
                                        <h6 class="mb-0 fw-bold">' . $s['tipo_servicio'] . ' <span class="badge rounded-pill bg-secondary-subtle text-dark ms-1">Registrado</span></h6>
                                        <p class="mt-1 small text-muted">Fecha: ' . $s['fecha_servicio'] . ' | Vehículo: ' . $s['marca'] . ' ' . $s['modelo'] . ' | Matrícula: ' . $s['placas'] . '</p>
                                    </div>
                                </div>
                            </button>
                        </h2>

                        <div id="collapse' . $s['id_servicio'] . '" class="accordion-collapse collapse" aria-labelledby="heading' . $s['id_servicio'] . '" data-bs-parent="#serviceAccordion' . $s['id_servicio'] . '">
                            <div class="accordion-body pt-3 pb-0 ps-5 ms-3 border-top mt-3">
                                <h6 class="fw-bold mb-2">Detalles del Servicio</h6>
                                <ul class="list-unstyled small text-muted">
                                    <li><strong>Trabajo Realizado:</strong> ' . $s['descripcion_trabajo'] . '</li>
                                    <li><strong>Kilometraje:</strong> ' . $s['kilometraje'] . '</li>
                                    <li><strong>Próximo Servicio:</strong> ' . $s['proximo_servicio_fecha'] . ' / ' . $s['proximo_servicio_km'] . ' km</li>
                                    <li><strong>Costo:</strong> $' . $s['costo_servicio'] . '</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        ';
  }

  echo '
        <div class="col-12 col-lg-4 order-lg-2">
            <h5 class="text-muted fw-normal mb-3">Recordatorios Próximos</h5>

            <div class="card p-3 mb-3 card-shadow">
                <h6 class="text-pineda-brown fw-bold mb-1">Próximo Mantenimiento</h6>
                <p class="mb-0">Tu próximo servicio está programado según la fecha registrada.</p>
                <small class="text-success fw-bold">¡Todo bajo control!</small>
            </div>

            <div class="card p-3 mb-4 card-shadow card-warning-border">
                <h6 class="text-pineda-brown fw-bold mb-1">Vencimiento de ITV</h6>
                <p class="mb-0">Consulta el recordatorio vinculado al último servicio.</p>
                <small class="text-warning fw-bold">¡No olvides agendar tu cita!</small>
            </div>

            <button class="btn btn-block w-100 py-2 bg-light-gray text-secondary fw-bold card-shadow">Registrar nuevo servicio</button>
        </div>
    </div>';
}


function misveiculos()
{
  session_start();
  if (!isset($_SESSION['id_cliente'])) {
    echo '<p class="text-danger">Debes iniciar sesión para ver tus vehículos.</p>';
    return;
  }

  $bd = new OperacionesBd();
  $idCliente = $_SESSION['id_cliente'];

  $sql = "SELECT * FROM vehiculo WHERE id_cliente = $idCliente";
  $vehiculos = $bd->mostrardatos($sql);

  echo '<div class="container my-4">';
  echo '<h2 class="mb-4" style="color: #5E3D36;">Mis Vehículos</h2>';
  echo '<div class="row g-4">';

  foreach ($vehiculos as $v) {
    echo '
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 p-3 shadow-sm">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-car-front-fill fs-1 me-3" style="color: #5E3D36;"></i>
                    <h5 class="card-title mb-0 fw-bold text-dark">' . $v['marca'] . ' ' . $v['modelo'] . '</h5>
                </div>
                <div class="card-body p-0">
                    <p class="card-text mb-1 small text-muted">
                        <i class="bi bi-calendar me-2"></i>Modelo: ' . $v['modelo'] . '
                    </p>
                    <p class="card-text mb-1 small text-muted">
                        <i class="bi bi-tag me-2"></i>Matrícula: ' . $v['placas'] . '
                    </p>

                    <div class="d-flex gap-2 mb-3">
                        <button class="btn btn-sm btn-outline-secondary w-100">Agendar Servicio</button>
                        <button class="btn btn-sm btn-outline-secondary w-100">Ver Historial</button>
                    </div>
                </div>
            </div>
        </div>';
  }

  echo '</div></div>';
}

function mostraruser()
{
  session_start();
  if (!isset($_SESSION['id_cliente'])) {
    echo '<p class="text-danger">Debes iniciar sesión para ver tu perfil.</p>';
    return;
  }

  $bd = new OperacionesBd();
  $idCliente = $_SESSION['id_cliente'];

  $sql = "SELECT nombre, apellidos, email, telefono, direccion FROM cliente WHERE id_cliente = $idCliente";
  $datos = $bd->mostrardatos($sql);
  $u = $datos[0];

  echo '
    <div class="container my-4">
        <h2 class="mb-4" style="color: #5E3D36;">Mi Perfil / Editar Perfil</h2>

        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <div class="card p-4 shadow-sm h-100">
                    <h5 class="card-title fw-bold mb-3">Información Personal</h5>

                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 80px; height: 80px; border: 1px solid #dee2e6;">
                            <i class="bi bi-person-fill fs-2 text-muted"></i>
                        </div>
                        <div>
                            <button class="btn btn-sm btn-outline-secondary">Subir Foto</button>
                            <button class="btn btn-sm btn-link text-danger">Eliminar</button>
                        </div>
                    </div>

                    <form>
                        <div class="mb-3">
                            <label for="nombre" class="form-label small text-muted">Nombre</label>
                            <input type="text" class="form-control" id="nombre" value="' . $u['nombre'] . '" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="apellido" class="form-label small text-muted">Apellido</label>
                            <input type="text" class="form-control" id="apellido" value="' . $u['apellidos'] . '" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label small text-muted">Email</label>
                            <input type="email" class="form-control" id="email" value="' . $u['email'] . '" disabled>
                        </div>
                        <div class="mb-4">
                            <label for="telefono" class="form-label small text-muted">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" value="' . $u['telefono'] . '">
                        </div>

                        <button type="submit" class="btn btn-primary" style="background-color: #DC7317; border-color: #DC7317;">Guardar Cambios</button>
                    </form>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="card p-4 shadow-sm h-100">
                    <h5 class="card-title fw-bold mb-3">Seguridad</h5>

                    <div class="mb-3">
                        <h6 class="fw-semibold">Dirección Registrada</h6>
                        <input type="text" class="form-control" value="' . $u['direccion'] . '" disabled>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold">Cambiar Contraseña</h6>
                        <button class="btn btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#modalCambiarClave">Cambiar Contraseña</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para cambiar contraseña -->
    <div class="modal fade" id="modalCambiarClave" tabindex="-1" aria-labelledby="modalCambiarClaveLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #DC7317;">
                    <h5 class="modal-title text-white" id="modalCambiarClaveLabel">Cambiar Contraseña</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <form id="formCambioClave">
                        <div class="mb-3">
                            <label for="claveActual" class="form-label">Contraseña Actual</label>
                            <input type="password" class="form-control" id="claveActual">
                        </div>
                        <div class="mb-3">
                            <label for="nuevaClave" class="form-label">Nueva Contraseña</label>
                            <input type="password" class="form-control" id="nuevaClave">
                        </div>
                        <div class="mb-3">
                            <label for="confirmarClave" class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" class="form-control" id="confirmarClave">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" style="background-color: #DC7317; border-color: #DC7317;" form="formCambioClave">Guardar Contraseña</button>
                </div>
            </div>
        </div>
    </div>';
}

function historialuser()
{
  session_start();
  if (!isset($_SESSION['id_cliente'])) {
    echo '<p class="text-danger">Debes iniciar sesión para ver tu historial.</p>';
    return;
  }

  global $obj;
  $idCliente = $_SESSION['id_cliente'];

  $sql = "SELECT 
                s.id_servicio, 
                s.fecha_servicio,
                v.marca,
                v.modelo,
                v.placas,
                ts.descripcion AS tipo_servicio
            FROM servicio s
            JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
            JOIN tipo_servicio ts ON s.id_tipo_servicio = ts.id_tipo_servicio
            WHERE v.id_cliente = $idCliente
              AND s.estado_servicio = 'Finalizado' 
            ORDER BY s.fecha_servicio DESC";

  $servicios = $obj->mostrardatos($sql);

  echo '
    <div class="container py-4">
        <h2 class="mb-4 fw-bold" style="color: #5E3D36;">Historial de Servicios Realizados</h2>
        <div class="vstack gap-3">';

  if (!empty($servicios)) {
    foreach ($servicios as $s) {
      $fecha = date("d F Y", strtotime($s['fecha_servicio']));
      echo '
            <div class="card p-3 shadow-sm border-0">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-car-front fs-2 me-3" style="color: #DC7317;"></i>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark small">' . strtoupper($fecha) . '</h6>
                            <p class="mb-0 small text-muted">Vehículo: ' . $s['marca'] . ' ' . $s['modelo'] . ' (' . $s['placas'] . ')</p>
                            <p class="mb-0 small text-muted">Servicio: ' . $s['tipo_servicio'] . '</p>
                        </div>
                    </div>
                    
                    <div class="card p-3 shadow-sm border-0">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex gap-2"> 
                    <a href="#" 
                      class="btn btn-sm text-white" 
                      style="background-color: #DC7317; border-color: #DC7317;"
                      data-bs-toggle="modal" 
                      data-bs-target="#ModalUsuario" 
                      onclick="cargarFormularioEnModal(\'VerDetalleHistorial\', \'ModalUsuarioBody\', ' . $s['id_servicio'] . ', \'detalle\', \'Detalle del Servicio\')"> 
                      Ver
                    </a>

                        <a href="Php/generar_factura.php?idr=' . $s['id_servicio'] . '" 
                           target="_blank" 
                           class="btn btn-sm btn-outline-danger" 
                           title="Descargar Reporte PDF">
                           <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                        </a>

                    </div>
                    
                </div>
            </div>';
    }
  } else {
    echo '<p class="text-muted">No hay servicios finalizados en tu historial.</p>';
  }

  echo '</div></div>';
}

function VerDetalleHistorial($idr)
{
  global $obj;

  // 1. CONSULTA DE DATOS DEL SERVICIO
  $sql = "SELECT 
                s.fecha_servicio, 
                s.kilometraje, 
                s.costo_servicio, 
                s.descripcion_trabajo,
                s.proximo_servicio_fecha, 
                s.proximo_servicio_km,
                ts.descripcion AS tipo_servicio,
                v.marca, 
                v.modelo, 
                v.placas,
                v.año
            FROM servicio s
            JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
            JOIN tipo_servicio ts ON s.id_tipo_servicio = ts.id_tipo_servicio
            WHERE s.id_servicio = $idr";

  $res = $obj->mostrardatos($sql);

  if (empty($res)) {
    echo "<p class='text-center text-muted py-4'>No se encontró información del servicio.</p>";
    return;
  }

  $d = $res[0];

  // 2. CONSULTA DE FOTOGRAFÍAS
  $sqlFotos = "SELECT * FROM fotografia WHERE id_servicio = $idr";
  $fotos = $obj->mostrardatos($sqlFotos);
  ?>

    <div class="p-2">

      <div class="text-center mb-4">
        <h4 class="fw-bold text-dark mb-1"><?php echo $d['tipo_servicio']; ?></h4>
        <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">Finalizado</span>
        <p class="text-muted mt-2 small"><i class="bi bi-calendar-event me-1"></i> <?php echo date("d/m/Y", strtotime($d['fecha_servicio'])); ?></p>
      </div>

      <hr class="text-secondary opacity-25">

      <h6 class="fw-bold mb-3" style="color: #5E3D36;"><i class="bi bi-car-front-fill me-2"></i>Vehículo</h6>
      <div class="row mb-3 g-2">
        <div class="col-6">
          <div class="p-2 bg-light rounded border-0">
            <small class="text-muted d-block" style="font-size: 0.75rem;">Marca / Modelo</small>
            <span class="fw-bold text-dark"><?php echo $d['marca'] . " " . $d['modelo']; ?></span>
          </div>
        </div>
        <div class="col-6">
          <div class="p-2 bg-light rounded border-0">
            <small class="text-muted d-block" style="font-size: 0.75rem;">Placas</small>
            <span class="fw-bold text-dark"><?php echo $d['placas']; ?></span>
          </div>
        </div>
      </div>

      <h6 class="fw-bold mb-3 mt-4" style="color: #5E3D36;"><i class="bi bi-tools me-2"></i>Detalles del Trabajo</h6>
      <div class="row mb-3 g-2">
        <div class="col-6">
          <div class="p-2 border rounded">
            <small class="text-muted d-block" style="font-size: 0.75rem;">Kilometraje</small>
            <span class="fw-bold"><?php echo $d['kilometraje']; ?> km</span>
          </div>
        </div>
        <div class="col-6">
          <div class="p-2 border rounded" style="background-color: #fdf2e9; border-color: #DC7317 !important;">
            <small class="text-muted d-block" style="font-size: 0.75rem;">Costo Total</small>
            <span class="fw-bold" style="color: #DC7317;">$<?php echo number_format($d['costo_servicio'], 2); ?></span>
          </div>
        </div>
      </div>

      <div class="card bg-light border-0 mb-3">
        <div class="card-body p-3">
          <small class="text-muted d-block mb-1 fw-bold">Descripción técnica:</small>
          <p class="mb-0 text-dark small" style="white-space: pre-line;"><?php echo $d['descripcion_trabajo']; ?></p>
        </div>
      </div>

      <?php if (!empty($fotos)): ?>
        <h6 class="fw-bold mb-3 mt-4" style="color: #5E3D36;"><i class="bi bi-camera-fill me-2"></i>Evidencia Fotográfica</h6>

        <div class="vstack gap-3">
          <?php foreach ($fotos as $foto): ?>
            <div class="card border shadow-sm overflow-hidden">
              <div class="card-body p-0">
                <div class="row g-0">

                  <div class="col-6 border-end position-relative bg-light text-center">
                    <?php if (!empty($foto['ruta_imagen_dañana'])): ?>
                      <div class="position-absolute top-0 start-0 w-100 bg-danger bg-opacity-75 text-white py-1 small fw-bold" style="z-index: 1; font-size: 0.7rem;">
                        ANTES
                      </div>
                      <img src="<?php echo $foto['ruta_imagen_dañana']; ?>"
                        class="img-fluid w-100"
                        style="height: 140px; object-fit: cover; cursor: pointer;"
                        onclick="window.open(this.src, '_blank')"
                        alt="Pieza Dañada">

                      <?php if (!empty($foto['descripcion_foto_dañada'])): ?>
                        <div class="p-2 text-start border-top">
                          <small class="text-muted lh-1" style="font-size: 0.7rem;">
                            <i class="bi bi-info-circle me-1"></i><?php echo $foto['descripcion_foto_dañada']; ?>
                          </small>
                        </div>
                      <?php endif; ?>

                    <?php else: ?>
                      <div class="d-flex align-items-center justify-content-center h-100 text-muted small" style="min-height: 140px;">
                        Sin foto
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="col-6 position-relative text-center">
                    <?php if (!empty($foto['ruta_imagen_nueva'])): ?>
                      <div class="position-absolute top-0 start-0 w-100 bg-success bg-opacity-75 text-white py-1 small fw-bold" style="z-index: 1; font-size: 0.7rem;">
                        DESPUÉS
                      </div>
                      <img src="<?php echo $foto['ruta_imagen_nueva']; ?>"
                        class="img-fluid w-100"
                        style="height: 140px; object-fit: cover; cursor: pointer;"
                        onclick="window.open(this.src, '_blank')"
                        alt="Pieza Nueva">

                      <?php if (!empty($foto['descripcion_foto_nueva'])): ?>
                        <div class="p-2 text-start bg-white border-top">
                          <small class="text-muted lh-1" style="font-size: 0.7rem;">
                            <i class="bi bi-check-circle me-1"></i><?php echo $foto['descripcion_foto_nueva']; ?>
                          </small>
                        </div>
                      <?php endif; ?>

                    <?php else: ?>
                      <div class="d-flex align-items-center justify-content-center h-100 text-muted small" style="min-height: 140px;">
                        Sin foto
                      </div>
                    <?php endif; ?>
                  </div>

                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

      <?php else: ?>
        <div class="alert alert-light text-center border mt-3">
          <small class="text-muted">No hay evidencia fotográfica registrada.</small>
        </div>
      <?php endif; ?>
      <?php if ($d['proximo_servicio_fecha'] != '0000-00-00' || $d['proximo_servicio_km'] > 0): ?>
        <div class="alert alert-warning border-0 d-flex align-items-start mt-4 p-3" role="alert" style="background-color: #fff3cd;">
          <i class="bi bi-bell-fill fs-5 me-3 text-warning"></i>
          <div>
            <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.9rem;">Sugerencia Próximo Servicio</h6>
            <div class="small text-dark">
              <?php if ($d['proximo_servicio_fecha'] != '0000-00-00'): ?>
                Fecha estimada: <b><?php echo date("d/m/Y", strtotime($d['proximo_servicio_fecha'])); ?></b><br>
              <?php endif; ?>
              <?php if ($d['proximo_servicio_km'] > 0): ?>
                A los: <b><?php echo number_format($d['proximo_servicio_km']); ?> km</b>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <div class="text-center mt-4">
        <button type="button" class="btn btn-secondary px-5 rounded-pill" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>

  <?php
}
function mostrarNotificacionesUsuario()
{
    session_start();
    global $obj;

    // Verificar sesión
    if (!isset($_SESSION['id_cliente'])) {
        echo '<div class="alert alert-danger">Sesión no válida.</div>';
        return;
    }
    $idCliente = $_SESSION['id_cliente'];

    // Consulta: Recordatorio -> Servicio -> Vehiculo -> Cliente
    // Filtramos para ver recordatorios pendientes o enviados recientemente
    $sql = "SELECT 
                r.tipo, 
                r.fecha_recordatorio, 
                r.fecha_vencimiento, 
                r.prioridad, 
                r.estatus,
                v.marca, 
                v.modelo, 
                v.placas
            FROM recordatorio r
            INNER JOIN servicio s ON r.id_servicio = s.id_servicio
            INNER JOIN vehiculo v ON s.id_vehiculo = v.id_vehiculo
            WHERE v.id_cliente = $idCliente
            AND (r.estatus = 'pendiente' OR r.estatus = 'enviado')
            ORDER BY r.fecha_recordatorio DESC";

    $notificaciones = $obj->mostrardatos($sql);

    echo '<div class="list-group list-group-flush">';

    if (!empty($notificaciones)) {
        foreach ($notificaciones as $n) {
            // Estilos según prioridad
            $icono = "bi-bell"; 
            $color = "text-primary";
            $bg = "";

            if($n['prioridad'] == 'Alta') { 
                $icono = "bi-exclamation-circle-fill"; 
                $color = "text-danger";
                $bg = "bg-danger bg-opacity-10"; // Fondo suave rojo
            }
            
            // Formatear fecha
            $fecha = date("d/m/Y", strtotime($n['fecha_recordatorio']));

            echo '
            <div class="list-group-item list-group-item-action py-3 '.$bg.'">
                <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                    <strong class="mb-1 '.$color.'"><i class="bi '.$icono.'"></i> '.$n['tipo'].'</strong>
                    <small class="text-muted">'.$fecha.'</small>
                </div>
                <p class="mb-1 small text-dark">Tu vehículo <b>'.$n['marca'].' '.$n['modelo'].'</b> requiere atención.</p>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <small class="text-muted"><i class="bi bi-tag-fill"></i> Placas: '.$n['placas'].'</small>
                    <span class="badge rounded-pill bg-secondary">'.$n['estatus'].'</span>
                </div>
            </div>';
        }
    } else {
        echo '
        <div class="text-center py-5">
            <i class="bi bi-bell-slash fs-1 text-muted"></i>
            <p class="mt-3 text-muted">No tienes notificaciones nuevas.</p>
        </div>';
    }
    echo '</div>';
}
  ?>