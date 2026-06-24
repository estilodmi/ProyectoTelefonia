<?php
session_start();

if (
    !isset($_SESSION['tipo']) ||
    $_SESSION['tipo'] !== 'usuario'
) {
    header("Location: sesion.php");
    exit();
}

$idUsuario = $_SESSION['IdUsuario'];

$host = "localhost";
$user = "root";
$pass = "";
$db = "telefonia";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexion: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $numero = trim($_POST["numero"] ?? "");
    $modelo = trim($_POST["modelo"] ?? "");

    $estado = "Activo";
    $desvioActivo = 0;

    if ($numero == "") {

        $mensaje = "El numero telefonico es obligatorio.";

    } elseif (!preg_match('/^[0-9]{10}$/', $numero)) {

        $mensaje = "El numero debe contener exactamente 10 digitos.";

    } else {

        $stmtExiste = $conn->prepare(
            "SELECT NumeroTelefono
             FROM telefono
             WHERE NumeroTelefono = ?"
        );

        $stmtExiste->bind_param("s", $numero);
        $stmtExiste->execute();

        $existe = $stmtExiste->get_result();

        if ($existe->num_rows > 0) {

            $mensaje = "Ese numero ya esta registrado.";

        } else {

            $stmtInsert = $conn->prepare(
                "INSERT INTO telefono
                (NumeroTelefono, Estado, Modelo, DesvioActivo, IdUsuario)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmtInsert->bind_param(
                "sssii",
                $numero,
                $estado,
                $modelo,
                $desvioActivo,
                $idUsuario
            );

            if ($stmtInsert->execute()) {
                $mensaje = "Numero vinculado correctamente.";
            } else {
                $mensaje = "No se pudo vincular el numero.";
            }

            $stmtInsert->close();
        }

        $stmtExiste->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Vincular numero</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #dcecf8;
            display: flex;
        }

        aside {
            width: 230px;
            min-height: 100vh;
            background: #0b2545;
        }

        aside h2 {
            margin: 0;
            padding: 18px;
            background: white;
            text-align: center;
        }

        aside a {
            display: block;
            padding: 18px 25px;
            color: white;
            text-decoration: none;
        }

        aside a:hover,
        .activo {
            background: #e0e0e0;
            color: black;
            font-weight: bold;
        }

        main {
            width: 100%;
        }

        header {
            background: #0b2545;
            color: white;
            padding: 18px;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            align-items: center;
        }

        .logout {
            color: white;
            text-decoration: none;
            border: 1px solid white;
            padding: 6px 12px;
            border-radius: 5px;
            font-weight: bold;
        }

        .logout:hover {
            background: white;
            color: #0b2545;
        }

        .contenido {
            padding: 35px;
        }

        form,
        .mensaje {
            width: 580px;
            background: white;
            padding: 25px;
            box-shadow: 0 2px 8px #bbb;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 8px 0 18px 0;
            border: 2px solid #0b5ca5;
            border-radius: 20px;
            background: #d9d9d9;
        }

        button,
        .boton {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            background: #0b5ca5;
            color: white;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .gris {
            background: #6c757d;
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
        <header>
            <span><?php echo htmlspecialchars($_SESSION['Nombre']); ?></span>
            <a href="logout.php" class="logout">Salir</a>
        </header>
        <div class="contenido">
            <h1>Vincular otro numero</h1>

            <?php if ($mensaje != ""): ?>
                <div class="mensaje">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <label>Numero telefonico</label><br>
                <input type="text" name="numero" placeholder="Ej. 5551234567" required>

                <br>

                <label>Modelo del telefono</label><br>
                <input type="text" name="modelo" placeholder="Ej. Samsung A54">

                <br>

                <button type="submit">Vincular numero</button>
                <a href="Perfil.php" class="boton gris">Volver</a>
            </form>
        </div>
    </main>
</body>

</html>