<?php
include("../config/conexion.php");
include("../includes/validar_sesion.php");

if($_SESSION['rol'] != 1){
    echo "Acceso no autorizado";
    exit;
}
?>

<h2>Administración de Usuarios</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Correo</th>
<th>Rol</th>
<th>Intentos</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

<?php

$sql="SELECT usuarios.*, roles.nombre AS rol 
FROM usuarios
INNER JOIN roles ON usuarios.rol_id = roles.id";

$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

echo "<tr>";

echo "<td>".$row['id']."</td>";
echo "<td>".$row['nombre']."</td>";
echo "<td>".$row['correo']."</td>";
echo "<td>".$row['rol']."</td>";
echo "<td>".$row['intentos']."</td>";

if($row['bloqueado']==1){
    echo "<td>Bloqueado</td>";
}else{
    echo "<td>Activo</td>";
}

echo "<td>

<a href='desbloquear.php?id=".$row['id']."'>Desbloquear</a>

|

<a href='eliminar_usuario.php?id=".$row['id']."'>Eliminar</a>

</td>";

echo "</tr>";

}

?>

</table>

<br>

<a href="../dashboard.php">Volver al dashboard</a>