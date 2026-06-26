<?php

session_start();

include("config/conexion.php");

if(isset($_POST['ingresar'])){

    $correo=$_POST['correo'];
    $password=md5($_POST['password']);

    $sql="SELECT * FROM usuarios
          WHERE correo='$correo'
          AND password='$password'";

    $resultado=$conn->query($sql);

    if($resultado->num_rows>0){

        $usuario=$resultado->fetch_assoc();

        $_SESSION["id"]=$usuario["id"];
        $_SESSION["nombre"]=$usuario["nombre"];

        header("Location: dashboard.php");

    }else{

        echo "Usuario o contraseña incorrectos";

    }

}

?>