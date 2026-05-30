<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php?error=Debes iniciar sesion para anadir al carrito");
    exit;
}

require "db.php";

$id       = (int)$_POST["id"];
$cantidad = max(1, (int)$_POST["cantidad"]);
$color    = $_POST["color"] ?? '';

$sql    = "SELECT * FROM productos WHERE id=$id AND disponibilidad='disponible'";
$result = mysqli_fetch_array(mysqli_query($conn, $sql));

if (!$result) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$found = false;
foreach ($_SESSION['carrito'] as &$item) {
    if ($item['id'] == $id && $item['color'] == $color) {
        $item['cantidad'] += $cantidad;
        $found = true;
        break;
    }
}

if (!$found) {
    $_SESSION['carrito'][] = [
        'id'       => $result['id'],
        'nombre'   => $result['nombre'],
        'precio'   => $result['precio'],
        'foto'     => $result['foto'],
        'color'    => $color,
        'cantidad' => $cantidad,
    ];
}

header("Location: ../carrito.php");
?>
