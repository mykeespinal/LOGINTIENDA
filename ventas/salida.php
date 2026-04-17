<?php
include("../config/conexion.php");
include("../includes/validar_sesion.php");

// 🔒 SOLO VENDEDOR
if($_SESSION['rol'] != 3){
    echo "Acceso no autorizado";
    exit;
}

// VALIDAR DATOS
$id = intval($_POST['id']);
$cantidad = intval($_POST['cantidad']);

if($cantidad <= 0){
    echo "Cantidad inválida";
    exit;
}

// OBTENER STOCK
$sql = "SELECT stock FROM productos WHERE id=$id";
$result = $conn->query($sql);

if($result->num_rows == 0){
    echo "Producto no existe";
    exit;
}

$row = $result->fetch_assoc();
$stock_actual = $row['stock'];

// VALIDAR STOCK
if($cantidad > $stock_actual){
    echo "No hay suficiente stock";
    exit;
}

// ACTUALIZAR STOCK
$nuevo_stock = $stock_actual - $cantidad;

$conn->query("UPDATE productos SET stock=$nuevo_stock WHERE id=$id");

// LOG (opcional pero PRO)
$conn->query("INSERT INTO logs(usuario_id,accion)
VALUES(".$_SESSION['id_usuario'].",'Registró una venta')");

echo "Venta registrada correctamente";
echo "<br><br><a href='ventas.php'>Volver</a>";
?>