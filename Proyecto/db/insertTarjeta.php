<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php"); exit;
}
require "db.php";

$uid        = (int)$_SESSION['id'];
$tipo       = $_POST["tipo"]       ?? 'debito';
$titular    = $_POST["titular"]    ?? '';
$numero     = $_POST["numero"]     ?? '';
$banco      = $_POST["banco"]      ?? '';
$vencimiento = $_POST["vencimiento"] ?? '';

if (!$titular || strlen($numero) < 4) {
    header("Location: ../tarjetas.php?error=Datos incompletos"); exit;
}

// Solo guardamos los ultimos 4 digitos por seguridad
$ultimos4 = substr(preg_replace('/\D/', '', $numero), -4);

$sql = "INSERT INTO tarjetas (usuario_id, tipo, titular, ultimos4, banco, vencimiento)
        VALUES ($uid, '$tipo', '$titular', '$ultimos4', '$banco', '$vencimiento')";

if (mysqli_query($conn, $sql)) {
    header("Location: ../tarjetas.php?mensaje=Tarjeta guardada correctamente");
} else {
    header("Location: ../tarjetas.php?error=Error al guardar tarjeta");
}
?>
