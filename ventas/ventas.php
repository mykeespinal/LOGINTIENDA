<?php
include("../config/conexion.php");
include("../includes/validar_sesion.php");

// 🔒 SOLO VENDEDOR
if($_SESSION['rol'] != 3){
    echo "Acceso no autorizado";
    exit;
}
?>

<h2>Panel de Ventas</h2>

<table border="1">

<tr>
<th>Producto</th>
<th>Stock</th>
<th>Cantidad a vender</th>
<th>Acción</th>
</tr>

<?php

$sql="SELECT * FROM productos";
$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

echo "<tr>";

echo "<form action='salida.php' method='POST'>";

echo "<td>".$row['nombre']."</td>";
echo "<td>".$row['stock']."</td>";

echo "<td>
<input type='number' name='cantidad' min='1' required>
</td>";

echo "<td>
<input type='hidden' name='id' value='".$row['id']."'>
<button type='submit'>Registrar venta</button>
</td>";

echo "</form>";

echo "</tr>";

}
?>

</table>

<br>
<a href="../dashboard.php">Volver</a>