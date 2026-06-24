<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar_usuario"])) {

    $idUsuario = $_POST["idUsuario"];

    $conn->begin_transaction();

    try {

        $stmt = $conn->prepare("
        DELETE FROM mensaje 
        WHERE NumeroEmisor IN 
        (SELECT NumeroTelefono FROM telefono WHERE IdUsuario=?)
        OR NumeroReceptor IN
        (SELECT NumeroTelefono FROM telefono WHERE IdUsuario=?)
        ");

        $stmt->bind_param("ii", $idUsuario, $idUsuario);
        $stmt->execute();


        $stmt = $conn->prepare("
        DELETE FROM desvio_llamada
        WHERE NumeroTelefono IN
        (SELECT NumeroTelefono FROM telefono WHERE IdUsuario=?)
        ");

        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();


        $stmt = $conn->prepare("DELETE FROM recarga WHERE IdUsuario=?");

        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();


        $stmt = $conn->prepare("DELETE FROM telefono WHERE IdUsuario=?");

        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();


        $stmt = $conn->prepare("DELETE FROM usuario WHERE IdUsuario=?");

        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();


        $conn->commit();

    } catch (Exception $e) {

        $conn->rollback();

    }

}


$busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : "";


$sql = "
SELECT 
u.IdUsuario,
CONCAT(u.Nombre,' ',IFNULL(u.Apellidos,'')) NombreCompleto,
u.Correo,
(
SELECT NumeroTelefono 
FROM telefono t 
WHERE t.IdUsuario=u.IdUsuario LIMIT 1
) Telefono,

(
SELECT Estado 
FROM telefono t
WHERE t.IdUsuario=u.IdUsuario LIMIT 1
) Estado

FROM usuario u
";


if ($busqueda != "") {

    $sql .= " WHERE 
u.Nombre LIKE '%$busqueda%'
OR u.Correo LIKE '%$busqueda%'
OR u.IdUsuario LIKE '%$busqueda%'";

}


$sql .= " ORDER BY u.IdUsuario ASC";


$resultado = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Gestión Usuarios</title>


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

        }


        .nav-link:hover {

            background: rgba(255, 255, 255, .1);
            color: white;

        }


        .nav-link.active {

            background: #e0e0e0 !important;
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





    <!-- CONTENIDO -->


    <div class="d-flex flex-column flex-grow-1 overflow-auto">



        <header class="bg-navy text-white p-3 d-flex justify-content-end gap-4">



          


            <a href="logout.php" class="text-white fs-4">

                <i class="fas fa-sign-out-alt"></i>

            </a>


        
        </header>





        <div class="p-4 p-md-5">



            <h3 class="fw-bold">
                Usuarios
            </h3>


            <p class="text-muted">

                Gestiona los usuarios registrados en el sistema

            </p>




            <div class="card shadow-sm border-0 p-4">





                <div class="d-flex justify-content-between mb-3">


                    <h5 class="fw-bold">

                        Gestión de usuarios

                    </h5>



                    <button class="btn text-white" style="background:#0b2545" data-bs-toggle="modal"
                        data-bs-target="#modalAgregar">


                        <i class="fas fa-plus"></i>
                        Agregar


                    </button>


                </div>





                <form method="GET">


                    <div class="input-group mb-3">


                        <span class="input-group-text bg-dark text-white">

                            <i class="fas fa-search"></i>

                        </span>



                        <input class="form-control" name="buscar" placeholder="Buscar usuario..."
                            value="<?= htmlspecialchars($busqueda) ?>">



                        <button class="btn btn-outline-secondary">

                            Buscar

                        </button>


                    </div>


                </form>





                <div class="table-responsive">


                    <table class="table table-hover text-center align-middle">


                        <thead style="background:#0b2545;color:white">


                            <tr>

                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Estado</th>
                                <th>Acciones</th>


                            </tr>


                        </thead>



                        <tbody>


                            <?php while ($u = mysqli_fetch_assoc($resultado)) { ?>


                                <tr>


                                    <td><?= $u['IdUsuario'] ?></td>


                                    <td><?= htmlspecialchars($u['NombreCompleto']) ?></td>


                                    <td><?= htmlspecialchars($u['Correo']) ?></td>


                                    <td><?= $u['Telefono'] ?? "Sin asignar" ?></td>


                                    <td>

                                        <span class="badge bg-success">

                                            <?= $u['Estado'] ?? "Activo" ?>

                                        </span>


                                    </td>



                                    <td>



                                        <button class="btn btn-warning btn-sm">

                                            <i class="fas fa-eye"></i>

                                        </button>




                                        <form method="POST" style="display:inline">


                                            <input type="hidden" name="idUsuario" value="<?= $u['IdUsuario'] ?>">


                                            <button class="btn btn-danger btn-sm" name="eliminar_usuario"
                                                onclick="return confirm('¿Eliminar usuario?')">


                                                <i class="fas fa-trash"></i>


                                            </button>



                                        </form>



                                    </td>



                                </tr>



                            <?php } ?>



                        </tbody>


                    </table>


                </div>


            </div>


        </div>



    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>