<?php
include("../config/conexion.php");
include("../includes/validar_sesion.php");

$rol = $_SESSION['rol'];
?>

<h2>Lista de productos</h2>

<?php
// SOLO ADMIN Y USUARIO pueden agregar
if($rol == 1 || $rol == 2){
    echo '<a href="agregar.php">Agregar producto</a><br><br>';
}
?>

<table border="1">

<tr>
<th>Nombre</th>
<th>Precio</th>
<th>Stock</th>
<th>Acciones</th>
</tr>

<?php

$sql="SELECT * FROM productos";
$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

echo "<tr>";

echo "<td>".$row['nombre']."</td>";
echo "<td>".$row['precio']."</td>";
echo "<td>".$row['stock']."</td>";

echo "<td>";

// ADMIN y USUARIO → pueden todo
if($rol == 1 || $rol == 2){
    echo "<a href='editar.php?id=".$row['id']."'>Editar</a> ";
    echo "<a href='eliminar.php?id=".$row['id']."'>Eliminar</a>";
}

// VENDEDOR → solo ver y registrar salida
if($rol == 3){
    echo "<a href='../ventas/ventas.php'>Registrar salida</a>";
}

echo "</td>";

echo "</tr>";

}
?>

</table>