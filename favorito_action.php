<?php
// favorito_action.php
session_start();
require 'conexion.php';
header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['ok'=>false, 'login'=>false]);
    exit;
}

$id_usuario = (int)$_SESSION['id_usuario'];
$id_contenido = (int)($_POST['id_contenido'] ?? 0);

if ($id_contenido <= 0) {
    echo json_encode(['ok'=>false, 'msg'=>'id_contenido inválido']);
    exit;
}

// comprobar si ya existe
$stmt = $conn->prepare("SELECT id_favorito FROM favoritos WHERE id_usuario = ? AND id_contenido = ?");
$stmt->bind_param("ii", $id_usuario, $id_contenido);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    // quitar favorito
    $stmt->close();
    $del = $conn->prepare("DELETE FROM favoritos WHERE id_usuario = ? AND id_contenido = ?");
    $del->bind_param("ii", $id_usuario, $id_contenido);
    $del->execute();
    $del->close();
    echo json_encode(['ok'=>true, 'action'=>'removed']);
} else {
    $stmt->close();
    $ins = $conn->prepare("INSERT INTO favoritos (id_usuario, id_contenido) VALUES (?, ?)");
    $ins->bind_param("ii", $id_usuario, $id_contenido);
    $ins->execute();
    $ins->close();
    echo json_encode(['ok'=>true, 'action'=>'added']);
}
$conn->close();
?>
