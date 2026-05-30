<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php"); exit;
}
require "db.php";

$id = (int)$_GET["id"];
mysqli_query($conn, "DELETE FROM categorias WHERE id=$id");
header("Location: ../categorias.php");
?>
