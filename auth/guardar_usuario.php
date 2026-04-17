<?php
include("../config/conexion.php");

$nombre=$_POST['nombre'];
$correo=$_POST['correo'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);
$rol=$_POST['rol'];

$sql="INSERT INTO usuarios(nombre,correo,password,rol_id)
VALUES('$nombre','$correo','$password','$rol')";

$conn->query($sql);

echo "Usuario registrado";
?>