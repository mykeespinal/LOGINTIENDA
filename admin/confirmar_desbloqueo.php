<?php
include("../config/conexion.php");
include("../includes/validar_sesion.php");

$id=$_POST['id'];
$password=$_POST['password'];

$admin_id=$_SESSION['id_usuario'];

$sql="SELECT * FROM usuarios WHERE id=$admin_id";
$result=$conn->query($sql);
$admin=$result->fetch_assoc();

if(password_verify($password,$admin['password'])){

$conn->query("UPDATE usuarios SET intentos=0, bloqueado=0 WHERE id=$id");

echo "Cuenta desbloqueada correctamente";

echo "<br><br><a href='usuarios.php'>Volver</a>";

}else{

echo "Contraseña incorrecta";

}
?>