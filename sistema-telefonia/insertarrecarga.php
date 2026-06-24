<?php
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario      = intval($_POST['id_usuario']);
    $numero_telefono = mysqli_real_escape_string($conn, $_POST['numero_telefono']);
    $monto           = floatval($_POST['monto']);
    $estado          = mysqli_real_escape_string($conn, $_POST['estado']);

    $sql = "INSERT INTO RECARGA (Monto, Fecha, IdUsuario, NumeroTelefono, Estado)
            VALUES ($monto, NOW(), $id_usuario, '$numero_telefono', '$estado')";

    $resultado = mysqli_query($conn, $sql);

    if ($resultado) {
        header("Location: Recargas.php?msg=agregado");
    } else {
        header("Location: Recargas.php?msg=error_agregar");
    }
} else {
    header("Location: Recargas.php");
}
exit();