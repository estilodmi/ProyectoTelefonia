<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 'admin') {
    header("Location: sesion.php");
    exit();
}

include("conexion.php");

$idAdministrador = $_SESSION['IdAdministrador'];

/* =====================================
   ACTUALIZAR DATOS DEL ADMINISTRADOR
===================================== */
if (isset($_POST['guardarDatos'])) {

    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $correo = trim($_POST['correo']);

    $stmt = $conn->prepare("
        UPDATE administrador
        SET Nombre = ?, Apellidos = ?, Correo = ?
        WHERE IdAdministrador = ?
    ");

    $stmt->bind_param(
        "sssi",
        $nombre,
        $apellidos,
        $correo,
        $idAdministrador
    );

    if ($stmt->execute()) {
        echo "<script>
                alert('Datos actualizados correctamente');
                window.location='Perfil_Admin.php';
              </script>";
        exit();
    }
}

/* =====================================
   ACTUALIZAR CONTRASEÑA
===================================== */
if (isset($_POST['cambiarPassword'])) {

    $password = $_POST['password'];
    $confirmar = $_POST['confirmar'];

    if ($password !== $confirmar) {

        echo "<script>
                alert('Las contraseñas no coinciden');
              </script>";

    } else {

        $hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $conn->prepare("
            UPDATE administrador
            SET Contrasena = ?
            WHERE IdAdministrador = ?
        ");

        $stmt->bind_param(
            "si",
            $hash,
            $idAdministrador
        );

        if ($stmt->execute()) {

            echo "<script>
                    alert('Contraseña actualizada');
                    window.location='Perfil_Admin.php';
                  </script>";

            exit();
        }
    }
}

/* =====================================
   ELIMINAR CUENTA
===================================== */
if (isset($_POST['eliminarCuenta'])) {

    $stmt = $conn->prepare("
        DELETE FROM administrador
        WHERE IdAdministrador = ?
    ");

    $stmt->bind_param(
        "i",
        $idAdministrador
    );

    if ($stmt->execute()) {

        session_destroy();

        echo "<script>
                alert('Cuenta eliminada correctamente');
                window.location='sesion.php';
              </script>";

        exit();
    }
}

/* =====================================
   OBTENER DATOS DEL ADMIN
===================================== */
$stmt = $conn->prepare("
    SELECT
        Nombre,
        Apellidos,
        Correo
    FROM administrador
    WHERE IdAdministrador = ?
");

$stmt->bind_param(
    "i",
    $idAdministrador
);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    die("Administrador no encontrado");
}

$admin = $resultado->fetch_assoc();

$foto = "imagenes/perfil.png";
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perfil Administrador</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: #eaf2f8;
        }

        .bg-navy {
            background: #0b2545 !important;
        }

        .sidebar {
            width: 240px;
        }

        .nav-link {
            color: white;
            margin-bottom: 5px;
            transition: .3s;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, .1);
            color: white;
        }

        .nav-link.active {
            background: #e0e0e0 !important;
            color: black !important;
            font-weight: bold;
        }

        .profile-card {
            background: white;
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .05);
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #00bcd4;
        }

        .input-readonly {
            background: #f8f9fa !important;
            border-color: #e9ecef !important;
        }

        .danger-zone {
            border: 1px solid #f5c6cb;
            background: #fdf3f4;
            border-radius: 10px;
        }

        .btn-edit-photo {
            position: absolute;
            bottom: 5px;
            right: 10px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #0b2545;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 3px solid white;
        }

        .btn-edit-photo:hover {
            background: #00bcd4;
        }

        .cursor-pointer {
            cursor: pointer;
        }
    </style>

</head>

<body class="d-flex vh-100 overflow-hidden">

    <!-- SIDEBAR -->
    <div class="sidebar bg-navy d-flex flex-column flex-shrink-0">

        <div class="bg-white text-dark p-3 text-center fw-bold fs-5">
            <i class="fas fa-home"></i> Ventanas
        </div>

        <ul class="nav nav-pills flex-column mb-auto mt-2">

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
                <a href="Desvio_Llamadas.php" class="nav-link px-4 py-3">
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
                <a href="Perfil_Admin.php" class="nav-link px-4 py-3 active">
                    <i class="fas fa-user me-3"></i>
                    Perfil
                </a>
            </li>

        </ul>

    </div>

    <!-- CONTENIDO -->
    <div class="d-flex flex-column flex-grow-1 overflow-auto">

        <header class="bg-navy text-white p-3 d-flex justify-content-end align-items-center gap-4">

            <i class="fas fa-bell fs-4"></i>

            <a href="cerrarSesion.php" class="text-white text-decoration-none">
                <i class="fas fa-sign-out-alt fs-4"></i>
            </a>

        </header>

        <div class="p-4 p-md-5">

            <h2 class="fw-bold mb-4">
                Mi Perfil
            </h2>

            <div class="row g-4">

                <!-- TARJETA IZQUIERDA -->
                <div class="col-xl-4 col-lg-5">

                    <div class="card profile-card p-4 text-center h-100">

                        <div class="position-relative d-inline-block mx-auto mb-3">

                            <img src="<?= $foto ?>" class="profile-avatar" alt="Perfil">

                            <label class="btn-edit-photo" title="Cambiar foto">

                                <i class="fas fa-camera"></i>

                            </label>

                        </div>

                        <h4 class="fw-bold">
                            <?= htmlspecialchars($admin['Nombre']) ?>
                        </h4>

                        <p class="text-muted">
                            Administrador
                        </p>

                        <hr>
                    </div>
                </div>

                <!-- PANEL DERECHO -->
                <div class="col-xl-8 col-lg-7 d-flex flex-column gap-4">

                    <!-- DATOS PERSONALES -->
                    <div class="card profile-card p-4">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <h5 class="fw-bold mb-0">
                                <i class="fas fa-user-edit text-info me-2"></i>
                                Datos Personales
                            </h5>

                            <button type="button" class="btn btn-primary" id="btnEditar">

                                <i class="fas fa-pencil-alt me-1"></i>
                                Editar

                            </button>

                        </div>

                        <form method="POST" id="formPerfil">

                            <div class="row g-3">

                                <div class="col-md-6">

                                    <label class="form-label fw-bold">
                                        Nombre
                                    </label>

                                    <input type="text" class="form-control input-readonly" name="nombre"
                                        value="<?= htmlspecialchars($admin['Nombre']) ?>" disabled>

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label fw-bold">
                                        Apellidos
                                    </label>

                                    <input type="text" class="form-control input-readonly" name="apellidos"
                                        value="<?= htmlspecialchars($admin['Apellidos']) ?>" disabled>

                                </div>

                                <div class="col-md-12">

                                    <label class="form-label fw-bold">
                                        Correo
                                    </label>

                                    <input type="email" class="form-control input-readonly" name="correo"
                                        value="<?= htmlspecialchars($admin['Correo']) ?>" disabled>

                                </div>

                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4 d-none" id="accionesEdicion">

                                <button type="button" class="btn btn-secondary" id="btnCancelar">

                                    Cancelar

                                </button>

                                <button type="submit" name="guardarDatos" class="btn btn-success">

                                    Guardar Cambios

                                </button>

                            </div>

                        </form>

                    </div>

                    <!-- CONTRASEÑA -->
                    <div class="card profile-card p-4">

                        <h5 class="fw-bold mb-4">

                            <i class="fas fa-lock text-warning me-2"></i>
                            Seguridad

                        </h5>

                        <form method="POST">

                            <div class="row g-3">

                                <div class="col-md-6">

                                    <label class="form-label fw-bold">
                                        Nueva Contraseña
                                    </label>

                                    <div class="input-group">

                                        <input type="password" class="form-control" id="pass1" name="password" required>

                                        <span class="input-group-text cursor-pointer"
                                            onclick="mostrar('pass1', this.querySelector('i'))">

                                            <i class="fa-solid fa-eye"></i>

                                        </span>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label fw-bold">
                                        Confirmar Contraseña
                                    </label>

                                    <div class="input-group">

                                        <input type="password" class="form-control" id="pass2" name="confirmar"
                                            required>

                                        <span class="input-group-text cursor-pointer"
                                            onclick="mostrar('pass2', this.querySelector('i'))">

                                            <i class="fa-solid fa-eye"></i>

                                        </span>

                                    </div>

                                </div>

                            </div>

                            <div class="text-end mt-4">

                                <button type="submit" name="cambiarPassword" class="btn btn-dark">

                                    Actualizar Contraseña

                                </button>

                            </div>

                        </form>

                    </div>

                    <!-- DAR DE BAJA -->
                    <div class="danger-zone p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

                        <div>

                            <h5 class="fw-bold text-danger mb-1">

                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Eliminar Cuenta

                            </h5>

                            <p class="text-muted mb-0 small">

                                Esta acción eliminará definitivamente la cuenta.

                            </p>

                        </div>

                        <form method="POST">

                            <button type="submit" name="eliminarCuenta" class="btn btn-danger"
                                onclick="return confirm('¿Deseas eliminar tu cuenta definitivamente?');">

                                Dar de baja

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        const btnEditar =
            document.getElementById("btnEditar");

        const btnCancelar =
            document.getElementById("btnCancelar");

        const accionesEdicion =
            document.getElementById("accionesEdicion");

        const inputsPerfil =
            document.querySelectorAll("#formPerfil .input-readonly");

        let valoresOriginales = [];

        btnEditar.addEventListener("click", () => {

            inputsPerfil.forEach((input, index) => {

                valoresOriginales[index] =
                    input.value;

                input.disabled = false;

                input.classList.remove(
                    "input-readonly"
                );

            });

            btnEditar.classList.add("d-none");

            accionesEdicion.classList.remove(
                "d-none"
            );

        });

        btnCancelar.addEventListener("click", () => {

            inputsPerfil.forEach((input, index) => {

                input.value =
                    valoresOriginales[index];

                input.disabled = true;

                input.classList.add(
                    "input-readonly"
                );

            });

            btnEditar.classList.remove(
                "d-none"
            );

            accionesEdicion.classList.add(
                "d-none"
            );

        });

        function mostrar(idInput, icono) {

            let input =
                document.getElementById(idInput);

            if (input.type === "password") {

                input.type = "text";

                icono.classList.remove("fa-eye");

                icono.classList.add(
                    "fa-eye-slash"
                );

            } else {

                input.type = "password";

                icono.classList.remove(
                    "fa-eye-slash"
                );

                icono.classList.add("fa-eye");

            }

        }

    </script>

</body>

</html>