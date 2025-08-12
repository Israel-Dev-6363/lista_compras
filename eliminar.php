<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "DELETE FROM productos WHERE id = $id";
    
    if ($conexion->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error al eliminar el producto: " . $conexion->error;
    }
} else {
    header("Location: index.php");
}
?>