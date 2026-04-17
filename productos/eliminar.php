<?php
include("../config/conexion.php");
include("../includes/validar_sesion.php");

// 🔒 SOLO ADMIN Y USUARIO pueden eliminar
if($_SESSION['rol'] == 3){
    echo "Acceso no autorizado";
    exit;
}

// VALIDAR ID
if(!isset($_GET['id']) || empty($_GET['id'])){
    echo "ID inválido";
    exit;
}

$id = intval($_GET['id']);

// VERIFICAR QUE EXISTA
$sql = "SELECT * FROM productos WHERE id=$id";
$result = $conn->query($sql);

if($result->num_rows == 0){
    echo "Producto no encontrado";
    exit;
}

// ELIMINAR
$conn->query("DELETE FROM productos WHERE id=$id");

// REDIRECCIÓN
header("Location: productos.php");
exit;
?>