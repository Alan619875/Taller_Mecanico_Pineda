<?php
session_start();
include '../Php/conexion.php';
$objeto = new OperacionesBd();

$response = ['success' => false, 'mensaje' => '', 'tipo' => '', 'cambiar_password' => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['usuario']; // Recibe ID Cliente o Usuario Admin
    $password = $_POST['password'];

    if ($user && $password) {

        // ---------------------------------------------------------
        // 1. VERIFICACIÓN DE CLIENTE (Busca por ID)
        // ---------------------------------------------------------
        $sql = "SELECT * FROM cliente WHERE id_cliente = '$user' AND contraseña = '$password'";
        $resultado = $objeto->consultardatos($sql);

        if (mysqli_num_rows($resultado) > 0) {
            $usuario = mysqli_fetch_assoc($resultado);
            
            // Guardar datos en sesión
            $_SESSION['usuario'] = $usuario['nombre_usuario'];
            $_SESSION['nombreCompleto'] = $usuario['nombre'];
            $_SESSION['id_cliente'] = $usuario['id_cliente'];
            $_SESSION['nombre_cliente'] = $usuario['nombre'];
            $_SESSION['apellidos_cliente'] = $usuario['apellidos'];
            $_SESSION['tipo_usuario'] = 'Cliente';

            $response['success'] = true;
            $response['tipo'] = 'Cliente';

            // --- LÓGICA DE CONTRASEÑA POR DEFECTO ---
            if ($password === "1234") {
                $response['cambiar_password'] = true; // ACTIVAR BANDERA
                $response['mensaje'] = "Bienvenido. Por seguridad, debes actualizar tu contraseña.";
            } else {
                $response['cambiar_password'] = false;
                $response['mensaje'] = "Login correcto como Cliente";
            }
            // ----------------------------------------

        } else {
            // ---------------------------------------------------------
            // 2. VERIFICACIÓN DE ADMINISTRADOR (Busca por Usuario)
            // ---------------------------------------------------------
            $sql = "SELECT * FROM administrador WHERE nombre_usuario = '$user' AND contraseña = '$password'";
            $resultado = $objeto->consultardatos($sql);

            if (mysqli_num_rows($resultado) > 0) {
                $usuario = mysqli_fetch_assoc($resultado);
                
                $_SESSION['nombre'] = $usuario['nombre']; 
                $_SESSION['nombre_usuario'] = $usuario['nombre_usuario']; 
                $_SESSION['tipo_usuario'] = 'Administrador';

                $response['success'] = true;
                $response['tipo'] = 'Administrador';
                $response['mensaje'] = "Login correcto como Administrador";
            } else {
                $response['mensaje'] = 'Datos incorrectos (ID/Usuario o Contraseña)';
            }
        }
    } else {
        $response['mensaje'] = 'Complete todos los campos';
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>