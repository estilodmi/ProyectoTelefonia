<?php
session_start();

// CONFIGURACIÓN DE LA CONEXIÓN
$host = "localhost";
$user = "root";
$pass = "";
$db = "telefonia";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$mensaje_alerta = "";

// PROCESAMIENTO DEL FORMULARIO
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario_input = trim($_POST['usuario']);
    $password_input = trim($_POST['password']);

    if (!empty($usuario_input) && !empty($password_input)) {



        $stmtAdmin = $conn->prepare(
            "SELECT IdAdministrador,
                    Nombre,
                    Correo,
                    Contrasena
             FROM administrador
             WHERE Correo = ?"
        );

        if (!$stmtAdmin) {
            die("Error en la consulta: " . $conn->error);
        }

        $stmtAdmin->bind_param("s", $usuario_input);
        $stmtAdmin->execute();

        $resultadoAdmin = $stmtAdmin->get_result();

        if ($resultadoAdmin->num_rows > 0) {

            $admin = $resultadoAdmin->fetch_assoc();

            if (password_verify($password_input, $admin['Contrasena'])) {

                $_SESSION['IdAdministrador'] = $admin['IdAdministrador'];
                $_SESSION['Nombre'] = $admin['Nombre'];
                $_SESSION['Correo'] = $admin['Correo'];
                $_SESSION['tipo'] = 'admin';

                header("Location: inicioAdmin.php");
                exit();

            } else {

                $mensaje_alerta = "<font color='red'><b>Contraseña incorrecta.</b></font>";
            }

        } else {



            $stmtUsuario = $conn->prepare(
                "SELECT IdUsuario,
                        Nombre,
                        Correo,
                        Contrasena
                 FROM usuario
                 WHERE Correo = ?"
            );

            if (!$stmtUsuario) {
                die("Error en la consulta: " . $conn->error);
            }

            $stmtUsuario->bind_param("s", $usuario_input);
            $stmtUsuario->execute();

            $resultadoUsuario = $stmtUsuario->get_result();

            if ($resultadoUsuario->num_rows > 0) {

                $usuario = $resultadoUsuario->fetch_assoc();

                if (password_verify($password_input, $usuario['Contrasena'])) {

                    $_SESSION['IdUsuario'] = $usuario['IdUsuario'];
                    $_SESSION['Nombre'] = $usuario['Nombre'];
                    $_SESSION['Correo'] = $usuario['Correo'];
                    $_SESSION['tipo'] = 'usuario';

                    header("Location: inicio.php");
                    exit();

                } else {

                    $mensaje_alerta = "<font color='red'><b>Contraseña incorrecta.</b></font>";
                }

            } else {

                $mensaje_alerta = "<font color='red'><b>El usuario o correo no está registrado.</b></font>";
            }

            $stmtUsuario->close();
        }

        $stmtAdmin->close();

    } else {

        $mensaje_alerta = "<font color='red'><b>Por favor, llena todos los campos.</b></font>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión</title>
</head>

<body bgcolor="#f0f2f5">

    <table width="100%" height="600" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center" valign="middle">

                <table width="400" bgcolor="#e3effd" border="0" cellspacing="0" cellpadding="30">
                    <tr>
                        <td align="center">

                            <font face="sans-serif" size="6" color="#063970">
                                <b>Inicio de Sesión</b>
                            </font>

                            <br><br>

                            <table width="100%" bgcolor="#ffffff" border="0" cellspacing="0" cellpadding="30">
                                <tr>
                                    <td>

                                        <form action="" method="POST">

                                            <?php if (!empty($mensaje_alerta)): ?>
                                                <table width="100%" border="0" cellspacing="0" cellpadding="5">
                                                    <tr>
                                                        <td align="center">
                                                            <font face="sans-serif" size="2">
                                                                <?php echo $mensaje_alerta; ?>
                                                            </font>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <br>
                                            <?php endif; ?>

                                            <table width="100%" bgcolor="#dcdcdc" border="0" cellspacing="0"
                                                cellpadding="10">
                                                <tr>
                                                    <td width="30" align="center">
                                                        <font size="5">&#128100;</font>
                                                    </td>
                                                    <td>
                                                        <input type="text" name="usuario" placeholder="Usuario o Correo"
                                                            required size="25"
                                                            value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>">
                                                    </td>
                                                </tr>
                                            </table>

                                            <br>

                                            <table width="100%" bgcolor="#dcdcdc" border="0" cellspacing="0"
                                                cellpadding="10">
                                                <tr>
                                                    <td width="30" align="center">
                                                        <font size="5">&#128274;</font>
                                                    </td>
                                                    <td>
                                                        <input type="password" name="password" placeholder="Contraseña"
                                                            required size="25">
                                                    </td>
                                                </tr>
                                            </table>

                                            <br>

                                            <table width="100%" bgcolor="#0d4b8e" border="0" cellspacing="0"
                                                cellpadding="0">
                                                <tr>
                                                    <td align="center">
                                                        <input type="submit" value="Iniciar sesión"
                                                            style="width:100%; background:transparent; border:none; color:white; padding:15px; font-size:18px; font-weight:bold; cursor:pointer;">
                                                    </td>
                                                </tr>
                                            </table>

                                            <br><br>

                                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                <tr>
                                                    <td align="center">
                                                        <font face="sans-serif" size="3">

                                                            <b>¿Olvidaste tu contraseña?</b>

                                                            <br><br>

                                                            ¿No tienes una cuenta?
                                                            <a href="registro.php">
                                                                <font color="#00bcd4">
                                                                    <b>Regístrate aquí</b>
                                                                </font>
                                                            </a>

                                                        </font>
                                                    </td>
                                                </tr>
                                            </table>

                                        </form>

                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>

</html>