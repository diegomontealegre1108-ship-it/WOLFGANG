<?php
// conexion.php — coloca aquí tus datos de conexión
$DB_HOST = 'localhost';
$DB_NAME = 'wolfgang';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORT = 3306; // 👈 AÑADIR ESTA LÍNEA

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT); 
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
// charset
$conn->set_charset('utf8mb4');
?>
