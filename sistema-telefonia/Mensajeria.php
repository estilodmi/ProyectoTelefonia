<?php
session_start();

mysqli_report(
    MYSQLI_REPORT_ERROR |
    MYSQLI_REPORT_STRICT
);

$host = "localhost";
$user = "root";
$pass = "";
$db = "Telefonia";

$conn = new mysqli(
    $host,
    $user,
    $pass,
    $db
);

$conn->set_charset("utf8mb4");

$buscar =
    isset($_GET["buscar"])
    ? trim($_GET["buscar"])
    : "";

$chat_id =
    isset($_GET["chat_id"])
    ? intval($_GET["chat_id"])
    : 0;

$idUsuarioActual =
    $_SESSION["IdUsuario"];
/* ==========================
   ENVIAR MENSAJE
========================== */

if (
    isset($_POST["enviar"])
    &&
    $chat_id > 0
) {

    $contenido =
        trim($_POST["mensaje"]);

    if ($contenido != "") {

        $stmtMiTelefono =
            $conn->prepare(
                "SELECT NumeroTelefono
                 FROM TELEFONO
                 WHERE IdUsuario=?"
            );

        $stmtMiTelefono->bind_param(
            "i",
            $idUsuarioActual
        );

        $stmtMiTelefono->execute();

        $miTelefono =
            $stmtMiTelefono
            ->get_result()
            ->fetch_assoc();

        $stmtContacto =
            $conn->prepare(
                "SELECT NumeroTelefono
                 FROM TELEFONO
                 WHERE IdUsuario=?"
            );

        $stmtContacto->bind_param(
            "i",
            $chat_id
        );

        $stmtContacto->execute();

        $telefonoContacto =
            $stmtContacto
            ->get_result()
            ->fetch_assoc();

        if (
            $miTelefono &&
            $telefonoContacto
        ) {

            $numeroEmisor =
                $miTelefono["NumeroTelefono"];

            $numeroReceptor =
                $telefonoContacto["NumeroTelefono"];

            $fecha = date("Y-m-d");
            $hora = date("H:i:s");

            /* ==========================
               OBTENER TARIFA
            ========================== */

            $stmtTarifa = $conn->prepare(
                "SELECT Costo
                 FROM TARIFA
                 ORDER BY IdTarifa ASC
                 LIMIT 1"
            );

            $stmtTarifa->execute();

            $tarifa =
                $stmtTarifa
                ->get_result()
                ->fetch_assoc();

            $costo =
                $tarifa
                ? $tarifa["Costo"]
                : 0;

            /* ==========================
               VERIFICAR SALDO
            ========================== */

            $stmtSaldo = $conn->prepare(
                "SELECT Saldo
                 FROM USUARIO
                 WHERE IdUsuario=?"
            );

            $stmtSaldo->bind_param(
                "i",
                $idUsuarioActual
            );

            $stmtSaldo->execute();

            $saldoUsuario =
                $stmtSaldo
                ->get_result()
                ->fetch_assoc();

            $saldoActual =
                $saldoUsuario["Saldo"];

            if ($saldoActual < $costo) {

                echo "
                <script>
                    alert('Saldo insuficiente para enviar el mensaje');
                    window.location='Mensajeria.php?chat_id=$chat_id';
                </script>
                ";

                exit();

            } else {

                /* ==========================
                   GUARDAR MENSAJE
                ========================== */

                $stmtInsert =
                    $conn->prepare(
                        "INSERT INTO MENSAJE
                        (
                            NumeroEmisor,
                            NumeroReceptor,
                            Contenido,
                            Fecha,
                            Hora,
                            Costo
                        )
                        VALUES
                        (?, ?, ?, ?, ?, ?)"
                    );

                $stmtInsert->bind_param(
                    "sssssd",
                    $numeroEmisor,
                    $numeroReceptor,
                    $contenido,
                    $fecha,
                    $hora,
                    $costo
                );

                $stmtInsert->execute();

                /* ==========================
                   DESCONTAR SALDO
                ========================== */

                $stmtDescontar =
                    $conn->prepare(
                        "UPDATE USUARIO
                         SET Saldo = Saldo - ?
                         WHERE IdUsuario=?"
                    );

                $stmtDescontar->bind_param(
                    "di",
                    $costo,
                    $idUsuarioActual
                );

                $stmtDescontar->execute();

                header(
                    "Location: Mensajeria.php?chat_id=" .
                    $chat_id
                );

                exit();
            }
        }
    }
}
/* ==========================
   CONTACTOS
========================== */

if ($buscar != "") {

    $stmtContactos =
        $conn->prepare(
            "SELECT IdUsuario, Nombre
             FROM USUARIO
             WHERE Nombre LIKE ?
             AND IdUsuario <> ?
             ORDER BY Nombre ASC"
        );

    $like = "%" . $buscar . "%";

    $stmtContactos->bind_param(
        "si",
        $like,
        $idUsuarioActual
    );

} else {

    $stmtContactos =
        $conn->prepare(
            "SELECT IdUsuario, Nombre
             FROM USUARIO
             WHERE IdUsuario <> ?
             ORDER BY Nombre ASC"
        );

    $stmtContactos->bind_param(
        "i",
        $idUsuarioActual
    );
}

$stmtContactos->execute();

$contactos =
    $stmtContactos->get_result();
/* ==========================
NOMBRE DEL CHAT
========================== */

$nombreChat =
    "Selecciona un contacto";

if ($chat_id > 0) {

    $stmtNombre =
        $conn->prepare(
            "SELECT Nombre
             FROM USUARIO
             WHERE IdUsuario=?"
        );

    $stmtNombre->bind_param(
        "i",
        $chat_id
    );

    $stmtNombre->execute();

    $resultadoNombre =
        $stmtNombre->get_result();

    if (
        $resultadoNombre->num_rows > 0
    ) {

        $nombreChat =
            $resultadoNombre
                ->fetch_assoc()["Nombre"];
    }
}
/* ==========================
   CONVERSACIÓN
========================== */

$mensajes = null;

$numeroActual = "";
$numeroContacto = "";

if ($chat_id > 0) {

    /* Teléfono del usuario logueado */

    $stmtMiTelefono =
        $conn->prepare(
            "SELECT NumeroTelefono
             FROM TELEFONO
             WHERE IdUsuario=?"
        );

    $stmtMiTelefono->bind_param(
        "i",
        $idUsuarioActual
    );

    $stmtMiTelefono->execute();

    $miTelefono =
        $stmtMiTelefono
            ->get_result()
            ->fetch_assoc();

    /* Teléfono del contacto */

    $stmtTelefonoContacto =
        $conn->prepare(
            "SELECT NumeroTelefono
             FROM TELEFONO
             WHERE IdUsuario=?"
        );

    $stmtTelefonoContacto->bind_param(
        "i",
        $chat_id
    );

    $stmtTelefonoContacto->execute();

    $telefonoContacto =
        $stmtTelefonoContacto
            ->get_result()
            ->fetch_assoc();

    if (
        $miTelefono &&
        $telefonoContacto
    ) {

        $numeroActual =
            $miTelefono["NumeroTelefono"];

        $numeroContacto =
            $telefonoContacto["NumeroTelefono"];

        $stmtMensajes =
            $conn->prepare(
                "SELECT *
                 FROM MENSAJE
                 WHERE
                 (
                    NumeroEmisor = ?
                    AND
                    NumeroReceptor = ?
                 )
                 OR
                 (
                    NumeroEmisor = ?
                    AND
                    NumeroReceptor = ?
                 )
                 ORDER BY Fecha ASC,
                          Hora ASC"
            );

        $stmtMensajes->bind_param(
            "ssss",
            $numeroActual,
            $numeroContacto,
            $numeroContacto,
            $numeroActual
        );

        $stmtMensajes->execute();

        $mensajes =
            $stmtMensajes->get_result();
    }
}
?>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mensajería</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #eaf2f8;
            display: flex;
            min-height: 100vh;
        }

        /* ==========================
           SIDEBAR
        ========================== */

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
            transition: .3s;
        }

        aside a:hover,
        .activo {
            background: #e0e0e0;
            color: black;
            font-weight: bold;
        }

        /* ==========================
           CONTENIDO
        ========================== */

        main {
            flex: 1;
        }

        header {
            background: #0b2545;
            color: white;
            padding: 18px;
            display: flex;
            justify-content: space-between;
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
            padding: 30px;
        }

        .fila {
            display: flex;
            gap: 25px;
        }

        .contactos {
            width: 30%;
        }

        .chat {
            width: 70%;
        }

        .caja {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .15);
        }

        /* ==========================
           BUSCADOR
        ========================== */

        input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            padding: 10px 15px;
            background: #0b2545;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #12386a;
        }

        /* ==========================
           CONTACTOS
        ========================== */

        .contacto {
            display: block;
            padding: 12px;
            color: black;
            text-decoration: none;
            border-bottom: 1px solid #ddd;
        }

        .contacto:hover {
            background: #f1f5f9;
        }

        .contacto-seleccionado {
            background: #dbeafe;
            font-weight: bold;
        }

        /* ==========================
           MENSAJES
        ========================== */

        .mensajes {
            margin-top: 15px;
            background: #f8fafc;
            border-radius: 10px;
            padding: 20px;
            min-height: 400px;

            display: flex;
            flex-direction: column;
            gap: 12px;

            overflow-y: auto;
        }

        .mensaje {
            padding: 12px;
            border-radius: 12px;
            max-width: 75%;
            word-wrap: break-word;
        }

        /* Mensajes enviados */

        .enviado {
            background: #0b2545;
            color: white;
            align-self: flex-end;
        }

        /* Mensajes recibidos */

        .recibido {
            background: #6c757d;
            color: white;
            align-self: flex-start;
        }

        .info {
            font-size: 11px;
            margin-top: 8px;
            opacity: .9;
        }

        /* ==========================
           ENTRADA MENSAJE
        ========================== */

        .entrada {
            margin-top: 15px;
        }

        .entrada form {
            display: flex;
            gap: 10px;
        }

        .entrada input {
            flex: 1;
            padding: 12px;
        }

        /* ==========================
           RESPONSIVE
        ========================== */

        @media(max-width:900px) {

            .fila {
                flex-direction: column;
            }

            .contactos,
            .chat {
                width: 100%;
            }

        }
    </style>

</head>

<body>

    <aside>

        <h2>Ventanas</h2>

        <a href="Inicio.php">
            Inicio
        </a>

        <a href="Mensajeria.php" class="activo">
            Mensajería
        </a>

        <a href="Saldo.php">
            Saldo
        </a>

        <a href="Configuracion.php">
            Configuración
        </a>

        <a href="Perfil.php">
            Perfil
        </a>

    </aside>

    <main>

        <header>

            <span>
                Notificaciones
            </span>

            <a href="logout.php" class="logout">

                Salir

            </a>

        </header>

        <div class="contenido">

            <h1>
                Mensajería
            </h1>

            <br>

            <div class="fila">

                <!-- CONTACTOS -->

                <section class="contactos caja">

                    <h2>
                        Contactos
                    </h2>

                    <br>

                    <form method="GET">

                        <?php if ($chat_id > 0) { ?>

                            <input type="hidden" name="chat_id" value="<?php echo $chat_id; ?>">

                        <?php } ?>

                        <input type="text" name="buscar" placeholder="Buscar contacto"
                            value="<?php echo htmlspecialchars($buscar); ?>">

                        <button type="submit">
                            Buscar
                        </button>

                    </form>

                    <br>

                    <?php
                    while (
                        $row =
                        $contactos->fetch_assoc()
                    ) {
                        ?>

                        <a class="contacto <?php echo ($chat_id == $row['IdUsuario']) ? 'contacto-seleccionado' : ''; ?>"
                            href="?chat_id=<?php echo $row['IdUsuario']; ?>">

                            <?php
                            echo htmlspecialchars(
                                $row['Nombre']
                            );
                            ?>

                            <br>

                            <small>
                                Ver conversación
                            </small>

                        </a>

                    <?php } ?>

                </section>

                <!-- CHAT -->

                <section class="chat caja">

                    <h2>

                        <?php
                        echo htmlspecialchars(
                            $nombreChat
                        );
                        ?>

                    </h2>

                    <div class="mensajes"></div>
                    <?php

                    if ($chat_id <= 0) {

                        echo "
    <p>
        Selecciona un contacto
        para ver la conversación.
    </p>
    ";

                    } elseif (
                        $mensajes &&
                        $mensajes->num_rows > 0
                    ) {

                        while (
                            $msg =
                            $mensajes->fetch_assoc()
                        ) {

                            ?>

                            <div class="
            mensaje
            <?php

            echo (
                $msg["NumeroEmisor"]
                ==
                $numeroActual
            )
                ? "enviado"
                : "recibido";

            ?>
        ">

                                <?php
                                echo nl2br(
                                    htmlspecialchars(
                                        $msg["Contenido"]
                                    )
                                );
                                ?>

                                <div class="info">

                                    <?php
                                    echo htmlspecialchars(
                                        $msg["Fecha"]
                                    );
                                    ?>

                                    -

                                    <?php
                                    echo htmlspecialchars(
                                        $msg["Hora"]
                                    );
                                    ?>

                                    <br>

                                    Emisor:

                                    <?php
                                    echo htmlspecialchars(
                                        $msg["NumeroEmisor"]
                                    );
                                    ?>

                                    <br>

                                    Receptor:

                                    <?php
                                    echo htmlspecialchars(
                                        $msg["NumeroReceptor"]
                                    );
                                    ?>

                                    <?php
                                    if (
                                        !empty(
                                        $msg["Costo"]
                                    )
                                    ) {
                                        ?>

                                        <br>

                                        Costo:

                                        $
                                        <?php
                                        echo htmlspecialchars(
                                            $msg["Costo"]
                                        );
                                        ?>

                                        <?php
                                    }
                                    ?>

                                </div>

                            </div>

                            <?php

                        }

                    } else {

                        echo "
    <p>
        No existen mensajes
        entre estos usuarios.
    </p>
    ";

                    }

                    ?>

            </div>
            <div class="entrada">

                <?php if ($chat_id > 0) { ?>

                    <form method="POST">

                        <input type="text" name="mensaje" placeholder="Escribe un mensaje..." required>

                        <button type="submit" name="enviar">

                            Enviar

                        </button>

                    </form>

                <?php } else { ?>

                    <input type="text" placeholder="Selecciona un contacto..." disabled>

                <?php } ?>

            </div>

            </section>

        </div>

        </div>

    </main>

</body>

</html>