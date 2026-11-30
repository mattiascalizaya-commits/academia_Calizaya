<?php
// Lee las variables de entorno de Railway (si no existen, usa las de tu XAMPP local)
$host = getenv('MYSQLHOST') ?: 'localhost';
$user = getenv('MYSQLUSER') ?: 'root';
$password = getenv('MYSQLPASSWORD') ?: '';
$db = getenv('MYSQLDATABASE') ?: 'academia';
$port = getenv('MYSQLPORT') ?: 3306;

$con = mysqli_connect($host, $user, $password, $db, $port) or die("Problemas de conexión: " . mysqli_connect_error());

// Trabajando con las variables
$usuario = $_POST["usuario"] ?? '';
$pass = $_POST["password"] ?? '';

// Nota: Cambié el nombre de la variable $password del POST a $pass para no sobrescribir la contraseña de la base de datos
$sql = mysqli_query($con, "SELECT * FROM academia WHERE usuario='" . $usuario . "' and password='" . $pass . "'");
$nr = mysqli_num_rows($sql);

// Uso de mi Condicional
if ($nr == 1) {
    header("Location: pagina.html");
    exit();
} else {
    echo "<script>alert('Usuario Incorrecto');</script>";
    echo "<script>window.location.href='login.html';</script>";
}
?>