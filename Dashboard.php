<?php


session_start();

if(!isset($_SESSION["id"])){
    header("Location: login.php");
}

include("config/conexion.php");

$libros=$conn->query("SELECT COUNT(*) total FROM libros")->fetch_assoc();

$usuarios=$conn->query("SELECT COUNT(*) total FROM usuarios")->fetch_assoc();

$prestamos=$conn->query("SELECT COUNT(*) total FROM prestamos")->fetch_assoc();

?>

<h2>Panel Principal</h2>

<h3>Total Libros:
<?= $libros["total"] ?>
</h3>

<h3>Total Usuarios:
<?= $usuarios["total"] ?>
</h3>

<h3>Préstamos:
<?= $prestamos["total"] ?>
</h3>
