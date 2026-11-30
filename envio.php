<?php
// Lee las variables de entorno de Railway (si no existen, usa las de tu XAMPP local)
$host = getenv('MYSQLHOST');
$user = getenv('MYSQLUSER');
$password = getenv('MYSQLPASSWORD');
$db = getenv('MYSQLDATABASE');
$port = getenv('MYSQLPORT');

$con = mysqli_connect($host, $user, $password, $db, $port);
if (!$con) {
    die("Error de conexión: " . mysqli_connect_error());
}

$nombres = $_POST['nombres'] ?? '';
$direction = $_POST['direction'] ?? '';
$correo = $_POST['correo'] ?? '';
$comentarios = $_POST['comentarios'] ?? '';

$sql = "INSERT INTO datos (nombres, direction, correo, comentarios) 
        VALUES ('$nombres', '$direction', '$correo', '$comentarios')";

$ejecutar = mysqli_query($con, $sql);

if(!$ejecutar){
    die("Error al insertar: ".mysqli_error($con));
}else{
    echo "Datos enviados correctamente";
}
?>