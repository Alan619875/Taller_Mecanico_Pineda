function validar_usuario() {
    let usuario = $("#usuario").val();
    let password = $("#password").val();

    let parametros = {
        "usuario": usuario,
        "password": password
    };

    console.log(parametros);

    $.ajax({
        type: "POST",
        url: "validarLogin.php",
        data: parametros,
        dataType: "json",
        success: function (response) {
            console.log(response.mensaje);

            const msg = $("#mensaje");
            msg.removeClass("d-none alert-success alert-danger");

            // --- CASO ADMINISTRADOR ---
            if (response.success && response.tipo == "Administrador") {
                msg.addClass("alert-success").text(response.mensaje);
                setTimeout(() => window.location.href = "../panel_admin.php", 1000);
            } 
            
            // --- CASO CLIENTE ---
            else if (response.success && response.tipo == "Cliente") {
                msg.addClass("alert-success").text(response.mensaje);
                
                // Verificamos si debe cambiar la contraseña
                if (response.cambiar_password) {
                    // Redirige con la variable 'reset=true'
                    setTimeout(() => window.location.href = "../panel_usuario.php?reset=true", 1000);
                } else {
                    // Redirige normal
                    setTimeout(() => window.location.href = "../panel_usuario.php", 1000);
                }
            } 
            
            // --- ERROR ---
            else {
                msg.addClass("alert-danger").text(response.mensaje);
            }
        },
        error: function() {
            alert("Error en la comunicación con el servidor");
        }
    });
}