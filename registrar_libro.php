<?php

include("config/conexion.php");

if(isset($_POST["guardar"])){

$titulo=$_POST["titulo"];
$isbn=$_POST["isbn"];
$categoria=$_POST["categoria"];
$autor=$_POST["autor"];
$editorial=$_POST["editorial"];
$anio=$_POST["anio"];
$cantidad=$_POST["cantidad"];

$sql="INSERT INTO libros
(categoria_id,autor_id,titulo,isbn,editorial,anio,cantidad,disponibles)

VALUES

('$categoria',
'$autor',
'$titulo',
'$isbn',
'$editorial',
'$anio',
'$cantidad',
'$cantidad')";

$conn->query($sql);

header("Location: libros.php");

}
?>