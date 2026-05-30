<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
require "db.php";

$id             = (int)$_POST["id"];
$nombre         = $_POST["nombre"]         ?? '';
$precio         = $_POST["precio"]         ?? 0;
$categoria      = $_POST["categoria"]      ?? '';
$color          = $_POST["color"]          ?? '';
$disponibilidad = $_POST["disponibilidad"] ?? 'disponible';
$descripcion    = $_POST["descripcion"]    ?? '';
$fotoSQL        = '';

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
    $imageName = basename($_FILES["foto"]["name"]);
    move_uploaded_file($_FILES["foto"]["tmp_name"], "../imagenes/$imageName");
    $fotoSQL = ", foto='imagenes/$imageName'";
}

$sql = "UPDATE productos SET nombre='$nombre', precio=$precio, categoria='$categoria',
        color='$color', disponibilidad='$disponibilidad', descripcion='$descripcion'$fotoSQL
        WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: ../admin.php");
} else {
    header("Location: ../editProduct.php?id=$id&error=Error al actualizar producto");
}
?>
