<?php
include 'db.php';
$id = $_GET['id'];
$result = $conn->prepare("SELECT * FROM images WHERE id=?");
$result->bind_param("i", $id);
$result->execute();
$image = $result->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $file_path = $image['file_path'];

    if (!empty($_FILES["image"]["name"])) {
        // Borrar imagen anterior
        if (file_exists($image['file_path'])) {
            unlink($image['file_path']);
        }
        $fileName = uniqid() . "-" . basename($_FILES["image"]["name"]);
        $targetFile = "uploads/" . $fileName;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
        $file_path = $targetFile;
    }

    $stmt = $conn->prepare("UPDATE images SET title=?, file_path=? WHERE id=?");
    $stmt->bind_param("ssi", $title, $file_path, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar Imagen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1>Editar Imagen</h1>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" name="title" id="title" value="<?= htmlspecialchars($image['title']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <p>Imagen actual:</p>
            <img src="<?= $image['file_path'] ?>" width="150">
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Nueva Imagen (opcional)</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
