<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php"); exit;
}
require "db.php";

$id          = (int)$_POST["id"];
$nombre      = $_POST["nombre"]      ?? '';
$descripcion = $_POST["descripcion"] ?? '';

$sql = "UPDATE categorias SET nombre='$nombre', descripcion='$descripcion' WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header("Location: ../categorias.php");
} else {
    header("Location: ../editCategoria.php?id=$id&error=Error al actualizar");
}
?>
