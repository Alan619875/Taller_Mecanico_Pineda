///////////////////////Funcion Buscar///////////////////////////
function buscar(idopc, iddiv, idform, con, idr, msg) {
  contenedor = seleccionardiv(iddiv);
  console.log(idopc, iddiv, idform, con, idr);
  //console.log(contenedor);    
  const xhr = new XMLHttpRequest();
  xhr.open("GET", "php/controlador.php?idopc=" + idopc + "&con=" + con + "&idr=" + idr + "&msg=" + msg);
  xhr.onreadystatechange = function () {
    if (xhr.readyState == 4 && xhr.status == 200) {

      contenedor.innerHTML = xhr.responseText
      console.log(xhr.responseText);
      window.scrollTo({
        top: 0,
        behavior: 'smooth' // Hace que el desplazamiento sea suave
      });
      mensajes(msg);




      //////////////switch para rellenar las tablas con las consultas y mostrar que los datos se eliminen sin nececidad de que se recargue la pagina/////////////
      switch (idopc) {
        case 7:
          inicializarDataTable('#TBClientes', 8, columnasClientes);
          break;

        case 4:
          inicializarDataTable('#TBClientes', 8, columnasClientes);
          break;

        case 'editar':
          inicializarDataTable('#TBClientes', 8, columnasClientes);
          break;


        case 'Asignacion':
          inicializarDataTable('#TBClientesAsignacion', 8, columnasAsignacion);
          break;

        case 9:
          inicializarDataTable('#TBVehiculos', 10, columnasVehiculos);
          break;

        case 'mTipoServicios':
          inicializarDataTable('#TSVehiculos', 'RllTServicio', columnasTipoServicio);
          break;

        case 'Tservicio':
          inicializarDataTable('#TSVehiculos', 'RllTServicio', columnasTipoServicio);
          break;

        case 'MServicios':
          inicializarDataTable('#TablaServicios', 'RllTServiciosCV', columnasServicios);
          break;

        case 'MPagos':
          inicializarDataTable('#TablaPagos', 'datospagos', columnasPagos);
          break;

        case 'MRecordarios':
          inicializarDataTable('#TablaRecordatorios', 'datosRecordatorios', columnasRecordatorios);
          break;

        case 'MRecordariosHistorial':
          inicializarDataTable('#TablaHistorialRecordatorios', 'datosHistorialRecordatorios', columnasHistorialRecordatorios);
          break;

        case 'GtaficaServicios':
          graficaProductos('GraficaS');
          break;
      }



    }
  }
  xhr.send(null)
}


function seleccionardiv(iddiv) {

  switch (iddiv) {
    case 1:
      contenedor = document.getElementById('contenedor');
      break;
    case 2:
      contenedor = document.getElementById('contenedor2');
      break;
    case 3:
      contenedor = document.getElementById('contenido2');
      break;
    case 4:
      contenedor = document.getElementById('contenidoMensaje')
      break;


  }
  return contenedor;
}

async function enviarDatosFormData(idopc, iddiv, idform, con, idr, msg) {
  contenedor = seleccionardiv(iddiv);
  form = document.getElementById(idform);

  const formData = new FormData(form);

  const response = await fetch('php/controlador.php?idopc=' + idopc + "&con=" + con + "&idr=" + idr + "&msg=" + msg, {
    method: 'POST',
    body: formData
  });

  const resultado = await response.text();
  console.log(resultado);

  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });

  if (resultado.includes("ERROR")) {
    // Manejo de Errores
    let mensaje_error = resultado.substring(resultado.indexOf(":") + 1).trim();

    Swal.fire({
      title: "¡Error!",
      html: mensaje_error,
      icon: "error",
      draggable: true
    });

    contenedor.innerHTML = `<div class="alert alert-danger text-center" role="alert">¡Operación Fallida! ${mensaje_error}</div>`;

  } else {

    mensajes(msg);

    $('#ModalUnificado').modal('hide');
    $('#ModalUsuario').modal('hide');
    $('.modal-backdrop').remove(); // Quita el fondo gris por si se queda pegado
    $('body').removeClass('modal-open').css('overflow', ''); // Devuelve el scroll a la página

    switch (msg) {
      case 1: // Cliente Guardado
      case 2: // Cliente Actualizado
        buscar(7, 1); 
        break;

      case 4: // Vehículo Registrado
        buscar(9, 1); 
        break;

      case 5: // Tipo Servicio Guardado
      case 6: // Tipo Servicio Actualizado
      case 7: 
        buscar('mTipoServicios', 1);
        break;

      case 8: // Servicio Guardado
      case 11: // Servicio Finalizado
      case 12: // Fotos Registradas
        buscar('MServicios', 1);
        break;

      case 9: // Pago Registrado
      case 10: // Pago Actualizado
        buscar('MPagos', 1);
        break;

      case 13: // Recordatorio Guardado
      case 14: // Recordatorios Enviados
        buscar('MRecordarios', 1);
        break;

      default:
        // Si es una operación que no requiere recargar tabla, mostramos el resultado
        contenedor.innerHTML = resultado;
        break;
    }
  }
}
function EnviarRecordatorios() {

  $.ajax({
    url: "Php/Ejemplo_Correo/cron_correos_recordatorios.php",
    type: "POST",
    success: function (respuesta) {

      // Si PHP responde con "ERROR:", mostramos la alerta de advertencia
      if (respuesta.includes("ERROR")) {

        msg = respuesta.replace("ERROR:", "").trim();

        Swal.fire({
          title: "Atención",
          text: msg,
          icon: "warning"
        });

      } else {
        // Si no hay error, mostramos la alerta de éxito (Case 14)
        mensajes(14);


      }
    }
  });
}
////////////////////////Funcion Para los Mensajes////////////////////

function mensajes(opcion) {
  switch (opcion) {

    case 1:

      Swal.fire({
        title: "Cliente Guardado",
        icon: "success",
        draggable: true
      });
      break;

    case 2:

      Swal.fire({
        title: "Cliente actualizado",
        icon: "success",
        draggable: true
      });
      break;


    case 4:
      Swal.fire({
        title: "Vehiculo Registrado",
        icon: "success",
        draggable: true
      });

      break;

    case 5:
      Swal.fire({
        title: "Servicio Registrado",
        icon: "success",
        draggable: true
      });

      break;

    case 6:

      Swal.fire({
        title: "Tipo de Servicio Actualizado",
        icon: "success",
        draggable: true
      });

      break;


    case 7:

      Swal.fire({
        title: "Tipo de Servicio ",
        icon: "success",
        draggable: true
      });

      break;

    case 8:

      Swal.fire({
        title: "Servicio Guardado ",
        icon: "success",
        draggable: true
      });

      break;


    case 9:

      Swal.fire({
        title: "Pago Registrado ",
        icon: "success",
        draggable: true
      });

      break;


    case 10:

      Swal.fire({
        title: "Pago Actualizado ",
        icon: "success",
        draggable: true
      });


    case 11:

      Swal.fire({
        title: "Servicio Finalizado",
        icon: "success",
        draggable: true
      });

      break;

    case 12:

      Swal.fire({
        title: "Imagenes Registradas",
        icon: "success",
        draggable: true
      });

      break;

    case 13:

      Swal.fire({
        title: "Recordatorio Registrado",
        icon: "success",
        draggable: true
      });

      break;

    case 14:

      Swal.fire({
        title: "Recordatorios Enviados",
        icon: "success",
        draggable: true
      });

      break;
  }





}


function inicializarDataTable(selector, idopc, columnas) {
  const ajaxUrl = 'php/controlador.php?idopc=' + idopc;  // Construir la URL usando el valor de idopc

  $(selector).DataTable({

    "ajax": {
      "url": ajaxUrl,
      "type": "POST",
      "dataSrc": "data"      // Ruta del array de datos dentro del JSON devuelto
    },
    "columns": columnas,       // Columnas específicas de la tabla
    "paging": true,
    "searching": true,
    "ordering": true,
    "info": true,
    "language": {
      "search": "Buscar:",
      "lengthMenu": "Mostrar _MENU_ registros por página",
      "zeroRecords": "No se encontraron registros",
      "info": "Mostrando página _PAGE_ de _PAGES_",
      "infoEmpty": "No hay registros disponibles",
      "infoFiltered": "(filtrado de _MAX_ registros totales)"
    }, "pageLength": 100,     // Establece la cantidad de registros a mostrar por página
    "lengthMenu": [[10, 25, 50, 100, 500, -1],
    [10, 25, 50, 100, 500, "Todo"]] // Opciones de longitud de página

  });
}

// Configuración de columnas para la tabla de Clientes
const columnasClientes = [
  { "data": "id_cliente" },
  { "data": "nombre" },
  { "data": "apellidos" },
  { "data": "telefono" },
  { "data": "email" },
  { "data": "nombre_usuario" },
  { "data": "contraseña" },
  { "data": "direccion" },
  // --- MENÚ UNIFICADO DE ACCIONES ---
  {
    "data": "id_cliente",
    "render": function (idr) {
      return `
        <div class="dropdown">
          <button class="btn btn-sm dropdown-toggle text-white" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #DC7317;">
            <i class="bi bi-gear-fill"></i> Opciones
          </button>
          <ul class="dropdown-menu shadow">
            
            <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#ModalUnificado"
                   onclick="cargarFormularioEnModal('editar', 'ModalUnificadoBody', ${idr}, 'Formclientes', 'Editar Cliente')">
                   <i class="bi bi-pencil-fill text-primary me-2"></i> Editar Datos
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#ModalUnificado"
                   onclick="cargarFormularioEnModal('Asignar', 'ModalUnificadoBody', ${idr}, 'FormVehiculos', 'Asignar Nuevo Vehículo')">
                   <i class="bi bi-car-front-fill text-success me-2"></i> Asignar Vehículo
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="javascript:buscar('HistorialAdmin', 1, 0, 0, ${idr}, 0)">
                  <i class="bi bi-folder2-open text-info me-2"></i> Historial
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>

            <li>
                <a class="dropdown-item text-danger fw-bold" href="javascript:confirmarEliminacion(4,1,'Formclientes','Delete',${idr})">
                   <i class="bi bi-trash-fill me-2"></i> Eliminar
                </a>
            </li>

          </ul>
        </div>
      `;
    }
  }
];

////////////////////Configuración de columnas para la tabla de Asigancion de Clientes con Vehiculos
const columnasAsignacion = [
  { "data": "id_cliente" },
  { "data": "nombre" },
  { "data": "apellidos" },
  { "data": "telefono" },
  { "data": "email" },
  { "data": "nombre_usuario" },
  { "data": "contraseña" },
  { "data": "direccion" },
  {
    "data": "id_cliente",
    "render": function (idr) {

      return `
        <div class="d-flex justify-content-center">
          <a  style="background-color: #5E3D36; width: 50px; border-radius:20px; text-align: center;" 
             href="#"
             data-bs-toggle="modal" 
             data-bs-target="#ModalUnificado"
             onclick="cargarFormularioEnModal('Asignar', 'ModalUnificadoBody', ${idr}, 'FormVehiculos', 'Asignar Nuevo Vehículo')"
             class=" fs-5" title="Asignar Vehículo"> 
             <i style="color: white;" class="bi bi-car-front-fill"></i>
          </a>
        </div>
      `;
    }


  },
  {
    "data": "id_cliente",
    "render": function (idr) {

      return `
        <div class="d-flex justify-content-center">
          <a style="background-color: red; width: 50px; border-radius:20px; text-align: center;" href="javascript:confirmarEliminacion(4,1,'Formclientes','Delete',${idr})" class="text-danger fs-5">
             <i style="color: white;" class="bi bi-trash"></i> 
          </a>
        </div>
      `;

    }
  }

];

/////////////////////////Configuración de columnas para la tabla de Vehiculos////////////////////////////
const columnasVehiculos = [
  { "data": "id_vehiculo" },
  { "data": "nombre_cliente" },
  { "data": "apellido_cliente" },
  { "data": "marca" },
  { "data": "modelo" },
  { "data": "año" },
  { "data": "placas" },
  { "data": "numero_serie" },
  { "data": "estado" },
  {
    "data": "id_vehiculo",
    "render": function (idr) {
      return `
        <div class="d-flex justify-content-center">
          <a style="background-color: #5E3D36; width: 50px; border-radius:20px; text-align: center;" 
             href="#"
             data-bs-toggle="modal" 
             data-bs-target="#ModalUnificado"
             onclick="cargarFormularioEnModal('AsignarServicio', 'ModalUnificadoBody', ${idr}, 'FormServicios', 'Registrar Nuevo Servicio')"
             class=" fs-5" title="Asignar Servicio">
              <i  style="color: white;" class="bi bi-wrench-adjustable"></i> 
          </a>
        </div>
      `;
    }
  },

  {
    "data": "id_vehiculo",
    "render": function (data) {
      return `
        <div class="d-flex justify-content-center">
          <a style="background-color: red; width: 50px; border-radius:20px; text-align: center;" href="javascript:confirmarEliminacion(${data})" 
             class="text-danger fs-5">
             <i style="color: white;" class="bi bi-trash"></i> 
          </a>
        </div>
      `;
    }
  }


];

/////////////////////////////Configuración de columnas para la tabla de Clientes////////////////////
const columnasTipoServicio = [
  { "data": "id_tipo_servicio" },
  { "data": "descripcion" },

  {
    "data": "id_tipo_servicio",
    "render": function (idr) {

      return `
        <div class="d-flex justify-content-center">
           <a style="background-color: #5E3D36; width: 50px; border-radius:20px; text-align: center;" 
              href="#"
              data-bs-toggle="modal" 
              data-bs-target="#ModalUnificado"
              onclick="cargarFormularioEnModal('editTipoS', 'ModalUnificadoBody', ${idr}, 'FormTipoServicios', 'Editar Tipo de Servicio')"
              class=" fs-5" title="Editar Tipo de Servicio">
             <i style="color: white;" class="bi bi-pencil-fill"></i>
          </a>
        </div>
      `;

    }


  },
  {
    "data": "id_tipo_servicio",
    "render": function (idr) {

      return `
        <div class="d-flex justify-content-center">
         <a style="background-color: red; width: 50px; border-radius:20px; text-align: center;" href="javascript:confirmarEliminacion('Tservicio',1,'','Delete',${idr})" 
             class="text-danger fs-5">
             <i style="color: white;" class="bi bi-trash"></i> 
          </a>
        </div>
      `;

    }
  }

];



/////////////////////////////Configuración de columnas para la tabla de SERVICIOS////////////////////
const columnasServicios = [
  //{ "data": "id_servicio" },
  //{ "data": "id_vehiculo" },
  { "data": "tipo_servicio" },
  { "data": "nombre_cliente" },
  { "data": "apellido_cliente" },
  { "data": "marca_modelo" },
  { "data": "placas" },
  { "data": "estado_vehiculo" },          /* Columna 8: Estado Vh. */
  { "data": "estado_pago" },
  { "data": "estado_servicio" },                /* Columna 9: Estado Pago */
  { "data": "fecha_servicio" },
  { "data": "costo_servicio" },

  // --- AQUÍ ESTÁ EL MENÚ UNIFICADO ---
  {
    "data": "id_servicio",
    "render": function (idr) {
      return `
        <div class="dropdown">
          <button class="btn btn-sm dropdown-toggle text-white" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #DC7317;">
            <i class="bi bi-gear-fill"></i> Opciones
          </button>
          <ul class="dropdown-menu shadow">
            
            <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#ModalUnificado"
                   onclick="cargarFormularioEnModal('AgregarRecordatorio', 'ModalUnificadoBody', ${idr}, 'FormRecordatorio', 'Asignar Recordatorio')">
                   <i class="bi bi-bell-fill text-warning me-2"></i> Recordatorio
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#ModalUnificado"
                   onclick="cargarFormularioEnModal('AgregarFotografia', 'ModalUnificadoBody', ${idr}, 'Formfotografia', 'Asignar Fotografia')">
                   <i class="bi bi-camera-fill text-secondary me-2"></i> Fotografía
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#ModalUnificado"
                   onclick="cargarFormularioEnModal('FinalizarServicio', 'ModalUnificadoBody', ${idr}, 'FormFinalizarServicio', 'Finalizar Servicio')">
                   <i class="bi bi-check-circle-fill text-success me-2"></i> Finalizar
                </a>
            </li>

            <li>
                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#ModalUnificado"
                   onclick="cargarFormularioEnModal('RealizarPago', 'ModalUnificadoBody', ${idr}, 'FormPagos', 'Registrar Pago')">
                   <i class="bi bi-cash-coin text-dark me-2"></i> Pagar
                </a>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
                <a class="dropdown-item" href="php/generar_reporte.php?idr=${idr}" target="_blank">
                   <i class="bi bi-file-pdf-fill text-danger me-2"></i> Reporte PDF
                </a>
            </li>

          </ul>
        </div>
      `;
    }
  }
];


/////////////////////////////Configuración de columnas para la tabla de Pagos////////////////////
const columnasPagos = [

  { "data": "id_pago" },

  // CLIENTE
  { "data": "nombre_cliente" },
  { "data": "apellido_cliente" },


  { "data": "marca" },
  { "data": "modelo" },
  { "data": "placas" },



  { "data": "fecha_servicio" },
  { "data": "costo_servicio" },


  { "data": "monto_pago" },
  { "data": "monto_faltante" },
  { "data": "estado_pago" },





  {
    "data": "id_pago",
    "render": function (idr) {


      return `
                <div class="d-flex justify-content-center">
                    <a style="background-color: #5E3D36; width: 50px; border-radius:20px; text-align: center;" 
           href="#" 
           data-bs-toggle="modal" 
           data-bs-target="#ModalUnificado" 
           onclick="cargarFormularioEnModal('VerPago', 'ModalUnificadoBody', ${idr}, 'FormPagos', 'Ver Detalle de Pago')" 
           class="fs-5" title="Ver Detalle de Pago">
           <i style="color: white;" class="bi bi-eye-fill"></i> 
        </a>
                </div>
            `;
    }
  },

  {
    "data": "id_pago",
    "render": function (idr) {


      return `
                <div class="d-flex justify-content-center">
                    <a style="background-color: red; width: 50px; border-radius:20px; text-align: center;" 
                        href="javascript:confirmarEliminacion('pago',1,'','Delete',${idr})" 
                        class="text-danger fs-5" title="Eliminar Pago">
                        <i style="color: white;" class="bi bi-trash"></i> 
                    </a>
                </div>
            `;
    }
  },


];


const columnasRecordatorios = [
  { "data": "id_recordatorio" },
  { "data": "fecha_recordatorio" },
  { "data": "tipo" },
  { "data": "prioridad" },
  { "data": "fecha_vencimiento" },
  { "data": "estatus" },
  { "data": "email" },
  { "data": "nombre_cliente" },          /* Columna 8: Estado Vh. */
  { "data": "descripcion_trabajo" },
  { "data": "marca" },                /* Columna 9: Estado Pago */
  { "data": "modelo" },
  { "data": "placas" },

 
];




const columnasHistorialRecordatorios = [
  { "data": "id_recordatorio" },
  { "data": "fecha_recordatorio" },
  { "data": "tipo" },
  { "data": "prioridad" },
  { "data": "fecha_vencimiento" },
  { "data": "estatus" },
  { "data": "email" },
  { "data": "nombre_cliente" },          /* Columna 8: Estado Vh. */
  { "data": "descripcion_trabajo" },
  { "data": "marca" },                /* Columna 9: Estado Pago */
  { "data": "modelo" },
  { "data": "placas" },

  {
    "data": "id_recordatorio",
    "render": function (idr) {
      return `
        <div class="d-flex justify-content-center">
          <a style="background-color: #DC7317; width: 50px; border-radius:20px; text-align: center;" 
             href="#"
             data-bs-toggle="modal" 
             data-bs-target="#ModalUnificado"
             onclick="cargarFormularioEnModal('AgregarRecordatorio', 'ModalUnificadoBody', ${idr}, 'FormRecordatorio', 'Asignar Recordatorio')"
             class="fs-5" title="Asignar Fotografia">
             <i style="color: white;" class="bi bi-bell-fill"></i>
          </a>
        </div>
      `;
    }
  },

 

];


// Simplificamos los parámetros, pasando solo lo necesario para la petición y la visualización.
function cargarFormularioEnModal(idopc, modalBodyId, idr, formId, modalTitle) {

  const contenedorModal = document.getElementById(modalBodyId);
  const tituloModal = document.getElementById('ModalUnificadoTitle'); // Usaremos un título dinámico

  // 1. Mostrar título dinámico
  if (tituloModal) {
    tituloModal.innerText = modalTitle;
  }

  // 2. Mostrar cargador
  contenedorModal.innerHTML = `
        <div class="text-center p-5">
            <div class="spinner-border text-secondary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="mt-2 text-muted">Cargando ${modalTitle}...</p>
        </div>
    `;

  // 3. Petición AJAX (Ahora usamos 'edit' como valor por defecto en 'con')
  const xhr = new XMLHttpRequest();
  // La clave es pasar idopc y el idr (registro)
  xhr.open("GET", "php/controlador.php?idopc=" + idopc + "&con=edit" + "&idr=" + idr);

  xhr.onreadystatechange = function () {
    if (xhr.readyState == 4 && xhr.status == 200) {
      contenedorModal.innerHTML = xhr.responseText;
    }
  }
  xhr.send(null);
}

/////////////////////////////// Funcion de ConfirmacionEliminacion////////////////////////////
function confirmarEliminacion(idopc, iddiv, idform, con, idr, msg) {
  const swalWithBootstrapButtons = Swal.mixin({
    customClass: {
      confirmButton: "btn btn-success",
      cancelButton: "btn btn-danger"
    },
    buttonsStyling: false
  });

  swalWithBootstrapButtons.fire({
    title: "¿Estás seguro de eliminar este registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Sí, eliminar",
    cancelButtonText: "Cancelar",
    reverseButtons: true
  }).then((result) => {
    if (result.isConfirmed) {
      buscar(idopc, iddiv, idform, con, idr, msg);
      swalWithBootstrapButtons.fire({
        title: "Eliminado",
        text: "El registro ha sido eliminado.",
        icon: "success"
      });
    } else if (result.dismiss === Swal.DismissReason.cancel) {
      swalWithBootstrapButtons.fire({
        title: "Cancelado",
        text: "El registro no fue eliminado.",
        icon: "error"
      });
    }
  });
}


//////////////////////////// Grafica///////////////////////////

function graficaProductos(idopc) {

  fetch('php/controlador.php?idopc=' + idopc)
    .then(response => response.json())
    .then(data => {



      const ctx = document.getElementById('myChart');

      new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: data.mes_servicio,
          datasets: [{
            label: '# of Votes',
            data: data.total_servicios,

            backgroundColor: [
              'rgba(255, 99, 132, 0.5)',
              'rgba(54, 162, 235, 0.5)',
              'rgba(255, 206, 86, 0.5)',
              'rgba(75, 192, 192, 0.5)',
              'rgba(153, 102, 255, 0.5)'
            ],

            borderWidth: 1
          }]
        },
        options: {
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });

    });


}

// JS/funciones.js

function enviarCambioPassword(pass) {

  var xhr = new XMLHttpRequest();

  // --- CORRECCIÓN AQUÍ ---
  // Apuntamos al controlador, no a operaciones directo.
  // Nota: 'php/' en minúscula si tu carpeta es minúscula, o 'Php/' si es mayúscula.
  // Basado en tu estructura parece ser 'php/'.
  var url = "php/controlador.php?idopc=ActualizarPassObligatorio&con=Update";

  xhr.open("POST", url, true);

  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {

      var res = xhr.responseText.trim();

      // Tu función PHP devuelve "Exito" (sin tilde), asegurate que coincida
      if (res.includes("Exito")) {
        Swal.fire({
          icon: 'success',
          title: '¡Contraseña Actualizada!',
          text: 'Seguridad restablecida. Bienvenido.',
          confirmButtonText: 'Continuar',
          confirmButtonColor: '#DC7317',
          allowOutsideClick: false
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = "panel_usuario.php";
          }
        });
      } else {
        Swal.fire('Error', 'No se pudo actualizar: ' + res, 'error');
      }
    }
  };

  var datos = "nueva_pass=" + encodeURIComponent(pass);
  xhr.send(datos);
}


// 1. Cargar la lista de notificaciones en el Modal
function cargarNotificaciones() {
    const modalBody = document.getElementById('ModalUsuarioBody');
    const modalTitle = document.getElementById('ModalUsuarioTitle');
    
    // Cambiar título
    if(modalTitle) modalTitle.innerText = "Mis Recordatorios";

    // Mostrar spinner cargando
    modalBody.innerHTML = '<div class="text-center p-3"><div class="spinner-border text-primary" role="status"></div><p>Cargando avisos...</p></div>';

    // Petición AJAX
    // Usamos idopc = 'MisNotificaciones' para identificarlo en el controlador
    fetch('php/controlador.php?idopc=MisNotificaciones&con=consultar')
        .then(response => response.text())
        .then(html => {
            modalBody.innerHTML = html;
            // Opcional: Al abrir, ocultamos el badge porque ya las vio
            verificarNotificaciones(); 
        })
        .catch(err => console.error(err));
}

// 2. Verificar si hay notificaciones (para el globito rojo)
function verificarNotificaciones() {
    // Esta función solo pide el NÚMERO de notificaciones pendientes
    fetch('php/controlador.php?idopc=ContarNotificaciones&con=consultar')
        .then(response => response.text())
        .then(numero => {
            let num = parseInt(numero.trim());
            
            // Elementos del badge
            let badgePC = document.getElementById('badgeNotificacionesPC');
            let badgeMovil = document.getElementById('badgeNotificacionesMovil');

            if (num > 0) {
                if(badgePC) {
                    badgePC.style.display = 'inline-block';
                    badgePC.innerText = num;
                }
                if(badgeMovil) {
                    badgeMovil.style.display = 'inline-block';
                    badgeMovil.innerText = num;
                }
            } else {
                if(badgePC) badgePC.style.display = 'none';
                if(badgeMovil) badgeMovil.style.display = 'none';
            }
        });
}

// Iniciar la verificación al cargar la página
document.addEventListener("DOMContentLoaded", function() {
    verificarNotificaciones();
});

