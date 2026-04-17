<link rel="stylesheet" href="../css/estilos.css">
<h2>Registro</h2>

<form action="guardar_usuario.php" method="POST">

<input type="text" name="nombre" placeholder="Nombre">
<br><br>

<input type="email" name="correo" placeholder="Correo">
<br><br>

<input type="password" name="password" placeholder="Contraseña">
<br><br>

<select name="rol">

<option value="2">Usuario</option>
<option value="3">Vendedor</option>

</select>

<br><br>

<button type="submit">Registrar</button>

</form>