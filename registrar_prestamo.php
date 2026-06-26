<?php

include("config/conexion.php");

if(isset($_POST["guardar"])){

$usuario=$_POST["usuario"];
$libro=$_POST["libro"];
$fecha=date("Y-m-d");
$devolucion=$_POST["devolucion"];

$conn->query("INSERT INTO prestamos
(usuario_id,libro_id,fecha_prestamo,fecha_devolucion,estado)

VALUES

('$usuario',
'$libro',
'$fecha',
'$devolucion',
'Prestado')");

$conn->query("UPDATE libros
SET disponibles=disponibles-1
WHERE id='$libro'");

header("Location: prestamos.php");

}
?>