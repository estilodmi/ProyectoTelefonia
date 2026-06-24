<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 'usuario') {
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
$stmtTelefono = $conn->prepare(
    "SELECT NumeroTelefono,Estado,DesvioActivo
 FROM telefono
 WHERE IdUsuario=?
 LIMIT 1"
);
$stmtTelefono->bind_param("i", $idUsuario);
$stmtTelefono->execute();
$resultadoTelefono = $stmtTelefono->get_result();
$numeroTelefono = "";
$estadoTelefono = "Activo";
$desvioActivo = 0;
if ($resultadoTelefono->num_rows > 0) {
    $telefono = $resultadoTelefono->fetch_assoc();
    $numeroTelefono = $telefono["NumeroTelefono"];
    $estadoTelefono = $telefono["Estado"] ?: "Activo";
    $desvioActivo = intval($telefono["DesvioActivo"]);
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && $numeroTelefono != "") {
    if (isset($_POST["actualizar_estado"])) {
        $nuevoEstado = isset($_POST["estado"]) ? "Activo" : "Inactivo";
        $stmt = $conn->prepare(
            "UPDATE telefono
         SET Estado=?
         WHERE NumeroTelefono=?"
        );
        $stmt->bind_param("ss", $nuevoEstado, $numeroTelefono);
        $stmt->execute();
        $estadoTelefono = $nuevoEstado;
        $mensaje = "Estado actualizado correctamente.";
    }
    if (isset($_POST["actualizar_desvio"])) {
        $nuevoDesvio = isset($_POST["desvio_activo"]) ? 1 : 0;
        $numeroDestino = $_POST["numero_destino"] ?? "";
        $estadoDesvio = $_POST["estado_desvio"] ?? "Siempre";
        $stmt = $conn->prepare(
            "UPDATE telefono
         SET DesvioActivo=?
         WHERE NumeroTelefono=?"
        );
        $stmt->bind_param("is", $nuevoDesvio, $numeroTelefono);
        $stmt->execute();
        if ($nuevoDesvio == 1 && $numeroDestino != "") {
            $stmtExiste = $conn->prepare(
                "SELECT NumeroTelefono
             FROM telefono
             WHERE NumeroTelefono=?"
            );
            $stmtExiste->bind_param("s", $numeroDestino);
            $stmtExiste->execute();
            $existe = $stmtExiste->get_result();
            if ($existe->num_rows > 0) {
                $stmt = $conn->prepare(
                    "INSERT INTO desvio_llamada
                (NumeroTelefono,NumeroDestino,Estado)
                VALUES(?,?,?)"
                );
                $stmt->bind_param(
                    "sss",
                    $numeroTelefono,
                    $numeroDestino,
                    $estadoDesvio
                );
                $stmt->execute();
                $mensaje = "Desvio configurado correctamente.";
            } else {
                $mensaje = "El numero destino no existe.";
            }
        } else {
            $mensaje = "Configuracion de desvio actualizada.";
        }
        $desvioActivo = $nuevoDesvio;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Configuracion</title>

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
            text-align: right;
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
            gap: 30px;
        }

        .columna {
            width: 420px;
        }

        .caja {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px #bbb;
        }

        input,
        select {
            padding: 10px;
            margin: 8px 0;
        }

        input[type="checkbox"] {
            width: 45px;
            height: 25px;
            accent-color: #7ed957;
        }

        button {
            padding: 10px 18px;
            border: none;
            background: #0b5ca5;
            color: white;
            font-weight: bold;
        }

        .cancelar {
            background: #ff7675;
            color: black;
        }

        .mensaje {
            background: white;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px #bbb;
        }
    </style>
</head>

<body>
    <aside>
        <h2>Ventanas</h2>
        <a href="Inicio.php">Inicio</a>
        <a href="Mensajeria.php">Mensajeria</a>
        <a href="Saldo.php">Saldo</a>
        <a href="Configuracion.php" class="activo">Configuracion</a>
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
            <h1>Configuracion</h1>

            <?php if ($mensaje != ""): ?>
                <div class="mensaje"><?php echo htmlspecialchars($mensaje); ?></div>
            <?php endif; ?>

            <?php if ($numeroTelefono == ""): ?>
                <div class="mensaje">Este usuario no tiene un telefono registrado.</div>
            <?php endif; ?>

            <div class="fila">
                <div class="columna">
                    <form method="POST" class="caja">
                        <h3>Estado: <?php echo htmlspecialchars($estadoTelefono); ?></h3>

                        <input type="checkbox" name="estado" <?php echo $estadoTelefono == "Activo" ? "checked" : ""; ?>>

                        <br>
                        <button type="submit" name="actualizar_estado">Guardar estado</button>
                    </form>

                    <form method="POST" class="caja">
                        <h3>Activar notificaciones</h3>

                        <input type="checkbox" name="notificaciones" checked>

                        <br>
                        <button type="submit" name="actualizar_notificaciones">Guardar notificaciones</button>
                    </form>

                    <div class="caja">
                        <h3>Editar Estado</h3>
                        <input type="text" value="<?php echo htmlspecialchars($estadoTelefono); ?>" disabled>
                    </div>
                </div>

                <div class="columna">
                    <form method="POST" class="caja">
                        <h3>Desvio de llamadas: <?php echo $desvioActivo ? "Activo" : "Inactivo"; ?></h3>

                        <input type="checkbox" name="desvio_activo" <?php echo $desvioActivo ? "checked" : ""; ?>>

                        <br>

                        <select name="estado_desvio">
                            <option value="Siempre">Siempre</option>
                            <option value="Ocupado">Ocupado</option>
                            <option value="Sin respuesta">Sin respuesta</option>
                        </select>

                        <br>

                        <input type="text" name="numero_destino" placeholder="Telefono de destino">

                        <br>

                        <select name="tiempo_espera">
                            <option>Siempre</option>
                            <option>5 segundos</option>
                            <option>10 segundos</option>
                            <option>15 segundos</option>
                        </select>

                        <br><br>

                        <button type="submit" name="actualizar_desvio">Guardar</button>
                        <button type="reset" class="cancelar">Cancelar</button>
                    </form>

                    <p>
                        Ingrese un numero de destino valido. Debe ser diferente de su numero.
                    </p>
                </div>
            </div>
        </div>
    </main>
</body>

</html>