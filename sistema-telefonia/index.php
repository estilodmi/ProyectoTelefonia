<?php

$conn = new mysqli("localhost", "root", "", "Telefonia");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO USUARIO (IdUsuario, Nombre, Correo, Contrasena, Saldo, IdAdministrador) 
            VALUES ({$_POST['idUsuario']}, '{$_POST['nombre']}', '{$_POST['correo']}', '{$_POST['contrasena']}', {$_POST['saldo']}, NULL)";
    
    if ($conn->query($sql)) { echo "<script>alert('¡Guardado!');</script>"; }
}


$resultado = $conn->query("SELECT * FROM USUARIO ORDER BY IdUsuario");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios Corto</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background: #f8f9fa; }
        .container { max-width: 900px; margin: auto; display: flex; gap: 40px; }
        .box { flex: 1; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input { display: block; width: 100%; margin-bottom: 15px; padding: 8px; box-sizing: border-box; }
        button { background: #e67e22; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #dee2e6; padding: 10px; text-align: left; }
    </style>
</head>
<body>

    <h2 style="text-align: center; margin-bottom: 30px;">Panel de Control Simplificado</h2>

    <div class="container">
        <div class="box">
            <h3>Registrar Usuario</h3>
            <form action="index.php" method="POST">
                <input type="number" name="idUsuario" placeholder="ID Usuario" required>
                <input type="text" name="nombre" placeholder="Nombre Completo" required>
                <input type="email" name="correo" placeholder="Correo Electrónico" required>
                <input type="password" name="contrasena" placeholder="Contraseña" required>
                <input type="number" step="0.01" name="saldo" placeholder="Saldo Inicial" required>
                <button type="submit">Guardar</button>
            </form>
        </div>

        <div class="box" style="flex: 1.5;">
            <h3>Usuarios Registrados</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row["IdUsuario"] ?></td>
                            <td><?= $row["Nombre"] ?></td>
                            <td><?= $row["Correo"] ?></td>
                            <td>$<?= number_format($row["Saldo"], 2) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>