<?php
// Lee las variables de entorno de Railway (si no existen, usa las de tu XAMPP local)
$host = $_ENV['MYSQLHOST'] ?? getenv('MYSQLHOST');
$user = $_ENV['MYSQLUSER'] ?? getenv('MYSQLUSER');
$password = $_ENV['MYSQLPASSWORD'] ?? getenv('MYSQLPASSWORD');
$db = $_ENV['MYSQLDATABASE'] ?? getenv('MYSQLDATABASE');
$port = (int) ($_ENV['MYSQLPORT'] ?? getenv('MYSQLPORT') ?: 3306);

$con = mysqli_connect($host, $user, $password, $db, $port);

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