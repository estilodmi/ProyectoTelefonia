<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 'admin') {
    header("Location: sesion.php");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "Telefonia";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8");

/* ==========================
   VARIABLES EDICIÓN
========================== */

$edit_mode = false;

$id_edit = "";
$dia_edit = "";
$hora_ini_edit = "";
$hora_fin_edit = "";
$costo_edit = "";

/* ==========================
   ELIMINAR TARIFA
========================== */

if (isset($_GET['eliminar'])) {

    $id_eliminar = intval($_GET['eliminar']);

    $stmt = $conn->prepare(
        "DELETE FROM tarifa
         WHERE IdTarifa = ?"
    );

    $stmt->bind_param(
        "i",
        $id_eliminar
    );

    if ($stmt->execute()) {

        echo "
        <script>
        alert('Tarifa eliminada correctamente');
        window.location='tarifas.php';
        </script>
        ";

        exit();
    }
}

/* ==========================
   CARGAR DATOS EDICIÓN
========================== */

if (isset($_GET['editar'])) {

    $id_editar = intval($_GET['editar']);

    $stmt = $conn->prepare(
        "SELECT *
         FROM tarifa
         WHERE IdTarifa = ?"
    );

    $stmt->bind_param(
        "i",
        $id_editar
    );

    $stmt->execute();

    $resultado_edit =
        $stmt->get_result();

    if ($resultado_edit->num_rows > 0) {

        $edit_mode = true;

        $tarifa_edit =
            $resultado_edit->fetch_assoc();

        $id_edit =
            $tarifa_edit['IdTarifa'];

        $dia_edit =
            $tarifa_edit['Dia'];

        $costo_edit =
            $tarifa_edit['Costo'];

        if (
            preg_match(
                '/De (\d{2}:\d{2}) a (\d{2}:\d{2})/',
                $tarifa_edit['Horario'],
                $coincidencias
            )
        ) {

            $hora_ini_edit =
                $coincidencias[1];

            $hora_fin_edit =
                $coincidencias[2];
        }
    }
}

/* ==========================
   GUARDAR TARIFA
========================== */

if (
    $_SERVER["REQUEST_METHOD"] == "POST"
    &&
    isset($_POST['guardar_tarifa'])
) {

    $dia =
        $_POST['dia'];

    $hora_inicio =
        $_POST['hora_inicio'];

    $hora_fin =
        $_POST['hora_fin'];

    $costo =
        $_POST['costo'];

    $horario =
        "De " .
        $hora_inicio .
        " a " .
        $hora_fin;

    if (
        isset($_POST['is_edit'])
        &&
        $_POST['is_edit'] == "1"
    ) {

        $idTarifa =
            intval($_POST['idTarifa']);

        $stmt = $conn->prepare(
            "UPDATE tarifa
             SET
             Costo = ?,
             Horario = ?,
             Dia = ?
             WHERE IdTarifa = ?"
        );

        $stmt->bind_param(
            "dssi",
            $costo,
            $horario,
            $dia,
            $idTarifa
        );

        $mensaje =
            "Tarifa actualizada correctamente";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO tarifa
            (
                Costo,
                Horario,
                Dia
            )
            VALUES
            (
                ?,
                ?,
                ?
            )"
        );

        $stmt->bind_param(
            "dss",
            $costo,
            $horario,
            $dia
        );

        $mensaje =
            "Tarifa registrada correctamente";
    }

    if ($stmt->execute()) {

        echo "
        <script>
        alert('$mensaje');
        window.location='tarifas.php';
        </script>
        ";

        exit();
    }
}

/* ==========================
   LISTADO
========================== */

$sql =
"
SELECT *
FROM tarifa
ORDER BY IdTarifa ASC
";

$resultado =
$conn->query($sql);

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Tarifas</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>

        body{
            background:#dfe8ef;
            margin:0;
            display:flex;
            min-height:100vh;
        }

        .bg-navy{
            background:#0b2545 !important;
        }

        .sidebar{
            width:240px;
            min-height:100vh;
            position:fixed;
            left:0;
            top:0;
        }

        .main-wrapper{
            margin-left:240px;
            width:calc(100% - 240px);
            padding:25px;
        }

        .card{
            background:#fff;
            border-radius:15px;
            padding:25px;
            box-shadow:0 3px 10px rgba(0,0,0,.08);
        }

        .page-header{
            margin-bottom:25px;
        }

        .page-header h1{
            margin:0;
            font-size:3rem;
        }

        .page-header p{
            color:#64748b;
        }

        .nav-link{
            color:white;
            margin-bottom:5px;
        }

        .nav-link:hover{
            background:rgba(255,255,255,.15);
            color:white;
        }

        .nav-link.active{
            background:#e9ecef !important;
            color:black !important;
            font-weight:bold;
        }

        table th{
            background:#f8fafc;
        }

        table td,
        table th{
            vertical-align:middle;
        }
    </style>

    <script>

        function confirmarEliminar(id){

            if(
                confirm(
                    "¿Deseas eliminar esta tarifa?"
                )
            ){

                window.location =
                "tarifas.php?eliminar=" + id;

            }

        }

        function verTarifa(
            id,
            dia,
            horario,
            costo
        ){

            alert(
                "DETALLES DE TARIFA\n\n" +
                "ID: " + id + "\n" +
                "Día: " + dia + "\n" +
                "Horario: " + horario + "\n" +
                "Costo: $" + costo
            );

        }

    </script>

</head>

<body style="display:flex;">

    <div class="sidebar bg-navy d-flex flex-column">

        <div
            class="bg-white text-dark p-3 text-center fw-bold fs-5">

            <i class="fas fa-home"></i>
            Ventanas

        </div>

        <ul class="nav nav-pills flex-column mt-2">

            <li class="nav-item">

                <a
                    href="inicioAdmin.php"
                    class="nav-link px-4 py-3">

                    <i class="fas fa-home me-3"></i>
                    Inicio

                </a>

            </li>

            <li class="nav-item">

                <a
                    href="GestionUsuarios.php"
                    class="nav-link px-4 py-3">

                    <i class="fas fa-users me-3"></i>
                    Usuarios

                </a>

            </li>

            <li class="nav-item">

                <a
                    href="Dispositivos.php"
                    class="nav-link px-4 py-3">

                    <i class="fas fa-mobile-alt me-3"></i>
                    Dispositivos

                </a>

            </li>

            <li class="nav-item">

                <a
                    href="Recargas.php"
                    class="nav-link px-4 py-3">

                    <i class="fas fa-dollar-sign me-3"></i>
                    Saldo y recargas

                </a>

            </li>

            <li class="nav-item">

                <a
                    href="Desvio_Llamadas.php"
                    class="nav-link px-4 py-3">

                    <i class="fas fa-phone me-3"></i>
                    Desvíos

                </a>

            </li>

            <li class="nav-item">

                <a
                    href="tarifas.php"
                    class="nav-link px-4 py-3 active">

                    <i class="fas fa-file-invoice-dollar me-3"></i>
                    Tarifas

                </a>

            </li>

            <li class="nav-item">

                <a
                    href="Reportes.php"
                    class="nav-link px-4 py-3">

                    <i class="fas fa-chart-bar me-3"></i>
                    Reportes

                </a>

            </li>

            <li class="nav-item">

                <a
                    href="Perfil_Admin.php"
                    class="nav-link px-4 py-3">

                    <i class="fas fa-user me-3"></i>
                    Perfil

                </a>

            </li>

        </ul>

    </div>

   <div class="main-wrapper">

    <header
        class="bg-navy text-white p-3 d-flex justify-content-end align-items-center mb-4 rounded">

        <i class="fas fa-bell fs-4 me-4"></i>
        <i class="fas fa-arrow-circle-right fs-3"></i>

    </header>

    <main>

    <div class="page-header mb-4">
        <h1>Tarifas</h1>
        <p>Administración de tarifas telefónicas</p>
    </div>

    <div class="card mb-4">

        <h3 style="margin-top:0;">
            <?php echo $edit_mode ? "Editar Tarifa #".$id_edit : "Nueva Tarifa"; ?>
        </h3>

        <form method="POST" action="tarifas.php">

            <input type="hidden" name="guardar_tarifa" value="1">

            <?php if($edit_mode): ?>
                <input type="hidden" name="is_edit" value="1">
            <?php endif; ?>

            <div
                style="
                display:grid;
                grid-template-columns:repeat(4,1fr);
                gap:15px;
                margin-top:20px;
                ">

                <div>

                    <label class="form-label">
                        ID Tarifa
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        name="idTarifa"
                        value="<?php echo $id_edit; ?>"
                        <?php echo $edit_mode ? "readonly" : "required"; ?>>

                </div>

                <div>

                    <label class="form-label">
                        Día
                    </label>

                    <select
                        name="dia"
                        class="form-control">

                        <option
                            value="Lunes a Viernes"
                            <?php if($dia_edit=="Lunes a Viernes") echo "selected"; ?>>
                            Lunes a Viernes
                        </option>

                        <option
                            value="Sábados y Domingos"
                            <?php if($dia_edit=="Sábados y Domingos") echo "selected"; ?>>
                            Sábados y Domingos
                        </option>

                        <option
                            value="Todos los días"
                            <?php if($dia_edit=="Todos los días") echo "selected"; ?>>
                            Todos los días
                        </option>

                    </select>

                </div>

                <div>

                    <label class="form-label">
                        Hora inicio
                    </label>

                    <input
                        type="time"
                        class="form-control"
                        name="hora_inicio"
                        value="<?php echo $hora_ini_edit; ?>"
                        required>

                </div>

                <div>

                    <label class="form-label">
                        Hora fin
                    </label>

                    <input
                        type="time"
                        class="form-control"
                        name="hora_fin"
                        value="<?php echo $hora_fin_edit; ?>"
                        required>

                </div>

            </div>

            <div
                style="
                display:grid;
                grid-template-columns:1fr;
                gap:15px;
                margin-top:20px;
                ">

                <div>

                    <label class="form-label">
                        Costo por minuto
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        class="form-control"
                        name="costo"
                        value="<?php echo $costo_edit; ?>"
                        required>

                </div>

            </div>

            <div class="mt-4">

                <button
                    type="submit"
                    class="btn btn-primary">

                    <?php
                    echo $edit_mode
                    ? "Actualizar Tarifa"
                    : "Guardar Tarifa";
                    ?>

                </button>

                <?php if($edit_mode): ?>

                    <a
                        href="tarifas.php"
                        class="btn btn-secondary">

                        Cancelar

                    </a>

                <?php endif; ?>

            </div>

        </form>

    </div>

    <div class="card">

        <h3>Listado de Tarifas</h3>

        <table
            class="table table-bordered table-hover align-middle mt-3">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Día</th>
                    <th>Horario</th>
                    <th>Costo</th>
                    <th>Estado</th>
                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php if($resultado && $resultado->num_rows > 0): ?>

                    <?php while($row = $resultado->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php echo $row['IdTarifa']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['Dia']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['Horario']); ?>
                            </td>

                            <td>
                                $<?php echo number_format($row['Costo'],2); ?>
                            </td>

                            <td>

                                <span
                                    class="badge bg-success">

                                    Activo

                                </span>

                            </td>

                            <td>

                                <button
                                    class="btn btn-warning btn-sm"
                                    onclick="verTarifa(
                                        '<?php echo $row['IdTarifa']; ?>',
                                        '<?php echo addslashes($row['Dia']); ?>',
                                        '<?php echo addslashes($row['Horario']); ?>',
                                        '<?php echo $row['Costo']; ?>'
                                    )">

                                    <i class="fas fa-eye"></i>

                                </button>

                                <a
                                    href="tarifas.php?editar=<?php echo $row['IdTarifa']; ?>"
                                    class="btn btn-primary btn-sm">

                                    <i class="fas fa-edit"></i>

                                </a>

                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="confirmarEliminar('<?php echo $row['IdTarifa']; ?>')">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td
                            colspan="6"
                            class="text-center">

                            No hay tarifas registradas.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>