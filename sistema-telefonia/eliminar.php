<?php
include("conexion.php");

if (isset($_GET['telefono']) && !empty($_GET['telefono'])) {
    $telefono = mysqli_real_escape_string($conn, $_GET['telefono']);

    $sql = "DELETE FROM TELEFONO WHERE NumeroTelefono = '$telefono'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado) {
        header("Location: Dispositivos.php?msg=eliminado");
    } else {
        header("Location: Dispositivos.php?msg=error_eliminar");
    }
} else {
    header("Location: Dispositivos.php");
}
exit();
?>