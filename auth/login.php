<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<script src="../js/validaciones.js"></script>
  <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

<h2>Login</h2>

<form action="procesar_login.php" method="POST" onsubmit="return validarLogin()">

<input type="email" name="correo" placeholder="Correo">
<br><br>

<input type="password" name="password" placeholder="Contraseña">
<br><br>

<button type="submit">Entrar</button>

</form>

<a href="registro.php">Registrarse</a>

</body>
</html>