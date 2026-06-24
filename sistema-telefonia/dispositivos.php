<?php
include("conexion.php");

// Búsqueda
$busqueda = isset($_GET['buscar']) ? mysqli_real_escape_string($conn, $_GET['buscar']) : '';

$sql = "
    SELECT T.NumeroTelefono, T.Modelo, T.Estado, T.DesvioActivo, U.Nombre, U.IdUsuario
    FROM TELEFONO T
    INNER JOIN USUARIO U ON T.IdUsuario = U.IdUsuario
";

if ($busqueda !== '') {
    $sql .= " WHERE T.NumeroTelefono LIKE '%$busqueda%'
              OR T.Modelo LIKE '%$busqueda%'
              OR U.Nombre LIKE '%$busqueda%'
              OR T.Estado LIKE '%$busqueda%'";
}

$resultado = mysqli_query($conn, $sql);
$mensaje = isset($_GET['msg']) ? $_GET['msg'] : '';

// Cargar usuarios para los dropdowns
$usuarios = mysqli_query($conn, "SELECT IdUsuario, Nombre FROM USUARIO ORDER BY Nombre");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario - Base de Datos</title>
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

        .form-switch .form-check-input {
            width: 4.5em;
            height: 2.2em;
            border: 2px solid #000;
            background-color: white;
            cursor: pointer;
        }

        .form-switch .form-check-input:checked {
            background-color: #7bed9f;
            border-color: #000;
        }

        .circle-stat {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: white;
            font-weight: bold;
            font-size: 1.1rem;
            margin: 0 auto 15px auto;
        }

        .circle-stat span {
            font-size: 1.8rem;
            line-height: 1;
        }

        .border-green {
            border: 6px solid #1abc9c;
        }

        .border-pink {
            border: 6px solid #fd79a8;
        }

        .border-red {
            border: 6px solid #ff7675;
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
               <a href="logout.php" class="text-white fs-4">

                <i class="fas fa-sign-out-alt"></i>

            </a>
        </header>

        <div class="p-4 p-md-5">
            <h3 class="mb-4 fw-bold">Dispositivos</h3>

            <?php if ($mensaje === 'eliminado'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i> Dispositivo eliminado correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($mensaje === 'editado'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i> Dispositivo actualizado correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($mensaje === 'agregado'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i> Dispositivo agregado correctamente.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 p-4">

                <!-- HEADER + BOTÓN AGREGAR -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Gestión de dispositivos</h5>
                        <small class="text-muted">Lista de teléfonos registrados en el sistema</small>
                    </div>
                    <button class="btn text-white" style="background:#0b2545;" data-bs-toggle="modal"
                        data-bs-target="#modalAgregar">
                        <i class="fas fa-plus me-1"></i> Agregar
                    </button>
                </div>

                <!-- BUSCADOR -->
                <form method="GET" action="Inicio.php">
                    <div class="input-group mb-3">
                        <span class="input-group-text" style="background:#0b2545; color:white;">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="buscar" class="form-control" placeholder="Buscar dispositivo..."
                            value="<?= htmlspecialchars($busqueda) ?>">
                        <button class="btn btn-outline-secondary" type="submit">Buscar</button>
                        <?php if ($busqueda): ?>
                            <a href="Inicio.php" class="btn btn-outline-danger">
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
                                <th>Número</th>
                                <th>Usuario</th>
                                <th>Modelo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($resultado) > 0):
                                while ($fila = mysqli_fetch_assoc($resultado)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($fila['NumeroTelefono']) ?></td>
                                        <td><?= htmlspecialchars($fila['Nombre']) ?></td>
                                        <td><?= htmlspecialchars($fila['Modelo']) ?></td>
                                        <td>
                                            <?php if ($fila['Estado'] == 'Activo'): ?>
                                                <span class="badge" style="background:#1abc9c;">Activo</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inactivo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <!-- BTN VER -->
                                            <button class="btn btn-sm me-1" style="background:#f1c40f; color:black;"
                                                title="Ver detalle" onclick="abrirVer(
                                            '<?= htmlspecialchars($fila['NumeroTelefono'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($fila['Nombre'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($fila['Modelo'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($fila['Estado'], ENT_QUOTES) ?>'
                                        )">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            <!-- BTN EDITAR -->
                                            <button class="btn btn-sm text-white me-1" style="background:#3498db;"
                                                title="Editar" onclick="abrirEditar(
                                            '<?= htmlspecialchars($fila['NumeroTelefono'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($fila['IdUsuario'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($fila['Modelo'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($fila['Estado'], ENT_QUOTES) ?>'
                                        )">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            <!-- BTN ELIMINAR -->
                                            <button class="btn btn-sm text-white" style="background:#e74c3c;" title="Eliminar"
                                                onclick="abrirEliminar(
                                            '<?= htmlspecialchars($fila['NumeroTelefono'], ENT_QUOTES) ?>',
                                            '<?= htmlspecialchars($fila['Nombre'], ENT_QUOTES) ?>'
                                        )">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile;
                            else: ?>
                                <tr>
                                    <td colspan="5" class="text-muted py-4">
                                        <i class="fas fa-inbox fs-3 d-block mb-2"></i>
                                        No se encontraron
                                        dispositivos<?= $busqueda ? " con \"" . htmlspecialchars($busqueda) . "\"" : '' ?>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!--  MODAL AGREGAR-->
    <div class="modal fade" id="modalAgregar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header text-white" style="background:#0b2545;">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Agregar dispositivo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="insertar.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Número telefónico</label>
                            <input type="text" name="telefono" class="form-control" required
                                placeholder="Ej: 5512345678">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Modelo</label>
                            <input type="text" name="modelo" class="form-control" required placeholder="Ej: iPhone 14">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-select">
                                <option value="Activo">Activo</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <select name="id_usuario" class="form-select" required>
                                <option value="">-- Selecciona un usuario --</option>
                                <?php
                                mysqli_data_seek($usuarios, 0);
                                while ($u = mysqli_fetch_assoc($usuarios)):
                                    ?>
                                    <option value="<?= $u['IdUsuario'] ?>">
                                        <?= htmlspecialchars($u['Nombre']) ?> (ID: <?= $u['IdUsuario'] ?>)
                                    </option>
                                <?php endwhile; ?>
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
                    <h5 class="modal-title text-dark"><i class="fas fa-eye me-2"></i>Detalle del dispositivo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th style="width:40%">Número</th>
                                <td id="ver_numero"></td>
                            </tr>
                            <tr>
                                <th>Usuario</th>
                                <td id="ver_usuario"></td>
                            </tr>
                            <tr>
                                <th>Modelo</th>
                                <td id="ver_modelo"></td>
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

    <!--  MODAL EDITAR-->
    <div class="modal fade" id="modalEditar" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header text-white" style="background:#3498db;">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Editar dispositivo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="editar.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="numero_original" id="edit_numero_original">
                        <div class="mb-3">
                            <label class="form-label">Número telefónico</label>
                            <input type="text" name="telefono" id="edit_numero" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <select name="id_usuario" id="edit_usuario" class="form-select" required>
                                <option value="">-- Selecciona un usuario --</option>
                                <?php
                                mysqli_data_seek($usuarios, 0);
                                while ($u = mysqli_fetch_assoc($usuarios)):
                                    ?>
                                    <option value="<?= $u['IdUsuario'] ?>">
                                        <?= htmlspecialchars($u['Nombre']) ?> (ID: <?= $u['IdUsuario'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Modelo</label>
                            <input type="text" name="modelo" id="edit_modelo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <select name="estado" id="edit_estado" class="form-select">
                                <option value="Activo">Activo</option>
                                <option value="Inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn text-white" style="background:#3498db;">
                            <i class="fas fa-save me-1"></i> Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--  MODAL ELIMINAR-->
    <div class="modal fade" id="modalEliminar" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header text-white" style="background:#e74c3c;">
                    <h5 class="modal-title"><i class="fas fa-trash me-2"></i>Eliminar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <i class="fas fa-exclamation-triangle text-danger fs-1 mb-3 d-block"></i>
                    <p>¿Eliminar el dispositivo de <strong id="elim_usuario"></strong>?</p>
                    <p class="text-muted small">Número: <span id="elim_numero"></span></p>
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
        function abrirVer(numero, usuario, modelo, estado) {
            document.getElementById('ver_numero').textContent = numero;
            document.getElementById('ver_usuario').textContent = usuario;
            document.getElementById('ver_modelo').textContent = modelo;
            document.getElementById('ver_estado').innerHTML = estado === 'Activo'
                ? '<span class="badge" style="background:#1abc9c;">Activo</span>'
                : '<span class="badge bg-danger">Inactivo</span>';
            new bootstrap.Modal(document.getElementById('modalVer')).show();
        }

        function abrirEditar(numero, idUsuario, modelo, estado) {
            document.getElementById('edit_numero_original').value = numero;
            document.getElementById('edit_numero').value = numero;
            document.getElementById('edit_usuario').value = idUsuario;
            document.getElementById('edit_modelo').value = modelo;
            document.getElementById('edit_estado').value = estado;
            new bootstrap.Modal(document.getElementById('modalEditar')).show();
        }

        function abrirEliminar(numero, usuario) {
            document.getElementById('elim_numero').textContent = numero;
            document.getElementById('elim_usuario').textContent = usuario;
            document.getElementById('btn_confirmar_eliminar').href =
                'eliminar.php?telefono=' + encodeURIComponent(numero);
            new bootstrap.Modal(document.getElementById('modalEliminar')).show();
        }
    </script>
</body>

</html>