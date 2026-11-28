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

try {
    $stmt = $pdo->prepare("DELETE FROM productos WHERE id = :id");
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['mensaje'] = 'Producto eliminado correctamente.';
        $_SESSION['tipo_mensaje'] = 'success';
    } else {
        $_SESSION['mensaje'] = "No se encontró el producto con ID #{$id} para eliminar.";
        $_SESSION['tipo_mensaje'] = 'warning';
    }
} catch (PDOException $e) {
    $_SESSION['mensaje'] = 'No se pudo eliminar el producto de la base de datos.';
    $_SESSION['tipo_mensaje'] = 'danger';
}

header('Location: ../index.php');
exit;