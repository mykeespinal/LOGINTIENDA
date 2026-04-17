<?php
include("../config/conexion.php");
include("../includes/validar_sesion.php");

// 🔒 BLOQUEAR VENDEDOR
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

// CONSULTA SEGURA
$sql = "SELECT * FROM productos WHERE id=$id";
$result = $conn->query($sql);

if($result->num_rows == 0){
    echo "Producto no encontrado";
    exit;
}

$row = $result->fetch_assoc();
?>

<h2>Editar Producto</h2>

<form action="actualizar.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Nombre</label>
<br>
<input type="text" name="nombre" value="<?php echo htmlspecialchars($row['nombre']); ?>" required>
<br><br>

<label>Precio</label>
<br>
<input type="number" step="0.01" name="precio" value="<?php echo $row['precio']; ?>" required>
<br><br>

<label>Stock</label>
<br>
<input type="number" name="stock" value="<?php echo $row['stock']; ?>" required>
<br><br>

<button type="submit">Actualizar</button>

</form>

<br>
<a href="productos.php">Volver</a>