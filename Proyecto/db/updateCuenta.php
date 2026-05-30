<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}
require "db.php";

$id        = (int)$_SESSION['id'];
$nombre    = $_POST["nombre"]    ?? '';
$apellidos = $_POST["apellidos"] ?? '';
$email     = $_POST["email"]     ?? '';
$calle     = $_POST["calle"]     ?? '';
$numero    = $_POST["numero"]    ?? '';
$colonia   = $_POST["colonia"]   ?? '';
$cp        = $_POST["cp"]        ?? '';
$ciudad    = $_POST["ciudad"]    ?? '';
$estado    = $_POST["estado"]    ?? '';
$pais      = $_POST["pais"]      ?? '';

$sql = "UPDATE users SET nombre='$nombre', apellidos='$apellidos', email='$email',
        calle='$calle', numero='$numero', colonia='$colonia', cp='$cp',
        ciudad='$ciudad', estado='$estado', pais='$pais'
        WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    $_SESSION['nombre'] = $nombre;
    $_SESSION['email']  = $email;
    header("Location: ../cuenta.php?mensaje=Información actualizada correctamente");
} else {
    header("Location: ../cuenta.php?error=Error al actualizar información");
}
?>
