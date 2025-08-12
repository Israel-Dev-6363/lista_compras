<?php
include 'config.php';

$sql = "SELECT * FROM productos ORDER BY id DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Compras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container mt-4">
        <div style="position: fixed; top: 50px; left: 90px; z-index: 1000; background: red; color: white; padding: 10px; border-radius: 10px;">
        <a href="index.php" style="color: white; text-decoration: none;">Logo</a>
    </div>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4 title-custom">Mi Lista de Compras</h1>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3>Productos</h3>
                    <a href="agregar.php" class="btn btn-success btn-lg">
                        <i class="fas fa-plus"></i> Agregar Producto
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($resultado->num_rows > 0): ?>
                                <?php while($fila = $resultado->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $fila['id']; ?></td>
                                    <td><?php echo $fila['nombre']; ?></td>
                                    <td><?php echo $fila['cantidad']; ?></td>
                                    <td>
                                        <?php
                                        $clase = '';
                                        switch($fila['estado']) {
                                            case 'Faltante':
                                                $clase = 'badge bg-warning';
                                                break;
                                            case 'Comprado':
                                                $clase = 'badge bg-success';
                                                break;
                                            case 'No se encontró':
                                                $clase = 'badge bg-danger';
                                                break;
                                        }
                                        ?>
                                        <span class="<?php echo $clase; ?>"><?php echo $fila['estado']; ?></span>
                                    </td>
                                    <td>
                                        <a href="editar.php?id=<?php echo $fila['id']; ?>" class="btn btn-primary btn-sm">
                                            Editar
                                        </a>
                                        <a href="eliminar.php?id=<?php echo $fila['id']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                            Eliminar
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No hay productos en la lista</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0">© Todos los derechos reservados por Diego Israel Garcia Chen</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>