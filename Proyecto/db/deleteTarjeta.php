<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php"); exit;
}
require "db.php";

$id  = (int)$_GET["id"];
$uid = (int)$_SESSION['id'];

// Solo eliminar si la tarjeta pertenece al usuario
mysqli_query($conn, "DELETE FROM tarjetas WHERE id=$id AND usuario_id=$uid");
header("Location: ../tarjetas.php");
?>
