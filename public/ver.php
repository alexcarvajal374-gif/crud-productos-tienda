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
    $_SESSION['mensaje'] = "No se encontró ningún producto con el ID #{$id}.";
    $_SESSION['tipo_mensaje'] = 'warning';
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Producto - Tienda CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/js/estilos.css">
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
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h1 class="h5 mb-0">Detalle del producto #<?= (int)$producto['id'] ?></h1>
                    <span class="badge bg-dark"><?= htmlspecialchars($producto['categoria']) ?></span>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Nombre</dt>
                        <dd class="col-sm-8 fw-semibold"><?= htmlspecialchars($producto['nombre']) ?></dd>

                        <dt class="col-sm-4">Categoría</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($producto['categoria']) ?></dd>

                        <dt class="col-sm-4">Precio</dt>
                        <dd class="col-sm-8">$<?= number_format((float)$producto['precio'], 2) ?></dd>

                        <dt class="col-sm-4">Cantidad disponible</dt>
                        <dd class="col-sm-8"><?= (int)$producto['cantidad_disponible'] ?></dd>

                        <dt class="col-sm-4">Descripción</dt>
                        <dd class="col-sm-8"><?= nl2br(htmlspecialchars($producto['descripcion'] ?? 'Sin descripción')) ?></dd>

                        <dt class="col-sm-4">Registrado</dt>
                        <dd class="col-sm-8"><?= htmlspecialchars($producto['creado_en']) ?></dd>
                    </dl>
                </div>
                <div class="card-footer bg-white d-flex justify-content-end gap-2">
                    <a href="../index.php" class="btn btn-secondary">Volver</a>
                    <a href="editar.php?id=<?= (int)$producto['id'] ?>" class="btn btn-warning">Editar</a>
                    <button type="button"
                            class="btn btn-danger btn-eliminar"
                            data-url="eliminar.php?id=<?= (int)$producto['id'] ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEliminar">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                ¿Seguro que deseas eliminar el producto <strong><?= htmlspecialchars($producto['nombre']) ?></strong>? Esta acción no se puede deshacer.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="btnConfirmarEliminar" class="btn btn-danger">Sí, eliminar</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const btnConfirmar = document.getElementById('btnConfirmarEliminar');
    document.querySelectorAll('.btn-eliminar').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (btnConfirmar) {
                btnConfirmar.href = btn.getAttribute('data-url');
            }
        });
    });
});
</script>
</body>
</html>