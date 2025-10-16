<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'conexion.php';

if (!isset($_SESSION['id'])) {
    echo json_encode(['status'=>'error','message'=>'Debes iniciar sesión']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status'=>'error','message'=>'Método no permitido']);
    exit;
}

$id_usuario = (int) $_SESSION['id'];
$id_contenido = filter_input(INPUT_POST, 'id_contenido', FILTER_VALIDATE_INT);

if (!$id_contenido) {
    echo json_encode(['status'=>'error','message'=>'id_contenido inválido']);
    exit;
}

// Revisar si ya existe
$check = $conn->prepare("SELECT 1 FROM favoritos WHERE id_usuario = ? AND id_contenido = ? LIMIT 1");
$check->bind_param("ii", $id_usuario, $id_contenido);
$check->execute();
$res = $check->get_result();
$exists = ($res && $res->num_rows > 0);
$check->close();

if ($exists) {
    $stmt = $conn->prepare("DELETE FROM favoritos WHERE id_usuario = ? AND id_contenido = ?");
    $stmt->bind_param("ii", $id_usuario, $id_contenido);
    $ok = $stmt->execute();
    $stmt->close();
    if ($ok) echo json_encode(['status'=>'removed']);
    else echo json_encode(['status'=>'error','message'=>'Error al eliminar']);
} else {
    $stmt = $conn->prepare("INSERT INTO favoritos (id_usuario, id_contenido) VALUES (?, ?)");
    $stmt->bind_param("ii", $id_usuario, $id_contenido);
    $ok = $stmt->execute();
    $stmt->close();
    if ($ok) echo json_encode(['status'=>'added']);
    else echo json_encode(['status'=>'error','message'=>'Error al insertar']);
}

$conn->close();
exit;
