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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $monto = floatval($_POST["monto"] ?? 0);
    $numeroTelefono = $_POST["numeroTelefono"] ?? "";

    if ($monto > 0 && $numeroTelefono != "") {

        $conn->begin_transaction();

        try {

            $stmt = $conn->prepare("INSERT INTO recarga(Monto,IdUsuario,NumeroTelefono) VALUES(?,?,?)");
            $stmt->bind_param("dis", $monto, $idUsuario, $numeroTelefono);
            $stmt->execute();

            $stmt = $conn->prepare("UPDATE usuario SET Saldo=Saldo+? WHERE IdUsuario=?");
            $stmt->bind_param("di", $monto, $idUsuario);
            $stmt->execute();

            $conn->commit();

            $mensaje = "Recarga realizada correctamente.";

        } catch (Exception $e) {

            $conn->rollback();
            $mensaje = "Error: " . $e->getMessage();

        }

    } else {

        $mensaje = "Selecciona número y monto.";

    }
}

$stmt = $conn->prepare("SELECT Nombre,Saldo FROM usuario WHERE IdUsuario=?");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

$nombreUsuario = $usuario["Nombre"];
$saldoUsuario = $usuario["Saldo"];

$stmt = $conn->prepare("SELECT NumeroTelefono FROM telefono WHERE IdUsuario=?");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$telefonos = $stmt->get_result();

$stmt = $conn->prepare("SELECT Monto,Fecha,NumeroTelefono FROM recarga WHERE IdUsuario=? ORDER BY Fecha DESC");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$historial = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Saldo</title>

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

        .logout {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 6px 12px;
            border: 1px solid white;
            border-radius: 5px;
        }

        .logout:hover {
            background: white;
            color: #0b2545;
        }

        .contenido {
            padding: 35px
        }

        table {
            width: 760px;
            border-collapse: collapse;
            background: white
        }

        th,
        td {
            border: 2px solid #222;
            padding: 12px;
            text-align: center
        }

        select {
            padding: 10px;
            width: 250px
        }

        .saldo {
            background: white;
            border: 2px solid #222;
            padding: 10px 30px;
            margin-left: 20px;
            font-weight: bold
        }

        button {
            margin-top: 20px;
            padding: 12px 60px;
            border: 0;
            border-radius: 25px;
            background: #0b5ca5;
            color: white;
            font-weight: bold
        }

        .mensaje {
            background: white;
            padding: 15px;
            width: 730px;
            margin-bottom: 20px
        }
    </style>

</head>

<body>

    <aside>
        <h2>Ventanas</h2>
        <a href="inicio.php">Inicio</a>
        <a href="Mensajeria.php">Mensajeria</a>
        <a href="Saldo.php" class="activo">Saldo</a>
        <a href="Configuracion.php">Configuracion</a>
        <a href="Perfil.php">Perfil</a>
    </aside>

    <main>

        <header>
            <span>Notificaciones</span>

            <a href="logout.php" class="logout">
                Salir
            </a>
        </header>

        <div class="contenido">

            <h1>Historial</h1>

            <table>
                <tr>
                    <th>Tipo</th>
                    <th>Numero</th>
                    <th>Fecha</th>
                    <th>Monto</th>
                </tr>

                <?php if ($historial->num_rows > 0) { ?>

                    <?php while ($row = $historial->fetch_assoc()) { ?>

                        <tr>
                            <td>Recarga</td>
                            <td>
                                <?php echo $row["NumeroTelefono"]; ?>
                            </td>
                            <td>
                                <?php echo $row["Fecha"]; ?>
                            </td>
                            <td>$
                                <?php echo number_format($row["Monto"], 2); ?>
                            </td>
                        </tr>

                    <?php }
                } else { ?>

                    <tr>
                        <td colspan="4">No hay recargas registradas.</td>
                    </tr>

                <?php } ?>

            </table>

            <h1>Recargar</h1>

            <?php if ($mensaje != "") { ?>
                <div class="mensaje">
                    <?php echo $mensaje; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <select name="numeroTelefono" required>
                    <option value="">Seleccione número</option>

                    <?php while ($tel = $telefonos->fetch_assoc()) { ?>
                        <option value="<?php echo $tel["NumeroTelefono"]; ?>">
                            <?php echo $tel["NumeroTelefono"]; ?>
                        </option>
                    <?php } ?>

                </select>

                <select name="monto" required>
                    <option value="">Seleccione monto</option>
                    <option value="50">$50</option>
                    <option value="100">$100</option>
                    <option value="150">$150</option>
                    <option value="200">$200</option>
                    <option value="500">$500</option>
                </select>

                <span class="saldo">
                    Saldo: $
                    <?php echo number_format($saldoUsuario, 2); ?>
                </span>

                <br>

                <button type="submit">Recargar</button>

            </form>

        </div>

    </main>

</body>

</html>