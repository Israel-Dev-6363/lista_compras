<?php
include 'config.php';

if ($_POST) {
    $nombre = $_POST['nombre'];
    $cantidad = $_POST['cantidad'];
    $estado = $_POST['estado'];
    
    if (!empty($nombre) && !empty($cantidad) && !empty($estado)) {
        $sql = "INSERT INTO productos (nombre, cantidad, estado) VALUES ('$nombre', '$cantidad', '$estado')";
        
        if ($conexion->query($sql) === TRUE) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Error al agregar el producto";
        }
    } else {
        $error = "Todos los campos son obligatorios";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-header bg-success text-white">
                        <h3 class="text-center mb-0">Agregar Nuevo Producto</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre del Producto:</label>
                                <input type="text" class="form-control form-control-lg" id="nombre" name="nombre" required>
                            </div>

                            <div class="mb-3">
                                <label for="cantidad" class="form-label">Cantidad:</label>
                                <input type="number" class="form-control form-control-lg" id="cantidad" name="cantidad" min="1" required>
                            </div>

                            <div class="mb-3">
                                <label for="estado" class="form-label">Estado:</label>
                                <select class="form-select form-select-lg" id="estado" name="estado" required>
                                    <option value="">Seleccionar estado</option>
                                    <option value="Faltante">Faltante</option>
                                    <option value="Comprado">Comprado</option>
                                    <option value="No se encontró">No se encontró</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">Agregar Producto</button>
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