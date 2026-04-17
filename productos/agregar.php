<?php
include("../includes/validar_sesion.php");
?>

<h2>Agregar Producto</h2>

<form action="guardar_producto.php" method="POST">

<label>Nombre del producto</label>
<br>
<input type="text" name="nombre" required>
<br><br>

<label>Precio</label>
<br>
<input type="number" step="0.01" name="precio" required>
<br><br>

<label>Stock</label>
<br>
<input type="number" name="stock" required>
<br><br>

<button type="submit">Guardar producto</button>

</form>

<br>

<a href="productos.php">Volver</a>