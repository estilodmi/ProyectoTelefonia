<?php
session_start();

if(!isset($_SESSION['tipo']) || $_SESSION['tipo']!='usuario'){
    header("Location: sesion.php");
    exit();
}

$idUsuario=$_SESSION['IdUsuario'];

$host="localhost";
$user="root";
$pass="";
$db="telefonia";

$conn=new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
    die("Error de conexion: ".$conn->connect_error);
}

$conn->set_charset("utf8mb4");

$mensaje="";


if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST["editar_perfil"])){

    $nombre=trim($_POST["nombre"] ?? "");
    $correo=trim($_POST["correo"] ?? "");
    $contrasena=trim($_POST["contrasena"] ?? "");
    $confirmar=trim($_POST["confirmar"] ?? "");


    if($nombre=="" || $correo==""){

        $mensaje="Nombre y correo son obligatorios.";

    }elseif($contrasena!="" && $contrasena!=$confirmar){

        $mensaje="Las contrasenas no coinciden.";

    }else{


        if($contrasena!=""){

            $hash=password_hash($contrasena,PASSWORD_DEFAULT);

            $stmt=$conn->prepare(
            "UPDATE usuario
             SET Nombre=?,Correo=?,Contrasena=?
             WHERE IdUsuario=?"
            );

            $stmt->bind_param(
            "sssi",
            $nombre,
            $correo,
            $hash,
            $idUsuario
            );


        }else{


            $stmt=$conn->prepare(
            "UPDATE usuario
             SET Nombre=?,Correo=?
             WHERE IdUsuario=?"
            );


            $stmt->bind_param(
            "ssi",
            $nombre,
            $correo,
            $idUsuario
            );

        }


        if($stmt->execute()){

            $mensaje="Perfil actualizado correctamente.";

        }else{

            $mensaje="No se pudo actualizar.";

        }

    }

}



$stmt=$conn->prepare(
"SELECT Nombre,Correo
 FROM usuario
 WHERE IdUsuario=?"
);

$stmt->bind_param("i",$idUsuario);
$stmt->execute();

$usuario=$stmt->get_result()->fetch_assoc();


$nombreUsuario=$usuario["Nombre"];
$correoUsuario=$usuario["Correo"];



$stmt=$conn->prepare(
"SELECT NumeroTelefono
 FROM telefono
 WHERE IdUsuario=?
"
);

$stmt->bind_param("i",$idUsuario);
$stmt->execute();

$tel=$stmt->get_result()->fetch_assoc();


$numeroTelefono=$tel ? $tel["NumeroTelefono"] : "";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil</title>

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

        .perfil {
            width: 760px;
            background: white;
            padding: 25px;
            box-shadow: 0 2px 8px #bbb;
        }

        .fila {
            display: flex;
            gap: 25px;
        }

        .foto {
            width: 220px;
            text-align: center;
        }

        .avatar {
            width: 140px;
            height: 140px;
            margin: auto;
            border: 4px solid #222;
            border-radius: 50%;
            font-size: 85px;
            line-height: 140px;
        }

        .datos {
            flex: 1;
        }

        input {
            width: 90%;
            padding: 12px;
            margin-bottom: 12px;
            border: 2px solid #0b5ca5;
            border-radius: 20px;
            background: #d9d9d9;
        }

        button,
        .boton {
            display: inline-block;
            padding: 10px 18px;
            margin: 6px;
            border: none;
            border-radius: 20px;
            background: #0b5ca5;
            color: white;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .rojo {
            background: #ff3131;
        }

        .mensaje {
            width: 760px;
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
        <a href="Configuracion.php">Configuracion</a>
        <a href="Perfil.php" class="activo">Perfil</a>
    </aside>

    <main>
        <header>
            <span>Notificaciones</span>

            <a href="logout.php" class="logout">
                Salir
            </a>
        </header>

        <div class="contenido">
            <h1>Perfil</h1>

            <?php if ($mensaje != ""): ?>
                <div class="mensaje"><?php echo htmlspecialchars($mensaje); ?></div>
            <?php endif; ?>

            <form method="POST" class="perfil">
                <div class="fila">
                    <div class="foto">
                        <div class="avatar">U</div>

                        <button type="button">Cambiar foto</button>
                        <br>
                        <a href="VincularNumero.php" class="boton">Vincular otro numero</a>
                    </div>

                    <div class="datos">
                        <input
                            type="text"
                            name="nombre"
                            placeholder="Nombre"
                            value="<?php echo htmlspecialchars($nombreUsuario); ?>"
                        >

                        <input
                            type="email"
                            name="correo"
                            placeholder="Email"
                            value="<?php echo htmlspecialchars($correoUsuario); ?>"
                        >

                        <input
                            type="password"
                            name="contrasena"
                            placeholder="Contrasena"
                        >

                        <input
                            type="password"
                            name="confirmar"
                            placeholder="Confirmar contrasena"
                        >

                        <input
                            type="text"
                            placeholder="Telefono"
                            value="<?php echo htmlspecialchars($numeroTelefono); ?>"
                            disabled
                        >
                    </div>
                </div>

                <br>

                <button type="submit" name="editar_perfil">Editar</button>
                <a href="Numeros.php" class="boton">Numeros asociados</a>
                <button type="submit" name="dar_baja" class="rojo">Dar de baja</button>
            </form>
        </div>
    </main>
</body>
</html>
