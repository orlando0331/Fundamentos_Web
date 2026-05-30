<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php"); exit;
}
require "db.php";

$nombre      = $_POST["nombre"]      ?? '';
$descripcion = $_POST["descripcion"] ?? '';

if (!$nombre) {
    header("Location: ../categorias.php?error=El nombre es obligatorio"); exit;
}

$sql = "INSERT INTO categorias (nombre, descripcion) VALUES ('$nombre', '$descripcion')";
if (mysqli_query($conn, $sql)) {
    header("Location: ../categorias.php");
} else {
    header("Location: ../categorias.php?error=Error al agregar categoria");
}
?>
