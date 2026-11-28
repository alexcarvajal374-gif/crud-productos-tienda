<?php
session_start();
require_once __DIR__ . '/config/conexion.php';

$mensaje = $_SESSION['mensaje'] ?? null;
$tipoMensaje = $_SESSION['tipo_mensaje'] ?? 'success';
unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);

$buscar = trim($_GET['buscar'] ?? '');
$categoria = trim($_GET['categoria'] ?? '');
$vista = $_GET['vista'] ?? '';

if ($vista === 'inicio') {
    unset($_SESSION['panel_activo']);
} elseif ($vista === 'panel' || $buscar !== '' || $categoria !== '' || $mensaje !== null || isset($_GET['buscar'])) {
    $_SESSION['panel_activo'] = true;
}

$mostrarPanelInicial = !empty($_SESSION['panel_activo']);

$catStmt = $pdo->query("SELECT DISTINCT categoria FROM productos WHERE categoria <> '' ORDER BY categoria ASC");
$categorias = $catStmt->fetchAll(PDO::FETCH_COLUMN);

$sql = "SELECT id, nombre, descripcion, precio, cantidad_disponible, categoria, creado_en FROM productos WHERE 1=1";
$params = [];

if ($buscar !== '') {
    $sql .= " AND (nombre LIKE ? OR descripcion LIKE ? OR categoria LIKE ?)";
    $termino = '%' . $buscar . '%';
    $params[] = $termino;
    $params[] = $termino;
    $params[] = $termino;
}

if ($categoria !== '') {
    $sql .= " AND categoria = ?";
    $params[] = $categoria;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();
$totalProductos = count($productos);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos - Tienda CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/js/estilos.css">
    <style>
        /* Fondo animado con degradado en movimiento */
        .pantalla-inicial {
            min-height: 75vh;
            background: linear-gradient(-45deg, #0b132b, #1c2541, #1d3557, #0f172a);
            background-size: 400% 400%;
            animation: gradienteMovimiento 12s ease infinite;
            color: #ffffff;
            border-radius: 18px;
            position: relative;
            overflow: hidden;
        }

        @keyframes gradienteMovimiento {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Esfera decorativa flotante */
        .pantalla-inicial::before {
            content: '';
            position: absolute;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.18) 0%, transparent 70%);
            top: -80px;
            right: -60px;
            border-radius: 50%;
            animation: flotar 6s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes flotar {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(25px) scale(1.08); }
        }

        /* Animación de aparición escalonada */
        .animar-entrada {
            opacity: 0;
            transform: translateY(24px);
            animation: subirSuave 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.25s; }
        .delay-3 { animation-delay: 0.4s; }
        .delay-4 { animation-delay: 0.55s; }

        @keyframes subirSuave {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Tarjetas laterales con interacción al pasar el mouse */
        .feature-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 12px;
            padding: 16px 18px;
            backdrop-filter: blur(6px);
            transition: transform 0.3s ease, background 0.3s ease, border-color 0.3s ease;
        }

        .feature-box:hover {
            transform: translateX(8px);
            background: rgba(255, 255, 255, 0.11);
            border-color: rgba(56, 189, 248, 0.5);
        }

        /* Botón principal con pulso sutil */
        .btn-pulso {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-pulso:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.4);
        }
    </style>
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php?vista=panel">Tienda CRUD</a>
            <div class="d-flex gap-2">
                <a href="index.php?vista=inicio" id="btnVerPortada" class="btn btn-outline-light btn-sm <?= $mostrarPanelInicial ? '' : 'd-none' ?>">
                    Ver presentación
                </a>
                <a class="btn btn-success btn-sm" href="public/crear.php">+ Nuevo producto</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <!-- Pantalla inicial de presentación animada -->
        <section id="pantallaInicial" class="pantalla-inicial p-4 p-md-5 shadow d-flex align-items-center <?= $mostrarPanelInicial ? 'd-none' : '' ?>">
            <div class="row align-items-center g-4 w-100 position-relative">
                <div class="col-lg-7">
                    <span class="badge bg-info text-dark mb-3 animar-entrada delay-1">Bienvenido · Tienda CRUD (PHP & MySQL)</span>
                    <h1 class="display-5 fw-bold mb-3 animar-entrada delay-2">Administra tu catálogo de productos con claridad</h1>
                    <p class="lead text-light opacity-75 mb-4 animar-entrada delay-3">
                        Este sistema te permite gestionar productos de forma rápida y segura: registra artículos, revisa su detalle, edita precios o cantidades, filtra por categoría y elimina registros con confirmación visual.
                    </p>
                    <div class="d-flex flex-wrap gap-3 animar-entrada delay-4">
                        <a href="index.php?vista=panel" id="btnEntrarPanel" class="btn btn-primary btn-lg px-4 fw-semibold btn-pulso">
                            Entrar al panel
                        </a>
                        <a href="public/crear.php" class="btn btn-outline-light btn-lg px-4 btn-pulso">
                            Registrar producto
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="d-flex flex-column gap-3">
                        <div class="feature-box animar-entrada delay-2">
                            <div class="fw-semibold fs-6 text-info">1. Creación y edición validada</div>
                            <small class="text-light opacity-75">Valida campos en el cliente y guarda de forma segura en MySQL con PDO.</small>
                        </div>
                        <div class="feature-box animar-entrada delay-3">
                            <div class="fw-semibold fs-6 text-info">2. Búsqueda y filtro rápido</div>
                            <small class="text-light opacity-75">Filtra por categoría o busca por nombre y descripción en segundos.</small>
                        </div>
                        <div class="feature-box animar-entrada delay-4">
                            <div class="fw-semibold fs-6 text-info">3. Detalle y eliminación con modal</div>
                            <small class="text-light opacity-75">Consulta cada producto a fondo y confirma antes de eliminar.</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Panel principal del CRUD -->
        <div id="panelCrud" class="<?= $mostrarPanelInicial ? '' : 'd-none' ?>">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h3 mb-0">Listado de productos</h2>
                    <small class="text-muted"><?= $totalProductos ?> producto(s) en vista actual</small>
                </div>
                <a class="btn btn-primary" href="public/crear.php">Registrar producto</a>
            </div>

            <?php if ($mensaje !== null): ?>
                <div class="alert alert-<?= htmlspecialchars($tipoMensaje) ?> alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($mensaje) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>

            <form method="GET" action="index.php" class="row g-2 mb-4 bg-white p-3 rounded shadow-sm">
                <div class="col-md-6">
                    <input type="text" name="buscar" class="form-control"
                        placeholder="Buscar por nombre, descripción o categoría..."
                        value="<?= htmlspecialchars($buscar) ?>">
                </div>
                <div class="col-md-4">
                    <select name="categoria" class="form-select">
                        <option value="">Todas las categorías</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $categoria === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100">Filtrar</button>
                    <a href="index.php?vista=panel" class="btn btn-outline-secondary">Limpiar</a>
                </div>
            </form>

            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Descripción</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($productos)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No hay productos registrados todavía.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($productos as $prod): ?>
                                    <tr>
                                        <td><?= (int) $prod['id'] ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($prod['nombre']) ?></td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($prod['categoria']) ?></span></td>
                                        <td>$<?= number_format((float) $prod['precio'], 2) ?></td>
                                        <td><?= (int) $prod['cantidad_disponible'] ?></td>
                                        <td><?= htmlspecialchars($prod['descripcion'] ?? '') ?></td>
                                        <td class="text-end text-nowrap">
                                            <a href="public/ver.php?id=<?= (int) $prod['id'] ?>"
                                                class="btn btn-info btn-sm text-white">Ver</a>
                                            <a href="public/editar.php?id=<?= (int) $prod['id'] ?>"
                                                class="btn btn-warning btn-sm">Editar</a>
                                            <button type="button" class="btn btn-danger btn-sm btn-eliminar"
                                                data-url="public/eliminar.php?id=<?= (int) $prod['id'] ?>"
                                                data-nombre="<?= htmlspecialchars($prod['nombre'], ENT_QUOTES) ?>"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEliminar">
                                                Eliminar
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
                <div class="modal-body" id="textoModalEliminar">
                    ¿Seguro que deseas eliminar este producto? Esta acción no se puede deshacer.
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
        const textoModal = document.getElementById('textoModalEliminar');

        document.querySelectorAll('.btn-eliminar').forEach((btn) => {
            btn.addEventListener('click', () => {
                const url = btn.getAttribute('data-url');
                const nombre = btn.getAttribute('data-nombre');

                if (btnConfirmar && url) {
                    btnConfirmar.href = url;
                }
                if (textoModal) {
                    textoModal.innerHTML = nombre
                        ? `¿Seguro que deseas eliminar el producto <strong>${nombre}</strong>? Esta acción no se puede deshacer.`
                        : '¿Seguro que deseas eliminar este producto? Esta acción no se puede deshacer.';
                }
            });
        });
    });
    </script>
</body>

</html>