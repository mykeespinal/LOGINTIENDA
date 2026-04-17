<?php
include("../includes/validar_sesion.php");

$id=$_GET['id'];
?>

<h2>Confirmar desbloqueo</h2>

<form action="confirmar_desbloqueo.php" method="POST">

<input type="hidden" name="id" value="<?php echo $id; ?>">

<label>Ingrese su contraseña de administrador</label>
<br><br>

<input type="password" name="password">

<br><br>

<button type="submit">Confirmar</button>

</form>