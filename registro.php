<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? $_POST['contrasena'] ?? '';

    if (!$nombre || !$correo || !$password) {
        header("Location: WOLFGANG.php?error=empty");
        exit;
    }

    // validar que no exista el correo
    $stmt = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        header("Location: WOLFGANG.php?error=emailexists");
        exit;
    }
    $stmt->close();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $correo, $hash);
    if ($stmt->execute()) {
        // login automático
        $_SESSION['id_usuario'] = $stmt->insert_id;
        $_SESSION['nombre'] = $nombre;
        header("Location: WOLFGANG.php");
        exit;
    } else {
        echo "Error al registrar: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>
