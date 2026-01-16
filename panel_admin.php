<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/additional-methods.min.js"></script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />



  <script src="JS/funciones.js"></script>
  <script src="JS/validaciones.js"></script>
  <link rel="stylesheet" href="estilos/estilos.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <title>Pineda.Web - Admin</title>
</head>



<body>

  <?php
  session_start();
  // Estas variables ahora sí se llenarán con la información correcta
  $nombre = $_SESSION['nombre'] ?? '';
  $nombre_usuario = $_SESSION['nombre_usuario'] ?? '';
  ?>
  <div class="container-fluid">
    <div class="row flex-nowrap">

      <div class="col-sm-auto bg-light sticky-top p-0 d-none d-sm-block sidebar-pc-menu">
        <div class="d-flex flex-sm-column flex-row flex-nowrap bg-light align-items-center sticky-top min-vh-100">
          <br>

          <?php
          if ($nombre !== '' && $nombre_usuario !== '') {
            // Esto mostrará: Bienvenido | [Nombre] | [nombre_usuario]
            echo '<p class="text-center fw-bold text-muted mb-3 px-3"><b>Bienvenido</b> <br> ' . $nombre . ' <br>' . $nombre_usuario . '</p>';
          } else {
            echo '<p class="text-center text-danger mb-3 px-3">Usuario no identificado</p>';
          }
          ?>
          <a style="cursor: pointer; text-decoration: none; background-color: #DC7317; border-radius: 20px; width: 150px; text-align: center;" href="panel_admin.php">
            <h2 style="color: white;">Menu</h2>
          </a>

          <ul class="nav nav-pills nav-flush flex-sm-column flex-row flex-nowrap mb-auto mx-auto text-center align-items-center">
            <div class="dropdown">
              <a style="color: #5E3D36;" href="#" class="d-flex align-items-center justify-content-center p-3 text-decoration-none dropdown-toggle" id="clientesDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-people-fill fs-1"></i>
              </a>
              <h5 style="margin-top: -20px; color: #5E3D36;">Clientes</h5>

              <ul class="dropdown-menu text-small shadow" aria-labelledby="clientesDropdown">
                <li>
                  <a class="dropdown-item"
                    href="#"
                    data-bs-toggle="modal"
                    data-bs-target="#ModalUnificado"
                    onclick="cargarFormularioEnModal(1, 'ModalUnificadoBody', 0, 'Formclientes', 'Registrar Nuevo Cliente')">
                    Registrar Cliente
                  </a>
                </li>
                <li><a class="dropdown-item" href="javascript:buscar(7,1)">Mostrar Clientes</a></li>
              </ul>
            </div>


            <div class="dropdown">
              <a style="color: #5E3D36;" href="#" class="d-flex align-items-center justify-content-center p-3 text-decoration-none dropdown-toggle" id="vehiculosDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-car-front-fill fs-1"></i>
              </a>
              <h5 style="margin-top: -20px; color: #5E3D36;">Vehiculo</h5>
              <ul class="dropdown-menu text-small shadow" aria-labelledby="vehiculosDropdown">
                <li><a class="dropdown-item" href="javascript:buscar(9,1,);">Mostrar Vehiculos</a></li>
                <!--<li><a class="dropdown-item" href="javascript:buscar('Asignacion',1)">Asignar Vehiculos</a></li> -->
                <li><a class="dropdown-item" href="javascript:buscar('MServicios',1)">Mostrar Vehiculos En Servivico</a></li>
              </ul>
            </div>

            <div class="dropdown">
              <a style="color: #5E3D36;" href="#" class="d-flex align-items-center justify-content-center p-3 text-decoration-none dropdown-toggle" id="serviciosDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-tools fs-1"></i>
              </a>
              <h5 style="margin-top: -20px; color: #5E3D36;">Servicios</h5>
              <ul class="dropdown-menu text-small shadow" aria-labelledby="serviciosDropdown">
                <li><a class="dropdown-item"
                    href="#"
                    data-bs-toggle="modal"
                    data-bs-target="#ModalUnificado"
                    onclick="cargarFormularioEnModal('fmrTipoDServicio', 'ModalUnificadoBody', 0, 'FormTipoServicios', 'Registrar Tipo de Servicio')">
                    Registro de Servicios
                  </a></li>
                <li><a class="dropdown-item" href="javascript:buscar('mTipoServicios',1)">Mostrar tipos servicios</a></li>


              </ul>
            </div>

            <div class="dropdown">
              <a style="color: #5E3D36;" href="#" class="d-flex align-items-center justify-content-center p-3 text-decoration-none dropdown-toggle" id="vehiculosDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-bell-fill fs-1"></i> 
              </a>
              <h5 style="margin-top: -20px; color: #5E3D36;">Recordatorios</h5>
              <ul class="dropdown-menu text-small shadow" aria-labelledby="vehiculosDropdown">
                <li><a class="dropdown-item" href="javascript:buscar('MRecordarios',1)">Enviar Recordatorios</a></li>
                <li><a class="dropdown-item" href="javascript:buscar('MRecordariosHistorial',1)">Historial de Recordatorios</a></li>
                
              </ul>
            </div>

            <li>
              <a style="color: #5E3D36;" href="javascript:buscar('MPagos',1)" class="nav-link py-3 px-2" title="Cerrar Sesion" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Products">
                <i class="bi bi-cash-coin fs-1"></i> <br> <span class="ms-2">Verificar Pagos</span>
              </a>
            </li>

           
            <li>
              <a style="color: #5E3D36;" href="javascript:buscar('GtaficaServicios',1)" class="nav-link py-3 px-2" title="Cerrar Sesion" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Products">
                <i class="bi bi-graph-up fs-1"></i> <br> <span class="ms-2">Verificar Grafica</span>
              </a>
            </li>


            <li>
              <a style="color: #DC7317;" href="Login/cerrar_secion.php" class="nav-link py-3 px-2" title="Cerrar Sesion" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Products">
                <i class="bi bi-door-open fs-1"></i> <br> Cerrar Sesion
              </a>
            </li>

          </ul>
        </div>
      </div>

      <div class="col py-3 min-vh-100">

        <button style="background-color: #ffa236;" class="btn float-end d-block d-sm-none mb-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" role="button">
          <i style="color: white;" class="bi bi-list fs-3"></i>
        </button>



        <div id="contenedor">

        </div>


        <div id="contenedor2">

        </div>

      </div>
    </div>
  </div>


 


  <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
    <div class="offcanvas-header">
      <a style="cursor: pointer; text-decoration: none; background-color: #DC7317; border-radius: 20px; width: 200px; text-align: center; " href="panel_admin.php">
        <h5 class="offcanvas-title" id="offcanvasMenuLabel" style="color: white;">Menu</h5>
      </a>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body px-0">

      <?php
      if ($nombre !== '' && $nombre_usuario !== '') {

        echo '<p class="text-center fw-bold text-muted mb-3 px-3"><b>Bienvenido</b> <br> ' . $nombre . ' <br>' . $nombre_usuario . '</p>';
      } else {
        echo '<p class="text-center text-danger mb-3 px-3">Usuario no identificado</p>';
      }
      ?>
      <ul class="nav nav-pills flex-column mb-auto align-items-start px-3">

        <li class="nav-item w-100 mt-3 border-top pt-3">

        </li>


        <li class="nav-item w-100">
          <a href="#clientesSubmenu" data-bs-toggle="collapse" class="nav-link text-truncate py-2 px-2" style="color: #5E3D36;">
            <i class="bi bi-people-fill fs-5"></i>
            <span class="ms-2">Clientes</span>
          </a>
          <ul class="collapse nav flex-column ms-3" id="clientesSubmenu" data-bs-parent="#offcanvasMenu">
            <li>
              <a class="dropdown-item"
                href="#"
                data-bs-toggle="modal"
                data-bs-target="#ModalUnificado"
                onclick="cargarFormularioEnModal(1, 'ModalUnificadoBody', 0, 'Formclientes', 'Registrar Nuevo Cliente')">
                Registrar Cliente
              </a>
            </li>
            <li><a class="dropdown-item" href="javascript:buscar(7,1)">Mostrar Clientes</a></li>
          </ul>
        </li>
        <li class="nav-item w-100">
          <a href="#vehiculosSubmenu" data-bs-toggle="collapse" class="nav-link text-truncate py-2 px-2" style="color: #5E3D36;">
            <i class="bi bi-taxi-front fs-5"></i>
            <span class="ms-2">Vehículos</span>
          </a>
          <ul class="collapse nav flex-column ms-3" id="vehiculosSubmenu" data-bs-parent="#offcanvasMenu">
            <li><a class="dropdown-item" href="javascript:buscar(9,1,);">Mostrar Vehiculos</a></li>
            <!--<li><a class="dropdown-item" href="javascript:buscar('Asignacion',1)">Asignar Vehiculos</a></li> -->
          </ul>
        </li>
        <li class="nav-item w-100">
          <a href="#serviciosSubmenu" data-bs-toggle="collapse" class="nav-link text-truncate py-2 px-2" style="color: #5E3D36;">
            <i class="bi bi-tools fs-5"></i>
            <span class="ms-2">Servicios</span>
          </a>
          <ul class="collapse nav flex-column ms-3" id="serviciosSubmenu" data-bs-parent="#offcanvasMenu">
             <li><a class="dropdown-item" href="javascript:buscar('MServicios',1)">Mostrar Vehiculos En Servivico</a></li>
            <li><a class="dropdown-item" href="javascript:buscar('fmrTipoDServicio', 1, 'FormTipoServicios', 'Insert', 0, 0)">Registro de Servicios</a></li>
            <li><a class="dropdown-item" href="javascript:buscar('mTipoServicios',1)">Mostrar tipos servicios</a></li>

          </ul>
        </li>
      <li class="nav-item w-100">
          <a href="#recordatoriosSubmenu" data-bs-toggle="collapse" class="nav-link text-truncate py-2 px-2" style="color: #5E3D36;">
            <i class="bi bi-bell-fill fs-5"></i> 
            <span class="ms-2">Recordatorios</span>
          </a>
          <ul class="collapse nav flex-column ms-3" id="recordatoriosSubmenu" data-bs-parent="#offcanvasMenu">
            <li><a class="dropdown-item" href="javascript:buscar('MRecordarios',1)">Enviar Recordatorios</a></li>
            <li><a class="dropdown-item" href="javascript:buscar('MRecordariosHistorial',1)">Historial de Recordatorios</a></li>
          </ul>
      </li>

        <li class="nav-item w-100 mt-3 border-top pt-3">
          <a style="color: #5E3D36;" href="javascript:buscar('MPagos',1)" class="nav-link py-2 px-2" title="Cerrar Sesion">
            <i class="bi bi-cash-coin fs-5"></i><span class="ms-2">Verificar pagos</span>
          </a>
        </li>


        <li class="nav-item w-100 mt-3 border-top pt-3">
          <a style="color: #5E3D36;" href="javascript:buscar('GtaficaServicios',1)" class="nav-link py-2 px-2" title="Cerrar Sesion">
            <i class="bi bi-graph-up fs-5"></i>
            <span class="ms-2">Verificar Grafica</span>
          </a>
        </li>

        <li class="nav-item w-100 mt-3 border-top pt-3">
          <a style="color: #DC7317;" href="Login/cerrar_secion.php" class="nav-link py-2 px-2" title="Cerrar Sesion">
            <i class="bi bi-door-open fs-5"></i>
            <span class="ms-2">Cerrar Sesion</span>
          </a>
        </li>

      </ul>
    </div>
  </div>

  <div class="modal fade" id="ModalUnificado" tabindex="-1" aria-labelledby="ModalUnificadoLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">

        <div class="modal-header" id="ModalUnificadoHeader" style="background-color: #5E3D36; color: white;">
          <h5 class="modal-title" id="ModalUnificadoTitle">Editar Cliente</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" id="ModalUnificadoBody">
        </div>

      </div>
    </div>
  </div>

  <footer style="background:whitesmoke; color:black; margin-top: 50px;">
    <div class="container py-4">
      <div class="row">
        <div class="col-md-5 mb-4">
          <h5 class="mb-2">Taller Mecanico Pineda Servicio Automotriz</h5>
          <p class="mb-3" style="color:black;">
            Comprometidos con la formación integral de jóvenes para un mejor futuro.
          </p>
          <p class="mb-1">Síguenos:</p>
          <div>
            <a href="#" style="color:black"><i class="bi bi-whatsapp"></i> WhatsApp</a>
          </div>
        </div>
        <div class="col-6 col-md-3 mb-4">
          <h6 class="mb-2">Enlaces</h6>
          <ul class="list-unstyled mb-0">
            <li><a href="#" class="text-decoration-none" style="color:black;">Inicio</a></li>
            <li><a href="#about" class="text-decoration-none" style="color:black;">Nosotros</a></li>
            <li><a href="#courses" class="text-decoration-none" style="color:black;">Cursos</a></li>
            <li><a href="#contact" class="text-decoration-none" style="color:black;">Contacto</a></li>
          </ul>
        </div>
        <div class="col-6 col-md-4 mb-4">
          <h6 class="mb-2">Contacto</h6>
          <ul class="list-unstyled mb-0" style="color:black;">
            <li class="mb-1"><i class="bi bi-geo-alt me-2"></i>Tamazunchale, El Piñal, S.L.P.</li>
            <li class="mb-1"><i class="bi bi-telephone me-2"></i>+52 123 456 7890</li>
            <li><i class="bi bi-envelope me-2"></i>pineda@gmail.com</li>
          </ul>
        </div>
      </div>
      <hr style="border-color:#7a5a53;">
      <div class="row">
        <div class="col-md-6 mb-3">
          <p class="mb-1"><i class="bi bi-clock-history me-1"></i><strong>Horario de atención</strong></p>
          <p class="mb-1" style="color:black;">Lunes a Viernes: 8:00 AM - 6:00 PM</p>
          <p class="mb-0" style="color:black;">Sábados: 8:00 AM - 2:00 PM | Domingos: Cerrado</p>
        </div>
        <div class="col-md-6">
          <p class="mb-0" style="color:black;">
            <i class="bi bi-wrench-adjustable me-1"></i>
            Mantenimiento preventivo, reparación general, diagnóstico computarizado y
            atención personalizada.
          </p>
        </div>
      </div>
      <hr style="border-color:#7a5a53;">
      <div class="text-center">
        <small style="color:#ffa236;">© 2025 Pineda Servicio Automotriz. Todos los derechos reservados.</small>
      </div>
    </div>
  </footer>

</body>

</html>

<script>
  function mostrarMontoFaltante() {

    const selectEstado = document.getElementById('estado_pago');
    const valorSeleccionado = selectEstado.value;

    const contenedorFaltante = document.getElementById('contenedor_monto_faltante');
    const contenedorMontoPagar = document.getElementById('contenedor_monto_a_pagar');


    if (valorSeleccionado === 'Faltante' || valorSeleccionado === 'Pendiente') {
      // Mostrar 'Monto Faltante'
      contenedorFaltante.style.display = 'block';

      // Ocultar 'Monto a Pagar' solo si es 'Faltante' (o lo dejamos visible si es Pendiente)
      if (valorSeleccionado === 'Faltante') {
        contenedorMontoPagar.style.display = 'none';
      } else {
        contenedorMontoPagar.style.display = 'block';
      }

    } else { // Completo o valor por defecto
      // Ocultar 'Monto Faltante'
      contenedorFaltante.style.display = 'none';
      // Mostrar 'Monto a Pagar'
      contenedorMontoPagar.style.display = 'block';
    }
  }
</script>