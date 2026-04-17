<?php
session_start();
include("../config/conexion.php");

$correo=$_POST['correo'];
$password=$_POST['password'];

$sql="SELECT * FROM usuarios WHERE correo='$correo'";
$result=$conn->query($sql);

if($result->num_rows>0){

$user=$result->fetch_assoc();

if($user['bloqueado']==1){
echo "Cuenta bloqueada";
exit;
}

if(password_verify($password,$user['password'])){

$conn->query("UPDATE usuarios SET intentos=0 WHERE id=".$user['id']);

$_SESSION['id_usuario']=$user['id'];
$_SESSION['nombre']=$user['nombre'];
$_SESSION['rol']=$user['rol_id'];

header("Location: ../dashboard.php");

}else{

$intentos=$user['intentos']+1;

if($intentos>=3){

$conn->query("UPDATE usuarios SET bloqueado=1 WHERE id=".$user['id']);

echo "Cuenta bloqueada por intentos";

}else{

$conn->query("UPDATE usuarios SET intentos=$intentos WHERE id=".$user['id']);

echo "Contraseña incorrecta";

}

}

}else{

echo "Usuario no existe";

}
?>