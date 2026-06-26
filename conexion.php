<?php

$host="localhost";
$user="root";
$password="";
$db="biblioteca";

$conn = new mysqli($host,$user,$password,$db);

if($conn->connect_error){
    die("Error de conexión");
}

$conn->set_charset("utf8");
?>