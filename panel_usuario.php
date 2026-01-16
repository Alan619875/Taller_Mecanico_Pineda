<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />

    <script src="JS/funciones.js"></script>
    <script src="JS/validaciones.js"></script>
    <link rel="stylesheet" href="estilos/estilos.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Pineda.Web</title>
</head>

<body>

    <?php session_start(); ?>

    <div class="container-fluid">
        <div class="row flex-nowrap">

            <div class="col-sm-auto bg-light sticky-top p-0 d-none d-sm-block sidebar-pc-menu">
        <div class="d-flex flex-column flex-nowrap bg-light align-items-center" style="height: 100vh;">
                    <br>
                    <?php
                    $nombre = $_SESSION['nombre_cliente'] ?? '';
                    $apellidos = $_SESSION['apellidos_cliente'] ?? '';

                    if ($nombre !== '' && $apellidos !== '') {
                        echo '<p class="text-center fw-bold text-muted mb-3 px-3"><b>Bienvenido</b> <br> ' . $nombre . ' <br>' . $apellidos . '</p>';
                    } else {
                        echo '<p class="text-center text-danger mb-3 px-3">Usuario no identificado</p>';
                    }
                    ?>
                    
                    <a style="cursor: pointer; text-decoration: none; background-color: #DC7317; border-radius: 20px; width: 150px; text-align: center; " href="panel_usuario.php">
                        <h2 style="color: white;">Menu</h2>
                    </a>

                    <ul class="nav nav-pills nav-flush flex-sm-column flex-row flex-nowrap mb-auto mx-auto text-center align-items-center">
                        <li>
                            <a style="color: #5E3D36;" href="#" class="nav-link py-2 px-2 position-relative" title="Notificaciones" 
                            data-bs-toggle="modal" 
                            data-bs-target="#ModalUsuario"
                            onclick="cargarNotificaciones()">
                                
                                <i class="bi bi-bell-fill fs-1"></i>
                                <span id="badgePC" class="position-absolute top-0 start-60 translate-middle badge rounded-pill bg-danger" style="display:none; font-size:0.5em;">
                                    0
                                </span>
                                <small class="d-block text-muted">Avisos</small>
                            </a>
                        </li>
                        <li>
                            <a style="color: #5E3D36;" href="javascript:buscar(11,1,1)" class="nav-link py-3 px-2" title="Servicios">
                                <i class="bi bi-tools fs-1"></i>
                                <small class="d-block text-muted">Servicios</small>
                            </a>
                        </li>
                        <li>
                            <a style="color: #5E3D36;" href="javascript:buscar(12,1,1)" class="nav-link py-3 px-2" title="Vehículos">
                                <i class="bi bi-taxi-front fs-1"></i>
                                <small class="d-block text-muted">Mis vehiculos</small>
                            </a>
                        </li>
                        <li>
                            <a style="color: #5E3D36;" href="javascript:buscar(14,1,1)" class="nav-link py-3 px-2" title="Historial">
                                <i class="bi bi-clock-history fs-1"></i>
                                <small class="d-block text-muted">Historial</small>
                            </a>
                        </li>
                        <li>
                            <a style="color: #5E3D36;" href="javascript:buscar(13,1,1)" class="nav-link py-3 px-2" title="Perfil">
                                <i class="bi bi-person fs-1"></i>
                                <small class="d-block text-muted">Perfil</small>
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

             <button style="margin-left: 50px; background-color: #ffa236;"  class="btn float-end d-block d-sm-none" data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu" role="button">
                    <i style="color: white;"  class="bi bi-list fs-3"></i>
                </button>
            
                            
               

                <div id="content-dynamic-area">
                    
                    <div class="hero text-black d-flex align-items-center">
                        <div class="container">
                            <div class="row justify-content-center text-center">
                                <div class="col-lg-9">
                                    <h1 class="display-5 fw-bold">Bienvenido al taller donde la confianza se afina con cada herramienta</h1>
                                    <p>En PINEDA Servicio Automotriz, tu vehículo recibe atención experta, soluciones claras y un trato que acelera tu tranquilidad</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br>

                    <div id="contenedor">
                        <div class="container my-4 targetas">
                            <div class="row g-3">
                                <div class="col-12 col-md-4">
                                    <div class="card h-100">
                                        <img src="img/servicios.jpg" class="card-img-top card-img-uniform" alt="Servicio 1">
                                        <div class="card-body text-center">
                                            <h5 class="card-title">Servicios</h5>
                                            <p class="card-text">Servicio preventivo para tu vehículo.</p>
                                            <a href="javascript:buscar(11,1,1)" class="btn btn-primary">Ver más</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="card h-100">
                                        <img src="img/vehiculos.png" class="card-img-top card-img-uniform" alt="Servicio 2">
                                        <div class="card-body text-center">
                                            <h5 class="card-title">Mis Vehiculos</h5>
                                            <p class="card-text">Escaneo y revisión computarizada.</p>
                                            <a href="javascript:buscar(12,1,1)" class="btn btn-primary">Ver más</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="card h-100">
                                        <img src="img/istorial.jpg" class="card-img-top card-img-uniform" alt="Servicio 3">
                                        <div class="card-body text-center">
                                            <h5 class="card-title">Historial</h5>
                                            <p class="card-text">Soluciones claras y efectivas.</p>
                                            <a href="javascript:buscar(14,1,1)" class="btn btn-primary">Ver más</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br>

                    <div class="map py-5">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-5 mb-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <p class="card-text" style="font-style: italic;">
                                                En <strong>Pineda Servicio Automotriz</strong>, combinamos experiencia, precisión y trato humano para que cada vehículo reciba el cuidado que necesita. Desde mantenimiento preventivo hasta reparaciones especializadas, somos el taller donde la confianza se afina con cada herramienta.
                                            </p>
                                            <p class="mb-0"><strong>Tu auto merece lo mejor. Nosotros lo hacemos posible.</strong></p>
                                            <br>
                                            <a href="#servicios" class="btn btn-secondary btn-lg rounded-pill px-4">Conoce nuestros servicios</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-7 mb-4">
                                    <h5 class="text-white mb-3">Nuestra Ubicación</h5>
                                    <div class="card">
                                        <div class="card-body p-2">
                                            <iframe
                                                title="Mapa:Taller Mecanico Pineda "
                                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3718.0317950762196!2d-98.77106992463823!3d21.270208980440223!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d6ea1561723857%3A0x950a00a3d373d65c!2sPineda%20Servicio%20Automotriz!5e0!3m2!1ses-419!2smx!4v1759216093737!5m2!1ses-419!2smx"
                                                width="100%" height="320" style="border:0;"
                                                loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen>
                                            </iframe>
                                            <p class="mt-2 mb-0"><small class="text-muted">San Rafael, 79960 Tamazunchale, S.L.P.</small></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
        
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu" aria-labelledby="offcanvasMenuLabel">
        <div class="offcanvas-header">
            <a style="cursor: pointer; text-decoration: none; background-color: #DC7317; border-radius: 20px; width: 200px; text-align: center; " href="panel_usuario.php"><h5 class="offcanvas-title" id="offcanvasMenuLabel" style="color: white;">Menu</h5></a>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body px-0">
            <ul class="nav nav-pills flex-column mb-auto align-items-start px-3">

                <?php
                if ($nombre !== '' && $apellidos !== '') {
                    echo '<p class="text-center fw-bold text-muted mb-3 border-bottom w-100 pb-2"><b>Bienvenido</b> <br> ' . $nombre . ' <br>' . $apellidos . '</p>';
                }
                ?>

                <li class="nav-item w-100">
                    <a style="color: #5E3D36;" href="javascript:buscar(11,1,1)" class="nav-link py-2 px-2" title="Servicios">
                        <i class="bi bi-tools fs-5"></i>
                        <span class="ms-2">Servicios</span>
                    </a>
                </li>
                <li class="nav-item w-100">
                    <a style="color: #5E3D36;" href="javascript:buscar(12,1,1)" class="nav-link py-2 px-2" title="Vehículos">
                        <i class="bi bi-taxi-front fs-5"></i>
                        <span class="ms-2">Mis vehiculos</span>
                    </a>
                </li>
                <li class="nav-item w-100">
                    <a style="color: #5E3D36;" href="javascript:buscar(14,1,1)" class="nav-link py-2 px-2" title="Historial">
                        <i class="bi bi-clock-history fs-5"></i>
                        <span class="ms-2">Historial</span>
                    </a>
                </li>
                <li class="nav-item w-100">
                    <a style="color: #5E3D36;" href="javascript:buscar(13,1,1)" class="nav-link py-2 px-2" title="Perfil">
                        <i class="bi bi-person fs-5"></i>
                        <span class="ms-2">Perfil</span>
                    </a>
                </li>

                <li class="nav-item w-100">
                    <a style="color: #5E3D36;" href="#" class="nav-link py-2 px-2 d-flex justify-content-between align-items-center"
                    data-bs-toggle="modal" 
                    data-bs-target="#ModalUsuario"
                    onclick="cargarNotificaciones()">
                    <div>
                        <i class="bi bi-bell-fill fs-5"></i>
                        <span class="ms-2">Notificaciones</span>
                    </div>
                    <span id="badgeMovil" class="badge bg-danger rounded-pill" style="display:none;">0</span>
                    </a>
                </li>
                <li class="nav-item w-100 mt-3 border-top pt-3">
                <li class="nav-item w-100 mt-3 border-top pt-3">
                    <a style="color: #DC7317;" href="Login/cerrar_secion.php" class="nav-link py-2 px-2" title="Cerrar Sesion">
                        <i class="bi bi-door-open fs-5"></i>
                        <span class="ms-2">Cerrar Sesion</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    
    <div class="modal fade" id="ModalUsuario" tabindex="-1" aria-labelledby="ModalUsuarioLabel" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      
      <div class="modal-header" style="background-color: #5E3D36; color: white;">
        <h5 class="modal-title" id="ModalUsuarioTitle">Detalles del Servicio</h5> 
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body" id="ModalUsuarioBody"> 
        </div>
      
    </div>
  </div>
</div>

<div class="modal fade" id="ModalCambioObligatorio" tabindex="-1" aria-labelledby="lblCambio" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      
      <div class="modal-header bg-warning">
        <h5 class="modal-title text-dark fw-bold" id="lblCambio">
          <i class="bi bi-shield-lock-fill"></i> Seguridad Requerida
        </h5>
        </div>
      
      <div class="modal-body">
        <div class="alert alert-danger" role="alert">
          <small>Detectamos que usas la contraseña por defecto (1234). Por seguridad, debes cambiarla para continuar usando el sistema.</small>
        </div>

        <form id="formCambioPass">
            <div class="mb-3">
                <label class="form-label fw-bold">Nueva Contraseña</label>
                <input type="password" class="form-control" id="nueva_pass" name="nueva_pass" >
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Confirmar Contraseña</label>
                <input type="password" class="form-control" id="confirmar_pass" name="confirmar_pass" >
            </div>
            
            <div id="msgErrorPass" class="text-danger small mb-2" style="display:none;"></div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-dark">Actualizar y Entrar</button>
            </div>
        </form>
      </div>
      
      <div class="modal-footer justify-content-center">
        <small class="text-muted">Pineda Servicio Automotriz</small>
      </div>

    </div>
  </div>
</div>
    
    <footer style="background:whitesmoke; color:black;" class="mt-5">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-5 mb-4">
                    <h5 class="mb-2">Taller Mecanico Pineda Servicio Ortomotriz</h5>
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
<script>
    $(document).ready(function() {
    // 1. Detectar si hay que obligar el cambio de contraseña
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.get('reset') === 'true') {
        
        // 2. Instanciar el Modal BLOQUEADO
        var modalObligatorio = new bootstrap.Modal(document.getElementById('ModalCambioObligatorio'), {
            backdrop: 'static', 
            keyboard: false     
        });

        modalObligatorio.show();

        // 3. ¡IMPORTANTE! Solo llamamos a la función de validación.
        // NO agregues .on('submit') aquí, eso ya lo hace esta función.
        ValidarCambioPass(); 
    }
    });
</script>
<script>
    // 1. Cargar la lista de notificaciones en el Modal
    function cargarNotificaciones() {
        const modalBody = document.getElementById('ModalUsuarioBody');
        const modalTitle = document.getElementById('ModalUsuarioTitle');
        
        if(modalTitle) modalTitle.innerText = "Mis Avisos y Recordatorios";

        // Spinner de carga
        modalBody.innerHTML = '<div class="text-center p-4"><div class="spinner-border text-secondary" role="status"></div><p class="mt-2">Cargando...</p></div>';

        // Petición al controlador (Case 'NotificacionesUser')
        fetch('php/controlador.php?idopc=NotificacionesUser')
            .then(response => response.text())
            .then(html => {
                modalBody.innerHTML = html;
            })
            .catch(err => console.error(err));
    }

    // 2. Verificar contador para el globito rojo
    function verificarContador() {
        fetch('php/controlador.php?idopc=ContarNotificaciones')
            .then(response => response.text())
            .then(numero => {
                let num = parseInt(numero.trim());
                
                const badgePC = document.getElementById('badgePC');
                const badgeMovil = document.getElementById('badgeMovil');

                if (num > 0 && !isNaN(num)) {
                    if(badgePC) { badgePC.innerText = num; badgePC.style.display = 'inline-block'; }
                    if(badgeMovil) { badgeMovil.innerText = num; badgeMovil.style.display = 'inline-block'; }
                } else {
                    if(badgePC) badgePC.style.display = 'none';
                    if(badgeMovil) badgeMovil.style.display = 'none';
                }
            });
    }

    // Ejecutar al cargar la página
    document.addEventListener("DOMContentLoaded", function() {
        verificarContador();
    });
</script>
</body>

</html>