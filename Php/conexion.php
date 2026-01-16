<?php
class OperacionesBd {
    private $servidor = "localhost";
    private $bd = "taller_mecanico_pineda";
    private $usuario = "root";
    private $password = ""; // Contraseña directa

    public function conexion() {
        // Asegurar que la contraseña es un string puro (sin objetos)
        $password = strval($this->password);

        // Conectar a MySQL
        $conexion = mysqli_connect($this->servidor, $this->usuario, $password, $this->bd);

        // Verificar errores en la conexión
        if (!$conexion) {
            die("Error en la conexión: " . mysqli_connect_error());
        }

        //echo "Conexión exitosa desde la clase";
        return $conexion;
    }

// Prueba la clase
//$bd = new OperacionesBd();
//$bd->conexion();



public function guardardatos($sql){
$obj=new OperacionesBd;
$conexion=$obj->conexion();


mysqli_query($conexion,$sql);

}


public function mostrardatos($sql){
$obj=new OperacionesBd;
$conexion=$obj->conexion();

$resultado=mysqli_query($conexion,$sql);

return mysqli_fetch_all($resultado,MYSQLI_ASSOC);

}
	

public function eliminardatos($sql){
$obj=new OperacionesBd;
$conexion=$obj->conexion();

mysqli_query($conexion,$sql);

	}

public function actualizadatos($sql){
$obj=new OperacionesBd;
$conexion=$obj->conexion();

mysqli_query($conexion,$sql);

}


public function consultardatos($sql) {
    $conexion = $this->conexion();
    $resultado = mysqli_query($conexion, $sql);
    if ($resultado) {
        return $resultado;
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conexion);
        return false;
    }
}

public function vistas(){
	include('vistas.php');
}

public function operaciones_bd(){
	include('operaciones.php');
}


}

