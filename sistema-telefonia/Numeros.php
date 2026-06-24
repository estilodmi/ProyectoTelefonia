<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 'usuario') {
    header("Location: sesion.php");
    exit();
}

$idUsuario = $_SESSION['IdUsuario'];

$conn = new mysqli("localhost", "root", "", "telefonia");

if ($conn->connect_error) {
    die("Error de conexion: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar_numero"])) {

    $numeroEliminar = $_POST["numero"] ?? "";

    $conn->begin_transaction();

    try {

        $stmt = $conn->prepare("DELETE FROM mensaje WHERE NumeroEmisor=? OR NumeroReceptor=?");
        $stmt->bind_param("ss", $numeroEliminar, $numeroEliminar);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM desvio_llamada WHERE NumeroTelefono=? OR NumeroDestino=?");
        $stmt->bind_param("ss", $numeroEliminar, $numeroEliminar);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM recarga WHERE NumeroTelefono=?");
        $stmt->bind_param("s", $numeroEliminar);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM telefono WHERE NumeroTelefono=? AND IdUsuario=?");
        $stmt->bind_param("si", $numeroEliminar, $idUsuario);
        $stmt->execute();

        $conn->commit();
        $mensaje = "Numero eliminado correctamente.";

    } catch (Exception $e) {

        $conn->rollback();
        $mensaje = "Error: " . $e->getMessage();

    }
}


$stmt = $conn->prepare("SELECT NumeroTelefono,Estado,Modelo,DesvioActivo FROM telefono WHERE IdUsuario=? ORDER BY NumeroTelefono ASC");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();

$numeros = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Numeros asociados</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #dcecf8;
            display: flex
        }

        aside {
            width: 230px;
            min-height: 100vh;
            background: #0b2545
        }

        aside h2 {
            margin: 0;
            padding: 18px;
            background: white;
            text-align: center
        }

        aside a {
            display: block;
            padding: 18px 25px;
            color: white;
            text-decoration: none
        }

        aside a:hover,
        .activo {
            background: #e0e0e0;
            color: black;
            font-weight: bold
        }

        main {
            width: 100%
        }

        header {
            background: #0b2545;
            color: white;
            padding: 18px;
            text-align: right
        }

        .contenido {
            padding: 35px
        }

        .caja,
        .mensaje {
            width: 850px;
            background: white;
            padding: 22px;
            box-shadow: 0 2px 8px #bbb;
            margin-bottom: 20px
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            border: 1px solid #777;
            padding: 12px;
            text-align: center
        }

        button,
        .boton {
            padding: 9px 18px;
            border: 0;
            border-radius: 20px;
            background: #0b5ca5;
            color: white;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer
        }

        .rojo {
            background: #ff3131
        }

        .gris {
            background: #6c757d
        }
    </style>

</head>

<body>

    <aside>
        <h2>Ventanas</h2>
        <a href="Inicio.php">Inicio</a>
        <a href="Mensajeria.php">Mensajeria</a>
        <a href="Saldo.php">Saldo</a>
        <a href="Configuracion.php">Configuracion</a>
        <a href="Perfil.php" class="activo">Perfil</a>
    </aside>

    <main>

        <header>Notificaciones | Salir</header>

        <div class="contenido">

            <h1>Numeros asociados</h1>

            <?php if ($mensaje != "") { ?>
                <div class="mensaje">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php } ?>

            <div class="caja">

                <h2>Mis telefonos</h2>

                <a href="VincularNumero.php" class="boton">Agregar numero</a>

                <br><br>

                <table>

                    <tr>
                        <th>Numero</th>
                        <th>Modelo</th>
                        <th>Estado</th>
                        <th>Desvio</th>
                        <th>Accion</th>
                    </tr>

                    <?php if ($numeros->num_rows > 0) { ?>

                        <?php while ($row = $numeros->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    <?php echo $row["NumeroTelefono"]; ?>
                                </td>

                                <td>
                                    <?php echo $row["Modelo"] ?: "Sin modelo"; ?>
                                </td>

                                <td>
                                    <?php echo $row["Estado"] ?: "Sin estado"; ?>
                                </td>

                                <td>
                                    <?php echo $row["DesvioActivo"] ? "Activo" : "Inactivo"; ?>
                                </td>

                                <td>

                                    <form method="POST">

                                        <input type="hidden" name="numero" value="<?php echo $row["NumeroTelefono"]; ?>">

                                        <button name="eliminar_numero" class="rojo">
                                            Dar de baja
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="5">No tienes numeros asociados.</td>
                        </tr>

                    <?php } ?>

                </table>

                <br>

                <a href="Perfil.php" class="boton gris">Volver al perfil</a>

            </div>

        </div>

    </main>

</body>

</html>