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

$nombreUsuario = "Usuario";
$saldoUsuario = 0;

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$stmtUsuario = $conn->prepare(
    "SELECT Nombre, Saldo
     FROM usuario
     WHERE IdUsuario = ?"
);

$stmtUsuario->bind_param("i", $idUsuario);
$stmtUsuario->execute();

$resultadoUsuario = $stmtUsuario->get_result();

if ($resultadoUsuario->num_rows > 0) {
    $usuario = $resultadoUsuario->fetch_assoc();

    $nombreUsuario = $usuario["Nombre"];
    $saldoUsuario = $usuario["Saldo"];
}

$stmtUsuario->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de Usuario</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eaf2f8;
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
            align-items: center;
            gap: 15px;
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
            padding: 35px;
        }

        .fila {
            display: flex;
            gap: 25px;
            margin-bottom: 35px;
            text-align: center;
        }

        .caja {
            flex: 1;
            background: white;
            padding: 25px;
            box-shadow: 0 2px 8px #bbb;
        }

        .saldo {
            font-size: 35px;
            font-weight: bold;
        }

        .circulo {
            width: 130px;
            height: 130px;
            margin: auto;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            text-align: center;
        }

        .verde {
            border: 6px solid #1abc9c;
        }

        .rosa {
            border: 6px solid #fd79a8;
        }

        .rojo {
            border: 6px solid #ff7675;
        }
    </style>
</head>

<body>
    <aside>
        <h2>Ventanas</h2>
        <a href="inicio.php" class="activo">Inicio</a>
        <a href="Mensajeria.php">Mensajeria</a>
        <a href="Saldo.php">Saldo</a>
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
            <h1>Bienvenido <?php echo htmlspecialchars($nombreUsuario); ?></h1>

            <div class="fila">
                <div class="caja">
                    <h3>Estado: Activo</h3>
                    <input type="checkbox" checked>
                </div>

                <div class="caja">
                    <h3>Saldo actual</h3>
                    <p class="saldo">$<?php echo number_format($saldoUsuario, 2); ?></p>
                </div>

                <div class="caja">
                    <h3>Mensajes recientes</h3>
                    <p>Sin mensajes nuevos</p>
                </div>
            </div>

            <h2>Estadisticas de consumo</h2>

            <div class="fila">
                <div class="caja">
                    <div class="circulo verde">3.73 GB<br>de &infin;</div>
                    <h3>Navegacion</h3>
                </div>

                <div class="caja">
                    <div class="circulo rosa">2.58 GB<br>de &infin;</div>
                    <h3>Redes sociales</h3>
                </div>

                <div class="caja">
                    <div class="circulo rojo">17<br>de &infin;</div>
                    <h3>Minutos</h3>
                </div>
            </div>
        </div>
    </main>
</body>

</html>