<?php
$servidor = "localhost";
$bd = "taller_mecanico_pineda2";
$usuario = "root";
$password = "Lineas_2024@";


$conn = mysqli_connect($servidor, $usuario, $password, $bd);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>