<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
  
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="js/login.js"></script>
    <link rel="stylesheet" href="../estilos/estilos.css">


    <style>
       
       
       
      
    </style>
</head>
<body>


  <div class="login-box text-center">
    <img height="200px" src="../img/logotaller.png" alt="">
    <form action="" method="POST">
      <div class="mb-3 text-start">
        <label for="usuario" class="form-label">Usuario</label>
        <input type="text" class="form-control" name="usuario" id="usuario">
      </div>
      <div class="mb-3 text-start">
        <label for="clave" class="form-label">Contraseña</label>
        <input type="password" class="form-control" name="password" id="password">
      </div>
      <button  type="button" onclick="validar_usuario();" class="btn btn-pineda w-100">Ingresar </button>
      
    </form>
    
    <p class="mt-3 text-muted" style="font-size: 14px;">© 2025 Pineda Servicio Automotriz. Todos los derechos reservados.</p>

     <div id="mensaje" class="alert d-none mt-3"></div>
    
  </div>


    

</body>
</html>
