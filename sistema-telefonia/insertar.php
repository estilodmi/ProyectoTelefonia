<?php
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $telefono   = mysqli_real_escape_string($conn, $_POST['telefono']);
    $modelo     = mysqli_real_escape_string($conn, $_POST['modelo']);
    $estado     = mysqli_real_escape_string($conn, $_POST['estado']);
    $id_usuario = intval($_POST['id_usuario']);

    $sql = "INSERT INTO TELEFONO (NumeroTelefono, Modelo, Estado, DesvioActivo, IdUsuario)
            VALUES ('$telefono', '$modelo', '$estado', 0, $id_usuario)";

    $resultado = mysqli_query($conn, $sql);

    if ($resultado) {
        header("Location: Dispositivos.php?msg=agregado");
    } else {
        header("Location: Dispositivos.php?msg=error_agregar");
    }
} else {
    header("Location: Dispositivos.php");
}
exit();
?>