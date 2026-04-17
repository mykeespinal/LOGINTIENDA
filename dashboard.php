<?php
session_start();

if(!isset($_SESSION['id_usuario'])){
    header("Location: auth/login.php");
    exit;
}

$rol = $_SESSION['rol'];
?>

<h1>Bienvenido <?php echo $_SESSION['nombre']; ?></h1>

<br>

<?php
// ADMIN
if($rol == 1){
    echo '<a href="productos/productos.php">Gestión de Productos</a><br><br>';
    echo '<a href="ventas/ventas.php">Panel de Ventas</a><br><br>';
    echo '<a href="admin/usuarios.php">Administrar Usuarios</a><br><br>';
}

// USUARIO
if($rol == 2){
    echo '<a href="productos/productos.php">Productos</a><br><br>';
}

// VENDEDOR
if($rol == 3){
    echo '<a href="ventas/ventas.php">Panel de Ventas</a><br><br>';
}
?>

<a href="auth/logout.php">Cerrar sesión</a>