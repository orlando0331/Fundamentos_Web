<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
require "db.php";

$nombre         = $_POST["nombre"]         ?? '';
$precio         = $_POST["precio"]         ?? 0;
$categoria      = $_POST["categoria"]      ?? '';
$color          = $_POST["color"]          ?? '';
$disponibilidad = $_POST["disponibilidad"] ?? 'disponible';
$descripcion    = $_POST["descripcion"]    ?? '';
$foto           = '';

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
    $imageName = basename($_FILES["foto"]["name"]);
    move_uploaded_file($_FILES["foto"]["tmp_name"], "../imagenes/$imageName");
    $foto = "imagenes/$imageName";
}

$sql = "INSERT INTO productos (nombre, precio, foto, categoria, color, disponibilidad, descripcion)
        VALUES ('$nombre', $precio, '$foto', '$categoria', '$color', '$disponibilidad', '$descripcion')";

if (mysqli_query($conn, $sql)) {
    header("Location: ../admin.php");
} else {
    header("Location: ../admin.php?error=Error al anadir producto");
}
?>
