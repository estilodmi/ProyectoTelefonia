<?php

$host="localhost";
$user="root";
$pass="";
$db="Telefonia";

$conn=new mysqli($host,$user,$pass,$db);

$conn->set_charset("utf8mb4");

$idUsuario=$_POST["idUsuario"];

$telefono=trim($_POST["telefono"]);

$alias=trim($_POST["alias"]);

if(!preg_match('/^[0-9]{10}$/',$telefono)){

echo "<script>

alert('Ingrese un número válido de 10 dígitos');

history.back();

</script>";

exit();

}

$stmt=$conn->prepare("

SELECT NumeroTelefono

FROM TELEFONO

WHERE NumeroTelefono=?

");

$stmt->bind_param("s",$telefono);

$stmt->execute();

$resultado=$stmt->get_result();

if($resultado->num_rows>0){

echo "<script>

alert('Ese número ya está registrado.');

history.back();

</script>";

exit();

}

$stmt=$conn->prepare("

INSERT INTO TELEFONO

(

NumeroTelefono,

Alias,

Estado,

Modelo,

DesvioActivo,

IdUsuario

)

VALUES

(

?,

?,

'Activo',

'',

0,

?

)

");

$stmt->bind_param(

"ssi",

$telefono,

$alias,

$idUsuario

);

if($stmt->execute()){

echo "<script>

alert('Número vinculado correctamente');

location='../Perfil.php';

</script>";

}else{

echo "<script>

alert('Ocurrió un error');

history.back();

</script>";

}

?>