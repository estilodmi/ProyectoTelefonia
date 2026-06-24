<?php
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_original = mysqli_real_escape_string($conn, $_POST['numero_original']);
    $telefono        = mysqli_real_escape_string($conn, $_POST['telefono']);
    $modelo          = mysqli_real_escape_string($conn, $_POST['modelo']);
    $estado          = mysqli_real_escape_string($conn, $_POST['estado']);
    $id_usuario      = intval($_POST['id_usuario']);

    $sql = "UPDATE TELEFONO
            SET NumeroTelefono = '$telefono',
                Modelo         = '$modelo',
                Estado         = '$estado',
                IdUsuario      = $id_usuario
            WHERE NumeroTelefono = '$numero_original'";

    $resultado = mysqli_query($conn, $sql);

    if ($resultado) {
        header("Location: Dispositivos.php?msg=editado");
    } else {
        header("Location: Dispositivos.php?msg=error_editar");
    }
} else {
    header("Location: Dispositivos.php");
}
exit();