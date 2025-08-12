<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "lista_compras";
$puerto = 3307; // Tu puerto personalizado

$conexion = new mysqli($servidor, $usuario, $password, $bd, $puerto);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

mysqli_set_charset($conexion, "utf8");
?>