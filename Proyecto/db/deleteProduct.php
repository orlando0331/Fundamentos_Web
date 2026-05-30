<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
require "db.php";

$id  = (int)$_GET["id"];
$sql = "DELETE FROM productos WHERE id=$id";
mysqli_query($conn, $sql);
header("Location: ../admin.php");
?>

