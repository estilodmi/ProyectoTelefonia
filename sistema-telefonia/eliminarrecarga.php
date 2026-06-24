<?php
include("conexion.php");

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM RECARGA WHERE IdRecarga = $id";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado) {
        header("Location: Recargas.php?msg=eliminado");
    } else {
        header("Location: Recargas.php?msg=error_eliminar");
    }
} else {
    header("Location: Recargas.php");
}
exit();