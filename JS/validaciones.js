///////////////////////////////////Validaciones///////////////////////



//Validaciones de Clientes
function ValidarClientes(idopc, iddiv, idform, con, idr, msg) {

  $("#Formclientes").validate({

    rules: {
      nombre: {
        required: true,
        minlength: 5
      },

      apellidos: {
        required: true,
        minlength: 5
      },

      telefono: {
        required: true,
        number: true,
        minlength: 10,
        maxlength: 10

      },

      correo: {
        required: true,
        email: true
      },


      contra: {
        required: true,
        minlength: 4,
        maxlength: 16
      },
      confirmarcontra: {
        required: true,
        equalTo: "#contra"
      },

      direccion: {
        required: true,
        minlength: 10,
        maxlength: 70
      }

    },

    messages: {
      nombre: {
        required: "Introduzca su nombre",
        minlength: "Introducir minimo 5 caracteres"
      },

      apellidos: {
        required: "Introduce tu ApellidoPaterno",
        minlength: "Introduzca minimo 5 caracteres"
      },

      telefono: {
        required: "Introduce tu número de teléfono",
        minlength: "Debe tener exactamente 10 dígitos",
        maxlength: "Solo se permiten 10 dígitos",
        number: "Solo se permiten numeros",

      },

      correo: {
        required: "Introduzca su correo",
        minlength: "Introduzca correo valido",
        email: "Favor de verificar hace falta @"
      },
      contra: {
        required: "Introduze tu contraseña",
        minlength: "Introduce minimo 4 caracteres",
        maxlength: "Solo se permiten 16 digitos"
      },

      confirmarcontra: {
        required: "Confirma tu contraseña",
        equalTo: "Favor de verificar las contraseñas no conciden"
      },
      direccion: {
        required: "Introduzca una direccion",
        minlength: "Introduce minimo 10 caracteres",
        maxlength: "Solo se permiten 70 caracteres",

      }

    },
    submitHandler: function () {
      enviarDatosFormData(idopc, iddiv, idform, con, idr, msg);

    }

  });
};



//Validaciones de tipo de Servicios
function ValidarVehiculos(idopc, iddiv, idform, con, idr, msg) {

  $("#FormTipoServicios").validate({

    rules: {
      DescripcionS: {
        required: true,
        minlength: 5,

      }
    },

    messages: {
      DescripcionS: {
        required: "Introduzca una descripcion",
        minlength: "Introducir minimo 10 caracteres"
      }


    },
    submitHandler: function () {
      enviarDatosFormData(idopc, iddiv, idform, con, idr, msg);

    }

  });
};

//Validaciones de tipo de Servicios
function ValidarFinalizacion(idopc, iddiv, idform, con, idr, msg) {

  $("#FormFinalizarServicio").validate({

    rules: {
      EstadoServicio: {
        required: true

      }
    },

    messages: {
      EstadoServicio: {
        required: "Selecciona el estado"
      }


    },
    submitHandler: function () {
      enviarDatosFormData(idopc, iddiv, idform, con, idr, msg);

    }

  });
};


//Validaciones de asigancion de vehiculos 
function ValidarAsignacionV(idopc, iddiv, idform, con, idr, msg) {

  $("#FormVehiculos").validate({

    rules: {
      nombre_C: {
        required: true,
        minlength: 5
      },

      marca: {
        required: true,
        minlength: 5
      },

      modelo: {
        required: true,
        minlength: 5

      },

      año: {
        required: true,
        minlength: 4
      },

      placas: {
        required: true,
        minlength: 10,
        maxlength: 10
      },


      num_serie: {
        required: true,
        minlength: 10,
        maxlength: 10
      }

    },

    messages: {
      nombre_C: {
        required: "Introduzca su nombre",
        minlength: "Introducir minimo 5 caracteres"
      },

      marca: {
        required: "Introduce una marca",
        minlength: "Introduzca minimo 5 caracteres"
      },

      modelo: {
        required: "Introduce un modelo",
        minlength: "Introduzca minimo 5 caracteres",


      },

      año: {
        required: "Introduzca un año",
        minlength: "Introduzca minimo 4 caracteres",

      },
      placas: {
        required: "Introduzca los digitos",
        minlength: "Introduce minimo 10 caracteres",
        maxlength: "Solo se permiten 10 digitos"
      },


      num_serie: {
        required: "Introduzca el numero de serie",
        minlength: "Introduce minimo 10 caracteres",
        maxlength: "Solo se permiten 10 caracteres",

      }

    },
    submitHandler: function () {
      enviarDatosFormData(idopc, iddiv, idform, con, idr, msg);

    }

  });
};





//Validaciones de Servicios
function ValidarServicio(idopc, iddiv, idform, con, idr, msg) {

  $("#FormServicios").validate({

    rules: {
      FechaS: {
        required: true
      },

      TipodeServicio: {
        required: true
      },

      descripcion: {
        required: true,
        minlength: 5

      },

      FechaPxS: {
        required: true
      },

      KilometrajePxF: {
        required: true,
        number: true,
        minlength: 2,
        maxlength: 6
      },

      kilometraje: {
        required: true,
        number: true,
        minlength: 2,
        maxlength: 6
      },


      Precio: {
        required: true,
        number: true,
        minlength: 2,
        maxlength: 5
      }

    },

    messages: {
      FechaS: {
        required: "Selecciona Una Fecha"
      },

      TipodeServicio: {
        required: "Selecciona el tipo de servicio"
      },

      descripcion: {
        required: "Introduce una descripcion",
        minlength: "Introduzca minimo 5 caracteres",
      },

      FechaPxS: {
        required: "Selecciona una Fecha"

      },

      KilometrajePxF:{

        required: "Introduzca el kilometraje",
        number: "Solo se permiten Numeros",
        minlength: "Introduce minimo 2 caracteres",
        maxlength: "Solo se permiten 6 digitos"
      
      },

      kilometraje: {
        required: "Introduzca el kilometraje",
        number: "Solo se permite numeros",
        minlength: "Introduce minimo 2 caracteres",
        maxlength: "Solo se permiten 6 digitos"
      },


      Precio: {
        required: "Introduzca el Precio",
        number: "Solo se permiten numeros",
        minlength: "Introduce minimo 2 caracteres",
        maxlength: "Solo se permiten 5 caracteres",

      }

    },
    submitHandler: function () {
      enviarDatosFormData(idopc, iddiv, idform, con, idr, msg);

    }

  });
};



//Validaciones de Servicios
function ValidarPagos(idopc, iddiv, idform, con, idr, msg) {

  $("#FormPagos").validate({

    rules: {
      monto: {
        required: true,
        number: true
      },

      monto_faltante: {
        required: true,
        number: true
      },

      fecha_pago: {
        required: true
      },

      estado_pago: {
        required: true
      }

    },

    messages: {
      monto: {
        required: "Ingresa una cantidad",
        number: "Solo se permiten numeros" 
      },

      monto_faltante: {
        required: "Ingresa una cantidad",
        number: "Solo se permiten numeros"
      },

      fecha_pago: {
        required: "Selecciona una fecha"
      },

      estado_pago: {
        required: "Selecciona un estado de pago"

      }
    },
    submitHandler: function () {
      enviarDatosFormData(idopc, iddiv, idform, con, idr, msg);

    }

  });
};



function ValidarFotografia(idopc, iddiv, idform, con, idr, msg) {
// Inicializar la validación
   $("#Formfotografia").validate({
        rules: {
            // CAMPO TEXTO DAÑADA
            descripcion_foto_break: {
                required: true,
                minlength: 4,
                maxlength: 50
            },
            // CAMPO FOTO DAÑADA
            "imagen_archivo_break[]": {
                required: true,
                extension: "jpg|jpeg|png|gif"
            },

            // CAMPO TEXTO NUEVA
            descripcion_foto_new: {
                required: true,
                minlength: 4,
                maxlength: 50
            },
            // CAMPO FOTO NUEVA
            "imagen_archivo_new[]": {
                required: true,
                extension: "jpg|jpeg|png|gif"
            }
        },

        messages: {
            descripcion_foto_break: {
                required: "Ingresa una descripción de la falla",
                minlength: "Mínimo 4 caracteres",
                maxlength: "Máximo 50 caracteres"
            },
            "imagen_archivo_break[]": {
                required: "Debes subir al menos una foto dañada",
                extension: "ERROR: Solo se aceptan imágenes (JPG, PNG, GIF)",
                accept: "ERROR: Solo se aceptan imágenes (JPG, PNG, GIF)" // <--- AGREGUÉ ESTA LÍNEA PA
            },

            descripcion_foto_new: {
                required: "Ingresa una descripción",
                minlength: "Mínimo 4 caracteres",
                maxlength: "Máximo 50 caracteres"
            },
            "imagen_archivo_new[]": {
                required: "Debes subir al menos una foto nueva",
                extension: "ERROR: Solo se aceptan imágenes (JPG, PNG, GIF)",
                accept: "ERROR: Solo se aceptan imágenes (JPG, PNG, GIF)" // <--- AGREGUÉ ESTA LÍNEA PA
            }
        },

        submitHandler: function () {
            // Si todo es válido, se ejecuta tu función de envío
            enviarDatosFormData(idopc, iddiv, idform, con, idr, msg);
        }
    });
    
   
};




function ValidaRecordatorio(idopc, iddiv, idform, con, idr, msg) {
// Inicializar la validación
   $("#FormRecordatorio").validate({
        rules: {
            // CAMPO TEXTO DAÑADA
            FechaRecord: {
                required: true,
                minlength: 4
            },
            // CAMPO FOTO DAÑADA
            FechaVencimi: {
                required: true
            },

            // CAMPO TEXTO NUEVA
            Tipo: {
                required: true,
                minlength: 2,
                maxlength: 50
            },
            // CAMPO FOTO NUEVA
            Prioridad: {
                required: true,
          
            }
        },

        messages: {
            FechaRecord: {
                required: "Selecciona una fecha"
            },
            FechaVencimi: {
                required: "Selecciona una fecha",
                
            },

            Tipo: {
                required: "Ingresa una descripción",
                minlength: "Mínimo 2 caracteres",
                maxlength: "Máximo 50 caracteres"
            },
            Prioridad: {
                required: "Selecciona la prioridad"
            }
        },

        submitHandler: function () {
            // Si todo es válido, se ejecuta tu función de envío
            enviarDatosFormData(idopc, iddiv, idform, con, idr, msg);
        }
    });
    
   
};



// En JS/validaciones.js

function ValidarCambioPass() {

  // Regla personalizada: Prohibir "1234"
  $.validator.addMethod("noEsDefault", function(value, element) {
    return value !== "1234";
  }, "Por seguridad, no puedes volver a usar la contraseña por defecto.");

  $("#formCambioPass").validate({
    rules: {
      nueva_pass: {
        required: true,
        minlength: 4,
        maxlength: 16,
        noEsDefault: true
      },
      confirmar_pass: {
        required: true,
        equalTo: "#nueva_pass" 
      }
    },
    messages: {
      nueva_pass: {
        required: "Escribe tu nueva contraseña",
        minlength: "Mínimo 4 caracteres",
        maxlength: "Máximo 16 caracteres"
      },
      confirmar_pass: {
        required: "Confirma la contraseña",
        equalTo: "Las contraseñas no coinciden"
      }
    },
    errorElement: 'span',
    errorClass: 'text-danger small', 
    
    // SI PASA LA VALIDACIÓN, SALTA A FUNCIONES.JS
    submitHandler: function(form) {
      // Obtenemos el valor limpio
      var nuevaPass = $("#nueva_pass").val();
      
      // LLAMAMOS A LA FUNCIÓN EN EL OTRO ARCHIVO
      enviarCambioPassword(nuevaPass); 
    }
  });
};







