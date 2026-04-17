<?php
include("../config/conexion.php");
include("../includes/validar_sesion.php");

if($_SESSION['rol'] != 1){
    echo "Acceso no autorizado";
    exit;
}

$id=$_GET['id'];

$sql="DELETE FROM usuarios WHERE id=$id";

$conn->query($sql);

header("Location: usuarios.php");
?>