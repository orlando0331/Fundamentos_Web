<?php
session_start();
$index = (int)$_GET["index"];
if (isset($_SESSION['carrito'][$index])) {
    array_splice($_SESSION['carrito'], $index, 1);
}
header("Location: ../carrito.php");
?>
