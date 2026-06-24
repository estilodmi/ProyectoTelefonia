<?php
// CONFIGURACIÓN DE LA CONEXIÓN
$host = "localhost";
$user = "root";
$pass = "";
$db   = "telefonia";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$mensaje_alerta = "";

// PROCESAMIENTO DEL FORMULARIO
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (
        !empty($nombre) &&
        !empty($apellidos) &&
        !empty($email) &&
        !empty($password) &&
        !empty($confirm_password)
    ) {

        if ($password !== $confirm_password) {

            $mensaje_alerta = "<font color='red'><b>Las contraseñas no coinciden.</b></font>";

        } else {

            // Verificar si el correo ya existe
            $stmtCheck = $conn->prepare(
                "SELECT IdUsuario
                 FROM usuario
                 WHERE Correo = ?"
            );

            $stmtCheck->bind_param("s", $email);
            $stmtCheck->execute();

            $resCheck = $stmtCheck->get_result();

            if ($resCheck->num_rows > 0) {

                $mensaje_alerta = "<font color='red'><b>El correo electrónico ya está registrado.</b></font>";

            } else {

                // Encriptar contraseña
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $stmtInsert = $conn->prepare(
                    "INSERT INTO usuario
                    (Nombre, Apellidos, Correo, Contrasena, Saldo)
                    VALUES (?, ?, ?, ?, 0.00)"
                );

                $stmtInsert->bind_param(
                    "ssss",
                    $nombre,
                    $apellidos,
                    $email,
                    $passwordHash
                );

                if ($stmtInsert->execute()) {

                    $mensaje_alerta = "<font color='green'><b>¡Cuenta creada con éxito! Ya puedes iniciar sesión.</b></font>";

                } else {

                    $mensaje_alerta = "<font color='red'><b>Error al registrar el usuario.</b></font>";

                }

                $stmtInsert->close();
            }

            $stmtCheck->close();
        }

    } else {

        $mensaje_alerta = "<font color='red'><b>Por favor, completa todos los campos.</b></font>";

    }
}

$conn->close();
?>
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Registro</title>
</head>
<body bgcolor="#f0f2f5">

    <table width="100%" height="650" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center" valign="middle">

                <table width="480" bgcolor="#e3effd" border="0" cellspacing="0" cellpadding="30">
                    <tr>
                        <td align="center">
                            
                            <font face="sans-serif" size="6" color="#063970">
                                <b>Formulario de registro</b>
                            </font>
                            
                            <br><br>

                            <table width="100%" bgcolor="#ffffff" border="0" cellspacing="0" cellpadding="30">
                                <tr>
                                    <td>
                                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                                            
                                            <?php if (!empty($mensaje_alerta)): ?>
                                                <table width="100%" border="0" cellspacing="0" cellpadding="5">
                                                    <tr>
                                                        <td align="center">
                                                            <font face="sans-serif" size="2"><?php echo $mensaje_alerta; ?></font>
                                                        </td>
                                                    </tr>
                                                </table>
                                                <br>
                                            <?php endif; ?>

                                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                <tr>
                                                    <td width="48%">
                                                        <table width="100%" bgcolor="#dcdcdc" border="0" cellspacing="0" cellpadding="10">
                                                            <tr>
                                                                <td>
                                                                    <input type="text" placeholder="Nombre/s" name="nombre" required style="width: 90%; background: transparent; border: none; font-size: 14px;">
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td width="4%"></td>
                                                    <td width="48%">
                                                        <table width="100%" bgcolor="#dcdcdc" border="0" cellspacing="0" cellpadding="10">
                                                            <tr>
                                                                <td>
                                                                    <input type="text" placeholder="Apellidos" name="apellidos" required style="width: 90%; background: transparent; border: none; font-size: 14px;">
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                            
                                            <br>

                                            <table width="100%" bgcolor="#dcdcdc" border="0" cellspacing="0" cellpadding="10">
                                                <tr>
                                                    <td width="30" align="center">
                                                        <font size="4">&#9993;</font>
                                                    </td>
                                                    <td>
                                                        <input type="email" placeholder="Email" name="email" required style="width: 95%; background: transparent; border: none; font-size: 14px;">
                                                    </td>
                                                </tr>
                                            </table>
                                            
                                            <br>

                                            <table width="100%" bgcolor="#dcdcdc" border="0" cellspacing="0" cellpadding="10">
                                                <tr>
                                                    <td width="30" align="center">
                                                        <font size="4">&#128274;</font>
                                                    </td>
                                                    <td>
                                                        <input type="password" placeholder="Contraseña" name="password" required style="width: 95%; background: transparent; border: none; font-size: 14px;">
                                                    </td>
                                                </tr>
                                            </table>

                                            <br>

                                            <table width="100%" bgcolor="#dcdcdc" border="0" cellspacing="0" cellpadding="10">
                                                <tr>
                                                    <td width="30" align="center">
                                                        <font size="4">&#128274;</font>
                                                    </td>
                                                    <td>
                                                        <input type="password" placeholder="Confirmar contraseña" name="confirm_password" required style="width: 95%; background: transparent; border: none; font-size: 14px;">
                                                    </td>
                                                </tr>
                                            </table>

                                            <br>

                                            <table width="100%" bgcolor="#0d4b8e" border="0" cellspacing="0" cellpadding="0">
                                                <tr>
                                                    <td align="center">
                                                        <table width="100%" border="0" cellspacing="0" cellpadding="12">
                                                            <tr>
                                                                <td align="center" width="85%">
                                                                    <input type="submit" value="Crear cuenta" style="width: 100%; background: transparent; border: none; color: white; font-size: 18px; font-weight: bold; cursor: pointer;">
                                                                </td>
                                                                <td align="left" width="15%">
                                                                    <font color="white" size="4">&rarr;</font>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>

                                            <br><br>

                                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                <tr>
                                                    <td align="center">
                                                        <font face="sans-serif" size="3">
                                                            <a href="sesion.php" style="text-decoration: none;"><font color="#00bcd4"><b>Volver al inicio de sesión</b></font></a>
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