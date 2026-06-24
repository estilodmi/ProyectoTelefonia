<?php
session_start();

if (
    !isset($_SESSION['tipo']) ||
    $_SESSION['tipo'] !== 'admin'
) {
    header("Location: sesion.php");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "telefonia";

$conn = new mysqli(
    $host,
    $user,
    $pass,
    $db
);

if ($conn->connect_error) {

    die(
        "Error de conexión: " .
        $conn->connect_error
    );

}

$conn->set_charset("utf8mb4");

/* ==========================
   ELIMINAR DESVÍO
========================== */

if (isset($_GET['eliminar'])) {

    $idEliminar =
        intval($_GET['eliminar']);

    $stmt = $conn->prepare(
        "DELETE FROM desvio_llamada
         WHERE IdDesvio = ?"
    );

    $stmt->bind_param(
        "i",
        $idEliminar
    );

    if ($stmt->execute()) {

        echo "
        <script>
            alert('Desvío eliminado correctamente');
            window.location='Desvio_Llamadas.php';
        </script>
        ";

        exit();
    }
}

/* ==========================
   BUSCADOR
========================== */

$buscar = "";

if (isset($_GET['buscar'])) {

    $buscar =
        trim($_GET['buscar']);

    $stmt = $conn->prepare(
        "SELECT *
         FROM desvio_llamada
         WHERE NumeroTelefono LIKE ?
         OR NumeroDestino LIKE ?
         ORDER BY IdDesvio DESC"
    );

    $like =
        "%" . $buscar . "%";

    $stmt->bind_param(
        "ss",
        $like,
        $like
    );

    $stmt->execute();

    $resultado =
        $stmt->get_result();

} else {

    $resultado =
        $conn->query(
            "SELECT *
             FROM desvio_llamada
             ORDER BY IdDesvio DESC"
        );
}
?>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Desvío de Llamadas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #eaf2f8;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
        }

        .bg-navy {
            background: #0b2545 !important;
        }

        /* ==========================
           SIDEBAR
        ========================== */

        .sidebar {
            width: 240px;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #0b2545;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 20px;
            color: white;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, .15);
        }

        .sidebar-header i {
            margin-right: 10px;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-menu li {
            width: 100%;
        }

        .nav-menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            transition: .3s;
        }

        .nav-menu a i {
            width: 25px;
        }

        .nav-menu a:hover {
            background: rgba(255, 255, 255, .1);
            color: white;
        }

        .nav-menu a.active {
            background: #e0e0e0;
            color: black;
            font-weight: bold;
            border-left: 4px solid black;
        }

        /* ==========================
           CONTENIDO
        ========================== */

        .main-wrapper {
            margin-left: 240px;
            padding: 25px;
        }

        .topbar {
            background: #0b2545;
            color: white;
            border-radius: 12px;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        /* ==========================
           TARJETAS
        ========================== */

        .card-custom {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .05);
            margin-bottom: 25px;
        }

        /* ==========================
           BUSCADOR
        ========================== */

        .busqueda {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .busqueda input {
            width: 350px;
            max-width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 8px;
        }

        .btn-buscar {
            background: #0b2545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn-buscar:hover {
            background: #12386a;
        }

        /* ==========================
           TABLA
        ========================== */

        table {
            width: 100%;
        }

        table thead {
            background: #f8f9fa;
        }

        table th {
            padding: 15px;
            color: #374151;
            font-weight: bold;
        }

        table td {
            padding: 15px;
            vertical-align: middle;
        }

        /* ==========================
           BADGES
        ========================== */

        .badge-activo {
            background: #10b981;
            color: white;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .badge-inactivo {
            background: #ef4444;
            color: white;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        /* ==========================
           BOTONES
        ========================== */

        .btn-ver {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 8px 10px;
            border-radius: 6px;
        }

        .btn-eliminar {
            background: #ef4444;
            color: white;
            border: none;
            padding: 8px 10px;
            border-radius: 6px;
        }

        .btn-ver:hover {
            background: #d97706;
        }

        .btn-eliminar:hover {
            background: #dc2626;
        }
    </style>

    <script>

        function verDesvio(
            id,
            origen,
            destino,
            estado
        ) {

            alert(
                "DETALLES DEL DESVÍO\n\n" +
                "ID: " + id + "\n" +
                "Origen: " + origen + "\n" +
                "Destino: " + destino + "\n" +
                "Estado: " + estado
            );

        }

        function confirmarEliminar(id) {

            if (
                confirm(
                    "¿Deseas eliminar este desvío?"
                )
            ) {

                window.location =
                    "Desvio_Llamadas.php?eliminar=" + id;

            }

        }

    </script>

</head>

<body>

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="sidebar-header">

            <i class="fas fa-phone-alt"></i>

            Ventanas

        </div>

        <ul class="nav-menu">

            <li>
                <a href="inicioAdmin.php">
                    <i class="fas fa-home"></i>
                    Inicio
                </a>
            </li>

            <li>
                <a href="GestionUsuarios.php">
                    <i class="fas fa-users"></i>
                    Usuarios
                </a>
            </li>

            <li>
                <a href="Dispositivos.php">
                    <i class="fas fa-mobile-alt"></i>
                    Dispositivos
                </a>
            </li>

            <li>
                <a href="Recargas.php">
                    <i class="fas fa-dollar-sign"></i>
                    Saldo y recargas
                </a>
            </li>

            <li>
                <a href="Desvio_Llamadas.php" class="active">
                    <i class="fas fa-phone"></i>
                    Desvíos
                </a>
            </li>

            <li>
                <a href="tarifas.php">
                    <i class="fas fa-file-invoice-dollar"></i>
                    Tarifas
                </a>
            </li>

            <li>
                <a href="Reportes.php">
                    <i class="fas fa-chart-bar"></i>
                    Reportes
                </a>
            </li>

            <li>
                <a href="Perfil_Admin.php">
                    <i class="fas fa-user"></i>
                    Perfil
                </a>
            </li>

        </ul>

    </aside>

    <!-- CONTENIDO -->

    <div class="main-wrapper">

        <!-- HEADER -->

        <header class="topbar">

            <div>

                <h2 style="margin:0;">
                    Desvío de llamadas
                </h2>

            </div>
            

            <a href="logout.php" class="text-white fs-4">

                <i class="fas fa-sign-out-alt"></i>

            </a>
        </header>

        <!-- BUSCADOR -->

        <div class="card-custom">

            <form method="GET" class="busqueda">

                <input type="text" name="buscar" placeholder="Buscar número de origen o destino..."
                    value="<?php echo htmlspecialchars($buscar); ?>">

                <button type="submit" class="btn-buscar">

                    <i class="fas fa-search"></i>

                    Buscar

                </button>

            </form>

        </div>

        <!-- TABLA -->

        <div class="card-custom">

            <h3 style="margin-bottom:20px;">

                Listado de Desvíos

            </h3>

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Número de origen</th>

                        <th>Desvío a</th>

                        <th>Estado</th>

                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>
                    <?php

                    if ($resultado->num_rows > 0) {

                        while (
                            $fila =
                            $resultado->fetch_assoc()
                        ) {

                            ?>

                            <tr>

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $fila["IdDesvio"]
                                    );
                                    ?>

                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $fila["NumeroTelefono"]
                                    );
                                    ?>

                                </td>

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $fila["NumeroDestino"]
                                    );
                                    ?>

                                </td>

                                <td>

                                    <?php

                                    if (
                                        strtolower(
                                            $fila["Estado"]
                                        ) == "activo"
                                    ) {

                                        ?>

                                        <span class="badge-activo">

                                            <?php
                                            echo htmlspecialchars(
                                                $fila["Estado"]
                                            );
                                            ?>

                                        </span>

                                        <?php

                                    } else {

                                        ?>

                                        <span class="badge-inactivo">

                                            <?php
                                            echo htmlspecialchars(
                                                $fila["Estado"]
                                            );
                                            ?>

                                        </span>

                                        <?php

                                    }

                                    ?>

                                </td>

                                <td>

                                    <button class="btn-ver" onclick="verDesvio(
                        '<?php echo htmlspecialchars($fila['IdDesvio']); ?>',
                        '<?php echo htmlspecialchars($fila['NumeroTelefono']); ?>',
                        '<?php echo htmlspecialchars($fila['NumeroDestino']); ?>',
                        '<?php echo htmlspecialchars($fila['Estado']); ?>'
                    )">

                                        <i class="fas fa-eye"></i>

                                    </button>

                                    <button class="btn-eliminar" onclick="confirmarEliminar(
                        <?php echo $fila['IdDesvio']; ?>
                    )">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </td>

                            </tr>

                            <?php

                        }

                    } else {

                        ?>

                        <tr>

                            <td colspan="5" class="text-center">

                                No se encontraron registros.

                            </td>

                        </tr>

                        <?php

                    }

                    ?>
                </tbody>
            </table>

        </div>

    </div>

</body>

</html>