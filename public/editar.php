<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['mensaje'] = 'El identificador del producto no es válido o no existe.';
    $_SESSION['tipo_mensaje'] = 'danger';
    header('Location: ../index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$producto = $stmt->fetch();

if (!$producto) {
    $_SESSION['mensaje'] = "No se encontró el producto con ID #{$id} para editar.";
    $_SESSION['tipo_mensaje'] = 'warning';
    header('Location: ../index.php');
    exit;
}

$errores = [];
$datos = [
    'nombre'              => $producto['nombre'],
    'descripcion'         => $producto['descripcion'] ?? '',
    'precio'              => (string)$producto['precio'],
    'cantidad_disponible' => (string)$producto['cantidad_disponible'],
    'categoria'           => $producto['categoria'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre']              = trim($_POST['nombre'] ?? '');
    $datos['descripcion']         = trim($_POST['descripcion'] ?? '');
    $datos['precio']              = trim($_POST['precio'] ?? '');
    $datos['cantidad_disponible'] = trim($_POST['cantidad_disponible'] ?? '');
    $datos['categoria']           = trim($_POST['categoria'] ?? '');

    if ($datos['nombre'] === '') {
        $errores[] = 'El nombre del producto es obligatorio.';
    } elseif (mb_strlen($datos['nombre']) > 120) {
        $errores[] = 'El nombre no puede superar los 120 caracteres.';
    }

    if ($datos['categoria'] === '') {
        $errores[] = 'La categoría es obligatoria.';
    } elseif (mb_strlen($datos['categoria']) > 80) {
        $errores[] = 'La categoría no puede superar los 80 caracteres.';
    }

    if ($datos['precio'] === '' || !is_numeric($datos['precio'])) {
        $errores[] = 'Ingresa un precio válido.';
    } elseif ((float)$datos['precio'] < 0) {
        $errores[] = 'El precio no puede ser negativo.';
    }

    if ($datos['cantidad_disponible'] === '' || filter_var($datos['cantidad_disponible'], FILTER_VALIDATE_INT) === false) {
        $errores[] = 'Ingresa una cantidad disponible entera válida.';
    } elseif ((int)$datos['cantidad_disponible'] < 0) {
        $errores[] = 'La cantidad disponible no puede ser negativa.';
    }

    if (empty($errores)) {
        try {
            $sql = "UPDATE productos
                    SET nombre = :nombre,
                        descripcion = :descripcion,
                        precio = :precio,
                        cantidad_disponible = :cantidad_disponible,
                        categoria = :categoria
                    WHERE id = :id";
            $update = $pdo->prepare($sql);
            $update->execute([
                ':nombre'              => $datos['nombre'],
                ':descripcion'         => $datos['descripcion'] !== '' ? $datos['descripcion'] : null,
                ':precio'              => number_format((float)$datos['precio'], 2, '.', ''),
                ':cantidad_disponible' => (int)$datos['cantidad_disponible'],
                ':categoria'           => $datos['categoria'],
                ':id'                  => $id,
            ]);

            $_SESSION['mensaje'] = 'Producto actualizado correctamente.';
            $_SESSION['tipo_mensaje'] = 'success';
            header('Location: ../index.php');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo actualizar el producto en la base de datos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Tienda CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="assets/js/estilos.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">Tienda CRUD</a>
        <a class="btn btn-outline-light btn-sm" href="../index.php">Volver al listado</a>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h1 class="h5 mb-0">Editar producto #<?= (int)$id ?></h1>
                </div>
                <div class="card-body">
                    <?php if (!empty($errores)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errores as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="editar.php?id=<?= (int)$id ?>" id="formdProducto" novalidate>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                   value="<?= htmlspecialchars($datos['nombre']) ?>" required maxlength="120">
                        </div>

                        <div class="mb-3">
                            <label for="categoria" class="form-label">Categoría *</label>
                            <input type="text" class="form-control" id="categoria" name="categoria"
                                   value="<?= htmlspecialchars($datos['categoria']) ?>" required maxlength="80">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="precio" class="form-label">Precio *</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio"
                                       value="<?= htmlspecialchars($datos['precio']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cantidad_disponible" class="form-label">Cantidad disponible *</label>
                                <input type="number" step="1" min="0" class="form-control" id="cantidad_disponible" name="cantidad_disponible"
                                       value="<?= htmlspecialchars($datos['cantidad_disponible']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($datos['descripcion']) ?></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="../index.php" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-warning">Guardar cambios</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/validaciones.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>