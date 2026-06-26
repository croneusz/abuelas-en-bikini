<?php

include("config/conexion.php");

$id=$_GET["id"];

$prestamo=$conn->query("SELECT * FROM prestamos WHERE id='$id'");

$p=$prestamo->fetch_assoc();

$conn->query("UPDATE prestamos
SET estado='Devuelto'
WHERE id='$id'");

$conn->query("UPDATE libros
SET disponibles=disponibles+1
WHERE id=".$p["libro_id"]);

header("Location: prestamos.php");
?>