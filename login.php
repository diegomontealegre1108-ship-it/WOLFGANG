<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? $_POST['contrasena'] ?? '';

    if (!$correo || !$password) {
        header("Location: WOLFGANG.php?error=empty");
        exit;
    }

    $stmt = $conn->prepare("SELECT id_usuario, nombre, contrasena FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['contrasena'])) {
            $_SESSION['id_usuario'] = (int)$row['id_usuario'];
            $_SESSION['nombre'] = $row['nombre'];
            header("Location: WOLFGANG.php");
            exit;
        } else {
            header("Location: WOLFGANG.php?error=badpass");
            exit;
        }
    } else {
        header("Location: WOLFGANG.php?error=nouser");
        exit;
    }
}
$conn->close();
?>
