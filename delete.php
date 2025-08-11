<?php
include 'db.php';
$id = $_GET['id'];

// Obtener ruta del archivo
$stmt = $conn->prepare("SELECT file_path FROM images WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if ($result && file_exists($result['file_path'])) {
    unlink($result['file_path']);
}

// Eliminar de la BD
$stmt = $conn->prepare("DELETE FROM images WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
exit;
?>