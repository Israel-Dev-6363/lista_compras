<?php
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

if ($_POST) {
    $nombre = $_POST['nombre'];
    $cantidad = $_POST['cantidad'];
    $estado = $_POST['estado'];
    
    if (!empty($nombre) && !empty($cantidad) && !empty($estado)) {
        $sql = "UPDATE productos SET nombre='$nombre', cantidad='$cantidad', estado='$estado' WHERE id=$id";
        
        if ($conexion->query($sql) === TRUE) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Error al actualizar el producto";
        }
    } else {
        $error = "Todos los campos son obligatorios";
    }
}

$sql = "SELECT * FROM productos WHERE id = $id";
$resultado = $conexion->query($sql);
$producto = $resultado->fetch_assoc();

if (!$producto) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h3 class="text-center mb-0">Editar Producto</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre del Producto:</label>
                                <input type="text" class="form-control form-control-lg" id="nombre" name="nombre" value="<?php echo $producto['nombre']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="cantidad" class="form-label">Cantidad:</label>
                                <input type="number" class="form-control form-control-lg" id="cantidad" name="cantidad" value="<?php echo $producto['cantidad']; ?>" min="1" required>
                            </div>

                            <div class="mb-3">
                                <label for="estado" class="form-label">Estado:</label>
                                <select class="form-select form-select-lg" id="estado" name="estado" required>
                                    <option value="">Seleccionar estado</option>
                                    <option value="Faltante" <?php echo ($producto['estado'] == 'Faltante') ? 'selected' : ''; ?>>Faltante</option>
                                    <option value="Comprado" <?php echo ($producto['estado'] == 'Comprado') ? 'selected' : ''; ?>>Comprado</option>
                                    <option value="No se encontró" <?php echo ($producto['estado'] == 'No se encontró') ? 'selected' : ''; ?>>No se encontró</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Actualizar Producto</button>
                                <a href="index.php" class="btn btn-secondary btn-lg">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">© Todos los derechos reservados por Diego Israel Garcia Chen</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>