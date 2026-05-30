<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php"); exit;
}
require "db.php";

$carrito = $_SESSION['carrito'] ?? [];
if (empty($carrito)) {
    header("Location: ../carrito.php"); exit;
}

// Validar que el usuario tenga al menos una tarjeta registrada
$uid_check = (int)$_SESSION['id'];
$check = mysqli_query($conn, "SELECT id FROM tarjetas WHERE usuario_id=$uid_check LIMIT 1");
if (mysqli_num_rows($check) === 0) {
    header("Location: ../carrito.php?error=Debes agregar una tarjeta para finalizar la compra");
    exit;
}

$usuario_id = (int)$_SESSION['id'];
$subtotal   = 0;
foreach ($carrito as $item) {
    $subtotal += $item['precio'] * $item['cantidad'];
}
$envio = 150;
$total = $subtotal + $envio;

// Guardar pedido en BD
$sql = "INSERT INTO pedidos (usuario_id, subtotal, envio, total, estado)
        VALUES ($usuario_id, $subtotal, $envio, $total, 'completado')";
mysqli_query($conn, $sql);

// Vaciar carrito de sesion
unset($_SESSION['carrito']);
header("Location: ../historial.php?mensaje=Compra realizada con exito");
?>
