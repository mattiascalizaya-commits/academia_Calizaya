<?php
$host = getenv('MYSQLHOST');
$user = getenv('MYSQLUSER');
$password = getenv('MYSQLPASSWORD');
$db = getenv('MYSQLDATABASE');
$port = getenv('MYSQLPORT');

$con = mysqli_connect($host, $user, $password, $db, $port);
if (!$con) {
    die("Error de conexión: " . mysqli_connect_error());
}

$sql1 = "CREATE TABLE IF NOT EXISTS datos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100),
    direction VARCHAR(150),
    correo VARCHAR(100),
    comentarios TEXT
)";

$sql2 = "CREATE TABLE IF NOT EXISTS academia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50),
    password VARCHAR(50)
)";

$sql3 = "INSERT INTO academia (usuario, password) VALUES ('admin', '1234')";

if (mysqli_query($con, $sql1) && mysqli_query($con, $sql2) && mysqli_query($con, $sql3)) {
    echo "Tablas y usuario admin creados correctamente. Ya puedes borrar este archivo.";
} else {
    echo "Error: " . mysqli_error($con);
}
?>