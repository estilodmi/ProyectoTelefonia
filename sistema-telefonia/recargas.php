<?php
include("conexion.php");

$busqueda = isset($_GET['buscar']) ? mysqli_real_escape_string($conn, $_GET['buscar']) : '';

$sql = "
    SELECT R.IdRecarga, R.Monto, R.Fecha, R.Estado, R.NumeroTelefono,
           U.Nombre
    FROM RECARGA R
    INNER JOIN USUARIO U ON R.IdUsuario = U.IdUsuario
";

if ($busqueda !== '') {
    $sql .= " WHERE U.Nombre LIKE '%$busqueda%'
              OR R.NumeroTelefono LIKE '%$busqueda%'
              OR R.Estado LIKE '%$busqueda%'";
}

$sql .= " ORDER BY R.Fecha DESC";

$resultado = mysqli_query($conn, $sql);
$mensaje = isset($_GET['msg']) ? $_GET['msg'] : '';

// Usuarios y teléfonos para el modal agregar
$usuarios = mysqli_query($conn, "SELECT IdUsuario, Nombre FROM USUARIO ORDER BY Nombre");
$telefonos = mysqli_query($conn, "SELECT NumeroTelefono FROM TELEFONO ORDER BY NumeroTelefono");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recargas - Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #eaf2f8;
        }

        .bg-navy {
            background-color: #0b2545 !important;
        }

        .sidebar {
            width: 240px;
        }

        .nav-link {
            color: white;
            margin-bottom: 5px;
            border-radius: 0;
            transition: 0.3s;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .nav-link.active {
            background-color: #e0e0e0 !important;
            color: black !important;
            font-weight: bold;
            border-left: 4px solid black;
        }
    </style>
</head>

<body class="d-flex vh-100 overflow-hidden">

    <!-- SIDEBAR -->
    <div class="sidebar bg-navy d-flex flex-column">

        <div class="bg-white text-dark p-3 text-center fw-bold fs-5">
            <i class="fas fa-home"></i> Ventanas
        </div>

        <ul class="nav nav-pills flex-column mt-2">

            <li class="nav-item">
                <a href="inicioAdmin.php" class="nav-link px-4 py-3">
                    <i class="fas fa-home me-3"></i>
                    Inicio
                </a>
            </li>

            <li class="nav-item">
                <a href="GestionUsuarios.php" class="nav-link px-4 py-3">
                    <i class="fas fa-users me-3"></i>
                    Usuarios
                </a>
            </li>

            <li class="nav-item">
                <a href="Dispositivos.php" class="nav-link px-4 py-3">
                    <i class="fas fa-mobile-alt me-3"></i>
                    Dispositivos
                </a>
            </li>

            <li class="nav-item">
                <a href="Recargas.php" class="nav-link px-4 py-3">
                    <i class="fas fa-dollar-sign me-3"></i>
                    Saldo y recargas
                </a>
            </li>

            <li class="nav-item">
                <a href="Desvio_Llamadas.php" class="nav-link px-4 py-3 active">
                    <i class="fas fa-phone me-3"></i>
                    Desvíos
                </a>
            </li>

            <li class="nav-item">
                <a href="tarifas.php" class="nav-link px-4 py-3">
                    <i class="fas fa-file-invoice-dollar me-3"></i>
                    Tarifas
                </a>
            </li>

            <li class="nav-item">
                <a href="Reportes.php" class="nav-link px-4 py-3">
                    <i class="fas fa-chart-bar me-3"></i>
                    Reportes
                </a>
            </li>

            <li class="nav-item">
                <a href="Perfil_Admin.php" class="nav-link px-4 py-3">
                    <i class="fas fa-user me-3"></i>
                    Perfil
                </a>
            </li>

        </ul>

    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="d-flex flex-column flex-grow-1 overflow-auto">

        <header class="bg-navy text-white p-3 d-flex justify-content-end align-items-center gap-4 shadow-sm">
            <i class="fas fa-bell fs-4" style="cursor:pointer;"></i>
            <i class="fas fa-arrow-circle-right fs-3" style="cursor:pointer;"></i>
        </header>

        <div class="p-4 p-md-5">
            <h3 class="mb-1 fw-bold">Saldos y recargas</h3>
            <p class="text-muted mb-4">Consulta saldos y gestiona recargas</p>

            <?php if ($mensaje === 'eliminado'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i> Recarga eliminada correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($mensaje === 'agregado'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i> Recarga agregada correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 p-4">

                <!-- HEADER + BOTÓN -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Gestión de recargas</h5>
                        <small class="text-muted">Lista de recargas registradas en el sistema</small>
                    </div>
                    <button class="btn text-white" style="background:#0b2545;" data-bs-toggle="modal"
                        data-bs-target="#modalAgregar">
                        <i class="fas fa-plus me-1"></i> Agregar
                    </button>
                </div>

                <!-- BUSCADOR -->
                <form method="GET" action="Recargas.php">
                    <div class="input-group mb-3">
                        <span class="input-group-text" style="background:#0b2545; color:white;">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar usuario o número..."
                            value="<?= htmlspecialchars($busqueda) ?>">
                        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
                        <?php if ($busqueda): ?>
                            <a href="Recargas.php" class="btn btn-outline-danger">
                                <i class="fas fa-times"></i> Limpiar
                            </a>
                        <?php endif; ?>
                    </div>
                </form>

                <!-- TABLA -->
                <div class="table-responsive">
                    <table class="table table-hover text-center align-middle">
                        <thead style="background:#0b2545; color:white;">
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Número</th>
                                <th>Monto</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($resultado) > 0):
                                while ($fila = mysqli_fetch_assoc($resultado)): ?>
                                    <tr>
                                        <td><?= $fila['IdRecarga'] ?></td>
                                        <td><?= htmlspecialchars($fila['Nombre']) ?></td>
                                        <td><?= htmlspecialchars($fila['NumeroTelefono']) ?></td>
                                        <td>$<?= number_format($fila['Monto'], 2) ?></td>
                                        <td><?= $fila['Fecha'] ?></td>
                                        <td>
                                            <?php
                                            $estado = $fila['Estado'];
                                            $color = match ($estado) {
                                                'Aplicada' => '#1abc9c',
                                                'Pendiente' => '#f39c12',
                                                'Rechazada' => '#e74c3c',
                                                default => '#95a5a6'
                                            };
                                            ?>
                                            <span class="badge" style="background:<?= $color ?>;">
                                                <?= $estado ?>
                                            </span>
                                        </td>
                                        <td>
                                            <!-- BTN VER -->
                                            <button class="btn btn-sm me-1" style="background:#f1c40f; color:black;"
                                                title="Ver detalle" onclick="abrirVer(
                                            '<?= $fila['IdRecarga'] ?>',
                                            '<?= htmlspecialchars($fila['Nombre'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($fila['NumeroTelefono'], ENT_QUOTES) ?>',
                                            '<?= number_format($fila['Monto'], 2) ?>',
                                            '<?= $fila['Fecha'] ?>',
                                            '<?= $fila['Estado'] ?>'
                                        )">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <!-- BTN ELIMINAR -->
                                            <button class="btn btn-sm text-white" style="background:#e74c3c;" title="Eliminar"
                                                onclick="abrirEliminar(
                                            '<?= $fila['IdRecarga'] ?>',
                                            '<?= htmlspecialchars($fila['Nombre'], ENT_QUOTES) ?>'
                                        )">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile;
                            else: ?>
                                <tr>
                                    <td colspan="7" class="text-muted py-4">
                                        <i class="fas fa-inbox fs-3 d-block mb-2"></i>
                                        No se encontraron
                                        recargas<?= $busqueda ? " con \"" . htmlspecialchars($busqueda) . "\"" : '' ?>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!--MODAL AGREGAR-->
    <div class="modal fade" id="modalAgregar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header text-white" style="background:#0b2545;">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Agregar recarga</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="insertarRecarga.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <select name="id_usuario" class="form-select" required>
                                <option value="">-- Selecciona un usuario --</option>
                                <?php while ($u = mysqli_fetch_assoc($usuarios)): ?>
                                    <option value="<?= $u['IdUsuario'] ?>">
                                        <?= htmlspecialchars($u['Nombre']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Número de teléfono</label>
                            <select name="numero_telefono" class="form-select" required>
                                <option value="">-- Selecciona un número --</option>
                                <?php while ($t = mysqli_fetch_assoc($telefonos)): ?>
                                    <option value="<?= $t['NumeroTelefono'] ?>">
                                        <?= htmlspecialchars($t['NumeroTelefono']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Monto ($)</label>
                            <input type="number" name="monto" class="form-control" step="0.01" min="1" required
                                placeholder="Ej: 100.00">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-select">
                                <option value="Pendiente">Pendiente</option>
                                <option value="Aplicada">Aplicada</option>
                                <option value="Rechazada">Rechazada</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn text-white" style="background:#0b2545;">
                            <i class="fas fa-save me-1"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--  MODAL VER-->
    <div class="modal fade" id="modalVer" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background:#f1c40f;">
                    <h5 class="modal-title text-dark"><i class="fas fa-eye me-2"></i>Detalle de recarga</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th style="width:40%">ID Recarga</th>
                                <td id="ver_id"></td>
                            </tr>
                            <tr>
                                <th>Usuario</th>
                                <td id="ver_usuario"></td>
                            </tr>
                            <tr>
                                <th>Número</th>
                                <td id="ver_numero"></td>
                            </tr>
                            <tr>
                                <th>Monto</th>
                                <td id="ver_monto"></td>
                            </tr>
                            <tr>
                                <th>Fecha</th>
                                <td id="ver_fecha"></td>
                            </tr>
                            <tr>
                                <th>Estado</th>
                                <td id="ver_estado"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!--MODAL ELIMINAR-->

    <div class="modal fade" id="modalEliminar" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-white" style="background:#e74c3c;">
                    <h5 class="modal-title"><i class="fas fa-trash me-2"></i>Eliminar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="fas fa-exclamation-triangle text-danger fs-1 mb-3 d-block"></i>
                    <p>¿Eliminar la recarga de <strong id="elim_usuario"></strong>?</p>
                    <p class="text-muted small">ID: <span id="elim_id"></span></p>
                    <p class="text-danger small">Esta acción no se puede deshacer.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a href="#" id="btn_confirmar_eliminar" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Sí, eliminar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function abrirVer(id, usuario, numero, monto, fecha, estado) {
            document.getElementById('ver_id').textContent = id;
            document.getElementById('ver_usuario').textContent = usuario;
            document.getElementById('ver_numero').textContent = numero;
            document.getElementById('ver_monto').textContent = '$' + monto;
            document.getElementById('ver_fecha').textContent = fecha;

            const colores = { 'Aplicada': '#1abc9c', 'Pendiente': '#f39c12', 'Rechazada': '#e74c3c' };
            document.getElementById('ver_estado').innerHTML =
                `<span class="badge" style="background:${colores[estado] || '#95a5a6'}">${estado}</span>`;

            new bootstrap.Modal(document.getElementById('modalVer')).show();
        }

        function abrirEliminar(id, usuario) {
            document.getElementById('elim_id').textContent = id;
            document.getElementById('elim_usuario').textContent = usuario;
            document.getElementById('btn_confirmar_eliminar').href =
                'eliminarRecarga.php?id=' + encodeURIComponent(id);
            new bootstrap.Modal(document.getElementById('modalEliminar')).show();
        }
    </script>
</body>

</html>