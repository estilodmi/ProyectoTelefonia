<?php

$host="localhost";
$user="root";
$pass="";
$db="Telefonia";

$conn=new mysqli($host,$user,$pass,$db);

$conn->set_charset("utf8mb4");

$id=$_POST["idUsuario"];

$nombre=trim($_POST["nombre"]);

$apellidos=trim($_POST["apellidos"]);

$correo=trim($_POST["correo"]);

$password=trim($_POST["password"]);

$confirmar=trim($_POST["confirmar"]);

if($password!=$confirmar){

echo "<script>

alert('Las contraseñas no coinciden');

history.back();

</script>";

exit();

}

$stmt=$conn->prepare("

UPDATE USUARIO

SET

Nombre=?,

Apellidos=?,

Correo=?,

Contrasena=?

WHERE IdUsuario=?

");

$stmt->bind_param(

"ssssi",

$nombre,

$apellidos,

$correo,

$password,

$id

);

if($stmt->execute()){

echo "<script>

alert('Perfil actualizado correctamente');

location='../Perfil.php';

</script>";

}else{

echo "<script>

alert('No fue posible actualizar el perfil');

history.back();

</script>";

}

?>